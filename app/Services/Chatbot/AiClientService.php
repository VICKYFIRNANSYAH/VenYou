<?php

namespace App\Services\Chatbot;

use App\Exceptions\ChatbotApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Klien AI agnostik-provider (OpenAI-compatible / 9Router, Google Gemini, Anthropic Claude).
 * Menggunakan HTTP client bawaan Laravel tanpa dependency eksternal tambahan.
 */
class AiClientService
{
    public function isConfigured(): bool
    {
        $apiKey = trim((string) config('services.ai.api_key', ''));
        $baseUrl = trim((string) config('services.ai.base_url', ''));
        $model = trim((string) config('services.ai.model', ''));

        if ($apiKey !== '') {
            return true;
        }

        // Endpoint lokal (mis. Ollama / 9Router lokal tanpa auth) aktif bila base_url lokal & model terisi.
        return $model !== '' && (str_contains($baseUrl, 'localhost') || str_contains($baseUrl, '127.0.0.1'));
    }

    public function resolveProvider(): string
    {
        $configured = strtolower(trim((string) config('services.ai.provider', 'auto')));

        if (in_array($configured, ['openai', 'gemini', 'anthropic'], true)) {
            return $configured;
        }

        $baseUrl = strtolower((string) config('services.ai.base_url', ''));
        $model = strtolower((string) config('services.ai.model', ''));

        if (str_contains($baseUrl, 'generativelanguage.googleapis.com')) {
            return 'gemini';
        }

        if (str_contains($baseUrl, 'api.anthropic.com') || str_starts_with($model, 'claude-')) {
            return 'anthropic';
        }

        return 'openai';
    }

    /**
     * Kirim percakapan beserta definisi MCP tools dan kembalikan respons terstandarisasi.
     *
     * @param  array<int, array<string, mixed>>  $messages
     * @param  array<int, array<string, mixed>>  $tools
     * @return array{content: ?string, tool_calls: array<int, array{id: string, name: string, arguments: array<string, mixed>}>}
     */
    public function chat(string $systemPrompt, array $messages, array $tools): array
    {
        if (! $this->isConfigured()) {
            throw new ChatbotApiException('Asisten AI sedang offline saat ini. Silakan coba lagi beberapa saat.');
        }

        return match ($this->resolveProvider()) {
            'gemini' => $this->sendGemini($systemPrompt, $messages, $tools),
            'anthropic' => $this->sendAnthropic($systemPrompt, $messages, $tools),
            default => $this->sendOpenAi($systemPrompt, $messages, $tools),
        };
    }

