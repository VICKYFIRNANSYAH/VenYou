<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\VinsiaPayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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
            return response()->json(['message' => 'Pesanan ini tidak menunggu pembayaran.'], 422);
        }

        if ($booking->isExpired()) {
            return response()->json(['message' => 'Batas waktu pembayaran sudah terlewat. Silakan buat pesanan baru.'], 422);
        }

        if (! $this->vinsiaPay->isConfigured()) {
            Log::error('VINSIA PAY belum dikonfigurasi: VINSIA_PAY_SERVER_KEY / VINSIA_PAY_CLIENT_KEY kosong.');

            return response()->json(['message' => 'Pembayaran online belum dikonfigurasi. Hubungi pengelola.'], 503);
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

        try {
            $result = $this->vinsiaPay->createTransaction(
                $orderId,
                (int) $booking->total_amount,
                [
                    'name' => $booking->customer_name,
                    'email' => $booking->customer_email,
                    'phone' => $booking->customer_phone,
                ],
            );
        } catch (RuntimeException $e) {
            // Detail teknis sudah masuk log; pengguna hanya melihat pesan yang bisa ditindaklanjuti.
            Log::error('VINSIA PAY: gagal membuat transaksi', ['booking' => $booking->code, 'error' => $e->getMessage()]);

            return response()->json([
                'message' => app()->hasDebugModeEnabled()
                    ? $e->getMessage()
                    : 'Pembayaran belum dapat diproses saat ini. Silakan coba lagi sebentar lagi.',
            ], 502);
        }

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
        // Tanda tangan dihitung dari badan MENTAH, jadi diverifikasi sebelum payload dipakai.
        if (! $this->vinsiaPay->verifyWebhook($request)) {
            Log::warning('VINSIA PAY webhook signature invalid', ['order_id' => $request->input('order_id')]);

            return response()->json(['status' => 'invalid_signature'], 403);
        }

        // Id kiriman unik: kiriman ganda (retry) cukup dijawab 200 tanpa diproses ulang.
        $deliveryId = (string) $request->header('X-Vinsia-Pay-Delivery', '');
        if ($deliveryId !== '' && ! Cache::add('vinsiapay:delivery:'.$deliveryId, true, now()->addDay())) {
            return response()->json(['status' => 'duplicate']);
        }

        $payload = $request->all();

        // Event selain pembaruan pembayaran (mis. payment.refunded) dicatat saja; penanganannya belum ada.
        if (($payload['event'] ?? 'payment.updated') !== 'payment.updated') {
            Log::info('VINSIA PAY webhook event diabaikan', ['event' => $payload['event'] ?? null, 'order_id' => $payload['order_id'] ?? null]);

            return response()->json(['status' => 'ok']);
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

        if ($isPaid) {
            $this->markPaymentPaid($payment, $payload);
        } elseif ($isFailed) {
            $payment->update([
                'status' => Payment::STATUS_FAILED,
                'payload' => $payload,
            ]);
        }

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

        if ($remote) {
            $status = strtolower($remote['transaction_status'] ?? '');
            if (in_array($status, ['settlement', 'capture'], true)) {
                $this->markPaymentPaid($payment, $remote);
            } elseif (in_array($status, ['expire', 'cancel', 'deny'], true)) {
                $payment->update(['status' => Payment::STATUS_FAILED, 'payload' => $remote]);
            }
        }

        return response()->json([
            'local' => $payment->fresh()->status,
            'booking_status' => $booking->fresh()->status,
            'remote' => $remote,
        ]);
    }

    /** Tandai pembayaran lunas dan konfirmasi pesanan */
    private function markPaymentPaid(Payment $payment, array $payload): void
    {
        DB::transaction(function () use ($payment, $payload) {
            $payment->update([
                'status' => Payment::STATUS_PAID,
                'payment_type' => $payload['payment_type'] ?? $payment->payment_type,
                'transaction_id' => $payload['transaction_id'] ?? $payment->transaction_id,
                'paid_at' => $payment->paid_at ?? now(),
                'payload' => $payload,
            ]);

            if ($payment->booking && $payment->booking->status === Booking::STATUS_PENDING) {
                $payment->booking->update(['status' => Booking::STATUS_CONFIRMED]);
                Log::info('VINSIA PAY: booking dikonfirmasi', ['booking' => $payment->booking->code]);
            }
        });
    }
}
