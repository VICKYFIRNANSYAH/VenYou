<?php

namespace App\Http\Controllers;

use App\Exceptions\ChatbotApiException;
use App\Exceptions\SlotUnavailableException;
use App\Http\Requests\SendChatbotMessageRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Services\Chatbot\AiClientService;
use App\Services\Chatbot\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Endpoint asisten chatbot (MCP) khusus pengguna yang sudah login.
 * Memastikan seluruh validasi reservasi dan otorisasi akun mengikuti alur booking utama.
 */
class ChatbotController extends Controller
{
    public function __construct(
        private readonly ChatbotService $chatbot,
        private readonly AiClientService $ai,
    ) {}

    public function history(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'configured' => $this->ai->isConfigured(),
            'messages' => $this->chatbot->visibleHistory($user),
            'user' => [
                'name' => $user->name,
                'phone' => $user->phone ?? '',
                'email' => $user->email,
            ],
        ]);
    }

    public function send(SendChatbotMessageRequest $request): JsonResponse
    {
        try {
            $result = $this->chatbot->sendMessage(
                $request->user(),
                trim((string) $request->validated('message')),
                [
                    'latitude' => $request->input('latitude') !== null ? (float) $request->input('latitude') : null,
                    'longitude' => $request->input('longitude') !== null ? (float) $request->input('longitude') : null,
                ],
            );
        } catch (ChatbotApiException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 503);
        }

        return response()->json($result);
    }

    public function nearest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'location_query' => ['nullable', 'string', 'max:120'],
            'sport' => ['nullable', 'string', 'max:30'],
        ]);

        $result = $this->chatbot->findNearest($request->user(), $validated);

        return response()->json($result);
    }

    public function book(StoreBookingRequest $request): JsonResponse
    {
        try {
            $result = $this->chatbot->submitBooking($request->user(), $request->validated());
        } catch (SlotUnavailableException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json($result, 201);
    }

    public function reset(Request $request): JsonResponse
    {
        $this->chatbot->resetConversation($request->user());

        return response()->json([
            'message' => 'Obrolan baru dimulai. Riwayat sebelumnya tetap diarsipkan untuk audit selama 30 hari.',
        ]);
    }
}