    /**
     * Format OpenAI Chat Completions (kompatibel dengan 9Router, OpenAI, OpenRouter, Groq, DeepSeek, Ollama).
     *
     * @param  array<int, array<string, mixed>>  $messages
     * @param  array<int, array<string, mixed>>  $tools
     * @return array{content: ?string, tool_calls: array<int, array{id: string, name: string, arguments: array<string, mixed>}>}
     */
    private function sendOpenAi(string $systemPrompt, array $messages, array $tools): array
    {
        $baseUrl = rtrim((string) config('services.ai.base_url', 'https://api.openai.com/v1'), '/');
        $endpoint = str_ends_with($baseUrl, '/chat/completions') ? $baseUrl : "{$baseUrl}/chat/completions";

        $formatted = [['role' => 'system', 'content' => $systemPrompt]];

        foreach ($messages as $msg) {
            if ($msg['role'] === 'tool') {
                $formatted[] = [
                    'role' => 'tool',
                    'tool_call_id' => $msg['tool_call_id'],
                    'content' => (string) $msg['content'],
                ];

                continue;
            }

            $entry = [
                'role' => $msg['role'],
                'content' => $msg['content'] ?? '',
            ];

            if ($msg['role'] === 'assistant' && ! empty($msg['tool_calls'])) {
                $entry['content'] = $msg['content'] ?? null;
                $entry['tool_calls'] = array_map(fn (array $tc) => [
                    'id' => $tc['id'],
                    'type' => 'function',
                    'function' => [
                        'name' => $tc['name'],
                        'arguments' => json_encode($tc['arguments'] ?? new \stdClass, JSON_UNESCAPED_UNICODE),
                    ],
                ], $msg['tool_calls']);
            }

            $formatted[] = $entry;
        }

        $payload = [
            'model' => $this->resolveModel('openai', $baseUrl),
            'messages' => $formatted,
            'temperature' => 0.4,
        ];

        if ($tools !== []) {
            $payload['tools'] = array_map(fn (array $t) => [
                'type' => 'function',
                'function' => [
                    'name' => $t['name'],
                    'description' => $t['description'],
                    'parameters' => $t['parameters'],
                ],
            ], $tools);
            $payload['tool_choice'] = 'auto';
        }

        $headers = ['Accept' => 'application/json'];
        $apiKey = (string) config('services.ai.api_key', '');
        if ($apiKey !== '') {
            $headers['Authorization'] = "Bearer {$apiKey}";
        }

        $response = $this->postJson($endpoint, $payload, $headers);
        $data = $response->json() ?? [];
        $choice = $data['choices'][0]['message'] ?? null;

        if (! is_array($choice)) {
            throw new ChatbotApiException('Format respons API AI tidak dikenali.');
        }

        $toolCalls = [];
        foreach ($choice['tool_calls'] ?? [] as $index => $call) {
            $rawArgs = $call['function']['arguments'] ?? '{}';
            $decoded = is_array($rawArgs) ? $rawArgs : json_decode((string) $rawArgs, true);
            $toolCalls[] = [
                'id' => (string) ($call['id'] ?? 'call_'.$index),
                'name' => (string) ($call['function']['name'] ?? ''),
                'arguments' => is_array($decoded) ? $decoded : [],
            ];
        }

        return [
            'content' => isset($choice['content']) ? trim((string) $choice['content']) : null,
            'tool_calls' => $toolCalls,
        ];
    }

