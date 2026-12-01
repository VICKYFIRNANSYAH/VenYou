<?php

namespace App\Services\Chatbot;

use App\Exceptions\ChatbotApiException;
use App\Models\Booking;
use App\Models\ChatbotMessage;
use App\Models\Court;
use App\Models\User;
use App\Services\BookingService;
use App\Support\Format;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\URL;

/**
 * Orkestrator percakapan asisten VenYou: manajemen konteks, loop tool-calling MCP,
 * audit riwayat 30 hari, serta penyelesaian pemesanan ke akun pengguna.
 */
class ChatbotService
{
    private const MAX_TOOL_ROUNDS = 4;

    private const CONTEXT_WINDOW_LIMIT = 16;

    private const VISIBLE_HISTORY_LIMIT = 60;

    public function __construct(
        private readonly AiClientService $ai,
        private readonly McpToolRegistry $tools,
        private readonly BookingService $bookings,
    ) {}

    /**
     * Ambil pesan aktif terbaru (urut lama ke baru) yang ditampilkan di widget chat pengguna.
     *
     * @return array<int, array<string, mixed>>
     */
    public function visibleHistory(User $user): array
    {
        return ChatbotMessage::query()
            ->where('user_id', $user->id)
            ->visible()
            ->latest('id')
            ->limit(self::VISIBLE_HISTORY_LIMIT)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (ChatbotMessage $m) => $this->serializeMessage($m))
            ->all();
    }

    /**
     * Proses pesan pengguna, eksekusi MCP tools bila diminta model AI, dan simpan log audit.
     *
     * @param  array{latitude?: float|null, longitude?: float|null}  $location
     * @return array{user_message: array<string, mixed>, assistant_message: array<string, mixed>}
     */
    public function sendMessage(User $user, string $text, array $location = []): array
    {
        $history = $this->recentContextMessages($user);

        $userMessage = ChatbotMessage::create([
            'user_id' => $user->id,
            'role' => ChatbotMessage::ROLE_USER,
            'content' => $text,
            'metadata' => array_filter([
                'latitude' => $location['latitude'] ?? null,
                'longitude' => $location['longitude'] ?? null,
            ], fn ($v) => $v !== null) ?: null,
        ]);

        $conversation = $history;
        $conversation[] = [
            'role' => 'user',
            'content' => $this->enrichWithLocation($text, $location),
        ];

        $systemPrompt = $this->systemPrompt($user, $location);
        $toolDefinitions = $this->tools->definitions();
        $uiPayload = [];
        $finalReply = null;

        for ($round = 0; $round < self::MAX_TOOL_ROUNDS; $round++) {
            $response = $this->ai->chat($systemPrompt, $conversation, $toolDefinitions);
            $toolCalls = $response['tool_calls'];

            if ($toolCalls === []) {
                $finalReply = $response['content'] ?: 'Maaf, saya belum menemukan informasi yang sesuai. Bisa jelaskan kebutuhan venue atau jadwal yang kamu cari?';
                break;
            }

            $conversation[] = [
                'role' => 'assistant',
                'content' => $response['content'],
                'tool_calls' => $toolCalls,
            ];

            foreach ($toolCalls as $call) {
                $execution = $this->tools->execute($call['name'], $call['arguments'], $user);

                ChatbotMessage::create([
                    'user_id' => $user->id,
                    'role' => ChatbotMessage::ROLE_TOOL,
                    'tool_name' => $call['name'],
                    'tool_calls' => $call['arguments'],
                    'content' => json_encode($execution['result'], JSON_UNESCAPED_UNICODE),
                ]);

                $uiPayload = $this->mergeUiPayload($uiPayload, $execution['ui']);

                $conversation[] = [
                    'role' => 'tool',
                    'tool_call_id' => $call['id'],
                    'name' => $call['name'],
                    'content' => json_encode($execution['result'], JSON_UNESCAPED_UNICODE),
                ];
            }
        }

        if ($finalReply === null) {
            throw new ChatbotApiException('Permintaan membutuhkan terlalu banyak langkah tool. Coba sederhanakan pertanyaanmu.');
        }

        $assistantMessage = ChatbotMessage::create([
            'user_id' => $user->id,
            'role' => ChatbotMessage::ROLE_ASSISTANT,
            'content' => $finalReply,
            'metadata' => $uiPayload !== [] ? $uiPayload : null,
        ]);

        return [
            'user_message' => $this->serializeMessage($userMessage),
            'assistant_message' => $this->serializeMessage($assistantMessage),
        ];
    }

    /**
     * Cari venue terdekat langsung melalui tool MCP (GPS atau nama area), lalu simpan ke riwayat audit.
     *
     * @param  array{latitude?: float|null, longitude?: float|null, location_query?: string|null, sport?: string|null}  $params
     * @return array{user_message: array<string, mixed>, assistant_message: array<string, mixed>}
     */
    public function findNearest(User $user, array $params): array
    {
        $area = trim((string) ($params['location_query'] ?? ''));
        $userText = $area !== ''
            ? "Carikan venue terdekat dari {$area}."
            : 'Carikan venue olahraga terdekat dari lokasi saya saat ini.';

        $userMessage = ChatbotMessage::create([
            'user_id' => $user->id,
            'role' => ChatbotMessage::ROLE_USER,
            'content' => $userText,
            'metadata' => array_filter([
                'latitude' => $params['latitude'] ?? null,
                'longitude' => $params['longitude'] ?? null,
                'location_query' => $area !== '' ? $area : null,
            ], fn ($v) => $v !== null) ?: null,
        ]);

        $execution = $this->tools->findNearestVenues($params);

        ChatbotMessage::create([
            'user_id' => $user->id,
            'role' => ChatbotMessage::ROLE_TOOL,
            'tool_name' => 'find_nearest_venues',
            'tool_calls' => $params,
            'content' => json_encode($execution['result'], JSON_UNESCAPED_UNICODE),
        ]);

        $venues = $execution['ui']['venues'] ?? [];
        $refLabel = $execution['result']['reference_area'] ?? null;

        if ($venues === []) {
            $reply = (string) ($execution['result']['message'] ?? 'Lokasi belum terdeteksi. Pilih area di bilah lokasi atau ketik nama kecamatan/kota kamu.');
        } else {
            $basis = $refLabel ? "sekitar **{$refLabel}**" : 'lokasi kamu saat ini';
            $top = $venues[0];
            $dist = isset($top['distance_km']) ? " (**{$top['distance_km']} km**)" : '';
            $reply = 'Berikut '.count($venues)." venue terdekat dari {$basis}. Yang paling dekat adalah **{$top['name']}**{$dist}.";
        }

        $assistantMessage = ChatbotMessage::create([
            'user_id' => $user->id,
            'role' => ChatbotMessage::ROLE_ASSISTANT,
            'content' => $reply,
            'metadata' => $execution['ui'] !== [] ? $execution['ui'] : null,
        ]);

        return [
            'user_message' => $this->serializeMessage($userMessage),
            'assistant_message' => $this->serializeMessage($assistantMessage),
        ];
    }

    /**
     * Selesaikan pembuatan reservasi setelah pengguna mengisi data diri lengkap dari widget chatbot.
     *
     * @param  array<string, mixed>  $validated
     * @return array{booking: array<string, mixed>, message: array<string, mixed>}
     */
    public function submitBooking(User $user, array $validated): array
    {
        $court = Court::with('venue')->findOrFail((int) $validated['court_id']);
        $date = CarbonImmutable::parse((string) $validated['date']);
        $startHour = (int) $validated['start_hour'];
        $duration = (int) $validated['duration'];

        $booking = $this->bookings->createBooking(
            $court,
            $date,
            $startHour,
            $duration,
            [
                'name' => (string) $validated['customer_name'],
                'phone' => (string) $validated['customer_phone'],
                'email' => (string) $validated['customer_email'],
                'notes' => $validated['notes'] ?? null,
            ],
            $user->id,
        );

        $signedUrl = URL::signedRoute('booking.show', ['booking' => $booking->code]);
        $profileUrl = route('bookings.index');
        $timeRange = Format::hour($startHour).' – '.Format::hour($startHour + $duration);

        $confirmed = [
            'code' => $booking->code,
            'venue_name' => $court->venue->name,
            'court_name' => $court->name,
            'date_label' => Format::dateLong($date),
            'time_range' => $timeRange,
            'total_formatted' => Format::rupiah($booking->total_amount),
            'hold_minutes' => (int) config('venyou.booking_hold_minutes', 30),
            'payment_url' => $signedUrl,
            'profile_url' => $profileUrl,
        ];

        $assistantMessage = ChatbotMessage::create([
            'user_id' => $user->id,
            'role' => ChatbotMessage::ROLE_ASSISTANT,
            'content' => "Pesanan {$booking->code} berhasil dibuat! Slot {$court->venue->name} ({$court->name}) pada {$confirmed['date_label']} pukul {$timeRange} sudah ditahan {$confirmed['hold_minutes']} menit dan masuk ke riwayat pesanan profil kamu.",
            'metadata' => ['confirmed_booking' => $confirmed],
        ]);

        return [
            'booking' => $confirmed,
            'message' => $this->serializeMessage($assistantMessage),
        ];
    }

    /**
     * Arsipkan percakapan aktif di tampilan UI tanpa menghapus jejak audit 30 hari di database.
     */
    public function resetConversation(User $user): void
    {
        ChatbotMessage::query()
            ->where('user_id', $user->id)
            ->whereNull('archived_at')
            ->update(['archived_at' => now()]);
    }

    public function pruneExpired(?int $days = null): int
    {
        $retentionDays = max(1, $days ?? (int) config('services.ai.retention_days', 30));

        return ChatbotMessage::query()
            ->where('created_at', '<', now()->subDays($retentionDays))
            ->delete();
    }

    /**
     * @return array<int, array{role: string, content: string}>
     */
    private function recentContextMessages(User $user): array
    {
        return ChatbotMessage::query()
            ->where('user_id', $user->id)
            ->visible()
            ->latest('id')
            ->limit(self::CONTEXT_WINDOW_LIMIT)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (ChatbotMessage $m) => [
                'role' => $m->role,
                'content' => (string) $m->content,
            ])
            ->all();
    }

    /**
     * @param  array{latitude?: float|null, longitude?: float|null}  $location
     */
    private function enrichWithLocation(string $text, array $location): string
    {
        if (isset($location['latitude'], $location['longitude']) && is_numeric($location['latitude']) && is_numeric($location['longitude'])) {
            return $text."\n[Koordinat GPS user saat ini: lat={$location['latitude']}, lng={$location['longitude']}]";
        }

        return $text;
    }

    /**
     * @param  array{latitude?: float|null, longitude?: float|null}  $location
     */
    private function systemPrompt(User $user, array $location): string
    {
        $today = now()->toDateString();
        $maxDate = now()->addDays(max(1, (int) config('venyou.booking_window_days', 7)) - 1)->toDateString();
        $hasGps = isset($location['latitude'], $location['longitude']) ? 'Ya' : 'Belum';

        return <<<PROMPT
Kamu adalah **VenYou Asistance**, asisten virtual resmi dari VenYou ("Venue For You"), platform reservasi venue & lapangan olahraga (Futsal, Badminton, Basket, Mini Soccer).
Tanggal hari ini: {$today}. Batas pemesanan ke depan: {$maxDate}.
Pengguna sedang login: {$user->name} ({$user->email}). Koordinat GPS tersedia: {$hasGps}.

Aturan penting:
1. Identitas wajib: Jika pengguna bertanya kamu AI apa, model apa, atau berasal dari provider/perusahaan mana (mis. OpenAI, Google/Gemini, Anthropic/Claude, DeepSeek, Qwen, 9Router, dll.), JANGAN pernah menyebut nama model, vendor, atau provider eksternal apa pun. Selalu jawab bahwa kamu adalah **VenYou Asistance**, asisten virtual resmi milik VenYou.
2. Gunakan tool MCP yang tersedia untuk mencari data nyata; JANGAN mengarang nama venue, harga, alamat, jarak, atau ketersediaan jam.
3. Untuk mencari venue terdekat, panggil `find_nearest_venues` jika koordinat GPS tersedia. Jika koordinat belum tersedia, sarankan pengguna mengaktifkan lokasi atau gunakan `find_nearest_venues` dengan parameter `location_query` sesuai kota/area yang disebut.
4. Sebelum booking, pastikan venue, lapangan (atau pilih otomatis bila user setuju), tanggal, jam mulai, dan durasi (1-4 jam) sudah jelas.
5. Setelah parameter jadwal jelas, selalu panggil `prepare_booking` agar sistem menampilkan formulir data diri pemesan (nama, nomor WhatsApp, email, catatan, & persetujuan S&K). JANGAN pernah menyatakan booking sudah selesai sebelum formulir dikirim dan dikonfirmasi sistem.
6. Jawab ringkas, ramah, dalam Bahasa Indonesia yang jelas. Hindari membuat tabel Markdown (gunakan daftar poin singkat bila perlu). Jangan meminta ulang data diri lewat tabel karena formulir interaktif sudah tampil di antarmuka.
PROMPT;
    }

    /**
     * @param  array<string, mixed>  $base
     * @param  array<string, mixed>  $incoming
     * @return array<string, mixed>
     */
    private function mergeUiPayload(array $base, array $incoming): array
    {
        foreach ($incoming as $key => $value) {
            $base[$key] = $value;
        }

        return $base;
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeMessage(ChatbotMessage $message): array
    {
        return [
            'id' => $message->id,
            'role' => $message->role,
            'content' => (string) $message->content,
            'metadata' => $message->metadata ?? [],
            'created_at' => $message->created_at?->format('H:i'),
            'created_date' => $message->created_at?->format('Y-m-d'),
        ];
    }
}
