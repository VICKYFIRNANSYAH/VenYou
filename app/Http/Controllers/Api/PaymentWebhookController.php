<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {}

    /**
     * Menangani callback webhook otomatis dari Payment Gateway (Midtrans).
     */
    public function handle(Request $request): JsonResponse
    {
        // Opsional: Validasi Token Webhook jika diset di environment
        $expectedToken = config('services.payment_gateway.webhook_token');
        if ($expectedToken) {
            $incomingToken = $request->header('X-Callback-Token') ?? $request->header('X-Webhook-Token');
            if ($incomingToken !== $expectedToken) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Token verifikasi webhook tidak valid.',
                ], 401);
            }
        }

        $code = $request->input('booking_code') ?? $request->input('order_id');
        $status = strtolower((string) ($request->input('status') ?? $request->input('transaction_status') ?? ''));

        if (! $code) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode booking atau order_id wajib disertakan.',
            ], 422);
        }

        $booking = Booking::where('code', $code)->first();

        if (! $booking) {
            return response()->json([
                'status' => 'error',
                'message' => "Reservasi dengan kode {$code} tidak ditemukan.",
            ], 404);
        }

        // Status lunas dari payment gateway (settlement, capture, paid, success)
        if (in_array($status, ['settlement', 'capture', 'paid', 'success', 'confirmed'], true)) {
            if ($booking->status === Booking::STATUS_PENDING) {
                $this->bookingService->confirm($booking);

                ActivityLog::log(
                    action: 'pembayaran diverifikasi otomatis via Payment Gateway',
                    target: $booking->code,
                    tone: 'success',
                    icon: 'check-circle'
                );
            }

            $payment = $booking->latestPayment;
            if ($payment && $payment->status !== Payment::STATUS_PAID) {
                $payment->update([
                    'status' => Payment::STATUS_PAID,
                    'payment_type' => $request->input('payment_type') ?? $payment->payment_type,
                    'transaction_id' => $request->input('transaction_id') ?? $payment->transaction_id,
                    'paid_at' => $payment->paid_at ?? now(),
                    'payload' => $request->all(),
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => "Pembayaran reservasi {$code} berhasil diverifikasi otomatis.",
                'booking_status' => $booking->fresh()->status,
            ]);
        }

        // Status kedaluwarsa atau dibatalkan dari gateway
        if (in_array($status, ['expire', 'expired', 'cancel', 'cancelled', 'deny', 'failed'], true)) {
            if ($booking->status === Booking::STATUS_PENDING) {
                $booking->update([
                    'status' => Booking::STATUS_CANCELLED,
                    'cancelled_at' => now(),
                    'notes' => 'Pembayaran ditolak atau kedaluwarsa oleh payment gateway.',
                ]);

                ActivityLog::log(
                    action: 'pembayaran kedaluwarsa/ditolak via gateway',
                    target: $booking->code,
                    tone: 'danger',
                    icon: 'x'
                );
            }

            $payment = $booking->latestPayment;
            if ($payment && $payment->status === Payment::STATUS_PENDING) {
                $payment->update([
                    'status' => Payment::STATUS_FAILED,
                    'payload' => $request->all(),
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => "Status reservasi {$code} telah diperbarui menjadi dibatalkan.",
                'booking_status' => Booking::STATUS_CANCELLED,
            ]);
        }

        return response()->json([
            'status' => 'ignored',
            'message' => "Status {$status} diabaikan.",
            'booking_status' => $booking->status,
        ]);
    }
}