    /**
     * Format Google Gemini REST API (`generateContent`).
     *
     * @param  array<int, array<string, mixed>>  $messages
     * @param  array<int, array<string, mixed>>  $tools
     * @return array{content: ?string, tool_calls: array<int, array{id: string, name: string, arguments: array<string, mixed>}>}
     */
    private function sendGemini(string $systemPrompt, array $messages, array $tools): array
    {
        $baseUrl = rtrim((string) config('services.ai.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $model = $this->resolveModel('gemini', $baseUrl);
        $apiKey = (string) config('services.ai.api_key', '');

        $endpoint = str_contains($baseUrl, ':generateContent')
            ? $baseUrl
            : "{$baseUrl}/models/{$model}:generateContent";

        if ($apiKey !== '') {
            $separator = str_contains($endpoint, '?') ? '&' : '?';
            $endpoint .= "{$separator}key=".urlencode($apiKey);
        }

        $contents = [];
        $toolPartsBuffer = [];

        $flushToolParts = static function () use (&$contents, &$toolPartsBuffer): void {
            if ($toolPartsBuffer !== []) {
                $contents[] = ['role' => 'user', 'parts' => $toolPartsBuffer];
                $toolPartsBuffer = [];
            }
        };

        foreach ($messages as $msg) {
            if ($msg['role'] === 'tool') {
                $toolPartsBuffer[] = [
                    'functionResponse' => [
                        'name' => $msg['name'],
                        'response' => ['result' => json_decode((string) $msg['content'], true) ?? $msg['content']],
                    ],
                ];

                continue;
            }

            $flushToolParts();

            $parts = [];
            if (! empty($msg['content'])) {
                $parts[] = ['text' => (string) $msg['content']];
            }
            if ($msg['role'] === 'assistant' && ! empty($msg['tool_calls'])) {
                foreach ($msg['tool_calls'] as $tc) {
                    $parts[] = [
                        'functionCall' => [
                            'name' => $tc['name'],
                            'args' => $tc['arguments'] ?: new \stdClass,
                        ],
                    ];
                }
            }

            $contents[] = [
                'role' => $msg['role'] === 'assistant' ? 'model' : 'user',
                'parts' => $parts,
            ];
        }
        $flushToolParts();

        $payload = [
            'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
            'contents' => $contents,
            'generationConfig' => ['temperature' => 0.4],
        ];

        if ($tools !== []) {
            $payload['tools'] = [[
                'functionDeclarations' => array_map(function (array $t) {
                    $decl = [
                        'name' => $t['name'],
                        'description' => $t['description'],
                    ];

                    $props = $t['parameters']['properties'] ?? [];
                    if (! empty((array) $props)) {
                        $decl['parameters'] = $t['parameters'];
                    }

                    return $decl;
                }, $tools),
            ]];
        }

        $response = $this->postJson($endpoint, $payload, ['Accept' => 'application/json']);
        $parts = $response->json('candidates.0.content.parts') ?? [];

        $textChunks = [];
        $toolCalls = [];
        foreach ($parts as $index => $part) {
            if (isset($part['text'])) {
                $textChunks[] = (string) $part['text'];
            }
            if (isset($part['functionCall'])) {
                $toolCalls[] = [
                    'id' => 'gemini_call_'.$index,
                    'name' => (string) ($part['functionCall']['name'] ?? ''),
                    'arguments' => is_array($part['functionCall']['args'] ?? null) ? $part['functionCall']['args'] : [],
                ];
            }
        }

        return [
            'content' => $textChunks !== [] ? trim(implode("\n", $textChunks)) : null,
            'tool_calls' => $toolCalls,
        ];
    }

    /**
     * Format Anthropic Messages API (`/v1/messages`).
     *
     * @param  array<int, array<string, mixed>>  $messages
     * @param  array<int, array<string, mixed>>  $tools
     * @return array{content: ?string, tool_calls: array<int, array{id: string, name: string, arguments: array<string, mixed>}>}
     */
    private function sendAnthropic(string $systemPrompt, array $messages, array $tools): array
    {
        $baseUrl = rtrim((string) config('services.ai.base_url', 'https://api.anthropic.com/v1'), '/');
        $endpoint = str_ends_with($baseUrl, '/messages') ? $baseUrl : "{$baseUrl}/messages";

        $formatted = [];
        $toolResultsBuffer = [];

        $flushToolResults = static function () use (&$formatted, &$toolResultsBuffer): void {
            if ($toolResultsBuffer !== []) {
                $formatted[] = ['role' => 'user', 'content' => $toolResultsBuffer];
                $toolResultsBuffer = [];
            }
        };

        foreach ($messages as $msg) {
            if ($msg['role'] === 'tool') {
                $toolResultsBuffer[] = [
                    'type' => 'tool_result',
                    'tool_use_id' => $msg['tool_call_id'],
                    'content' => (string) $msg['content'],
                ];

                continue;
            }

            $flushToolResults();

            if ($msg['role'] === 'assistant' && ! empty($msg['tool_calls'])) {
                $blocks = [];
                if (! empty($msg['content'])) {
                    $blocks[] = ['type' => 'text', 'text' => (string) $msg['content']];
                }
                foreach ($msg['tool_calls'] as $tc) {
                    $blocks[] = [
                        'type' => 'tool_use',
                        'id' => $tc['id'],
                        'name' => $tc['name'],
                        'input' => $tc['arguments'] ?: new \stdClass,
                    ];
                }
                $formatted[] = ['role' => 'assistant', 'content' => $blocks];

                continue;
            }

            $formatted[] = [
                'role' => $msg['role'],
                'content' => (string) ($msg['content'] ?? ''),
            ];
        }
        $flushToolResults();

        $payload = [
            'model' => $this->resolveModel('anthropic', $baseUrl),
            'max_tokens' => 1024,
            'system' => $systemPrompt,
            'messages' => $formatted,
        ];

        if ($tools !== []) {
            $payload['tools'] = array_map(fn (array $t) => [
                'name' => $t['name'],
                'description' => $t['description'],
                'input_schema' => $t['parameters'],
            ], $tools);
        }

        $headers = [
            'Accept' => 'application/json',
            'x-api-key' => (string) config('services.ai.api_key', ''),
            'anthropic-version' => '2023-06-01',
        ];

        $response = $this->postJson($endpoint, $payload, $headers);
        $blocks = $response->json('content') ?? [];

        $textChunks = [];
        $toolCalls = [];
        foreach ($blocks as $block) {
            if (($block['type'] ?? '') === 'text') {
                $textChunks[] = (string) ($block['text'] ?? '');
            }
            if (($block['type'] ?? '') === 'tool_use') {
                $toolCalls[] = [
                    'id' => (string) ($block['id'] ?? ''),
                    'name' => (string) ($block['name'] ?? ''),
                    'arguments' => is_array($block['input'] ?? null) ? $block['input'] : [],
                ];
            }
        }

        return [
            'content' => $textChunks !== [] ? trim(implode("\n", $textChunks)) : null,
            'tool_calls' => $toolCalls,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  array<string, string>  $headers
     */
    private function postJson(string $endpoint, array $payload, array $headers): Response
    {
        $timeout = max(5, (int) config('services.ai.timeout', 45));

        try {
            $response = Http::timeout($timeout)
                ->withHeaders($headers)
                ->post($endpoint, $payload);
        } catch (ConnectionException) {
            throw new ChatbotApiException('Tidak dapat terhubung ke layanan AI saat ini. Coba lagi sebentar.');
        }

        if ($response->failed()) {
            $errorMsg = (string) ($response->json('error.message') ?? $response->json('message') ?? '');
            $detail = $errorMsg !== '' ? " ({$errorMsg})" : " (HTTP {$response->status()})";
            throw new ChatbotApiException("Layanan AI gagal merespons{$detail}.");
        }

        return $response;
    }

    /**
     * Tentukan nama model AI: gunakan AI_MODEL bila diisi, atau deteksi otomatis model aktif pertama dari /models.
     */
    private function resolveModel(string $provider, string $baseUrl): string
    {
        $configured = trim((string) config('services.ai.model', ''));
        if ($configured !== '') {
            return $configured;
        }

        if ($provider === 'gemini') {
            return 'gemini-2.0-flash';
        }

        if ($provider === 'anthropic') {
            return 'claude-3-5-sonnet-latest';
        }

        $rootUrl = preg_replace('#/chat/completions$#', '', rtrim($baseUrl, '/'));
        $apiKey = trim((string) config('services.ai.api_key', ''));
        $cacheKey = 'venyou.ai.discovered_model.'.md5($rootUrl.'|'.$apiKey);

        $cached = Cache::get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        try {
            $headers = ['Accept' => 'application/json'];
            if ($apiKey !== '') {
                $headers['Authorization'] = "Bearer {$apiKey}";
            }

            $response = Http::timeout(5)->withHeaders($headers)->get("{$rootUrl}/models");
            if ($response->successful()) {
                $models = $response->json('data') ?? [];
                $candidate = collect($models)
                    ->pluck('id')
                    ->filter(fn ($id) => is_string($id) && $id !== '')
                    ->first(fn (string $id) => ! preg_match('/embed|whisper|tts|dall-e|moderation|rerank/i', $id));

                if (is_string($candidate) && $candidate !== '') {
                    Cache::put($cacheKey, $candidate, now()->addMinutes(5));

                    return $candidate;
                }
            }
        } catch (\Throwable) {
            // Abaikan error discovery dan gunakan fallback standar
        }

        return 'gpt-4o-mini';
    }
}
