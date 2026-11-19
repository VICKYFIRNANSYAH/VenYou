<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\VinsiaPayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class PaymentController extends Controller
{
    public function __construct(private readonly VinsiaPayService $vinsiaPay) {}

    /** Buat transaksi VINSIA PAY untuk booking (dipanggil dari tombol Bayar di halaman status). */
    public function create(Booking $booking): JsonResponse
    {
        if ($booking->status !== Booking::STATUS_PENDING) {
            throw new RuntimeException('Pesanan ini tidak menunggu pembayaran.');
        }

        if ($booking->isExpired()) {
            throw new RuntimeException('Batas waktu pembayaran sudah terlewat.');
        }

        // Idempotensi: pakai payment pending yang sudah ada untuk booking ini.
        $existing = Payment::where('booking_id', $booking->id)
            ->where('status', Payment::STATUS_PENDING)
            ->latest()->first();

        if ($existing && $existing->snap_token) {
            return response()->json([
                'token' => $existing->snap_token,
                'client_key' => config('vinsiapay.client_key'),
                'order_id' => $existing->order_id,
            ]);
        }

        $orderId = 'VY-'.$booking->code.'-'.strtoupper(Str::random(6));

        $result = $this->vinsiaPay->createTransaction(
            $orderId,
            (int) $booking->total_amount,
            [
                'name' => $booking->customer_name,
                'email' => $booking->customer_email,
                'phone' => $booking->customer_phone,
            ],
        );

        Payment::create([
            'booking_id' => $booking->id,
            'order_id' => $orderId,
            'snap_token' => $result['token'],
            'redirect_url' => $result['redirect_url'],
            'amount' => (int) $booking->total_amount,
            'status' => Payment::STATUS_PENDING,
        ]);

        return response()->json([
            'token' => $result['token'],
            'client_key' => config('vinsiapay.client_key'),
            'order_id' => $orderId,
        ]);
    }

    /** Webhook notifikasi VINSIA PAY. Wajib balas 200 agar gateway tidak retry. */
    public function webhook(Request $request): JsonResponse
    {
        $payload = $request->all();

        if (! $this->vinsiaPay->verifySignature($payload)) {
            Log::warning('VINSIA PAY webhook signature invalid', ['order_id' => $payload['order_id'] ?? null]);
            return response()->json(['status' => 'invalid_signature'], 403);
        }

        $orderId = $payload['order_id'] ?? null;
        $payment = Payment::where('order_id', $orderId)->first();

        if (! $payment) {
            Log::warning('VINSIA PAY webhook unknown order', ['order_id' => $orderId]);
            return response()->json(['status' => 'ok']); // tetap 200 supaya tidak retry
        }

        $status = strtolower($payload['transaction_status'] ?? '');
        $isPaid = in_array($status, ['settlement', 'capture'], true);
        $isFailed = in_array($status, ['expire', 'cancel', 'deny'], true);

        DB::transaction(function () use ($payment, $payload, $status, $isPaid, $isFailed) {
            $payment->update([
                'status' => $isPaid ? Payment::STATUS_PAID : ($isFailed ? Payment::STATUS_FAILED : Payment::STATUS_PENDING),
                'payment_type' => $payload['payment_type'] ?? null,
                'transaction_id' => $payload['transaction_id'] ?? null,
                'paid_at' => $isPaid ? now() : null,
                'payload' => $payload,
            ]);

            if ($isPaid && $payment->booking->status === Booking::STATUS_PENDING) {
                $payment->booking()->update(['status' => Booking::STATUS_CONFIRMED]);
                Log::info('VINSIA PAY: booking dikonfirmasi', ['booking' => $payment->booking->code]);
            }
        });

        return response()->json(['status' => 'ok']);
    }

    /** Fallback sinkronisasi status (dipanggil manual jika webhook tidak sampai). */
    public function status(Booking $booking): JsonResponse
    {
        $payment = Payment::where('booking_id', $booking->id)->latest()->first();

        if (! $payment) {
            return response()->json(['status' => 'not_found'], 404);
        }

        $remote = $this->vinsiaPay->getStatus($payment->order_id);
        return response()->json(['local' => $payment->status, 'remote' => $remote]);
    }
}
