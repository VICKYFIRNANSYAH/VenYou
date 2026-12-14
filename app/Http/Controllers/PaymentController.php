<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingService;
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
    public function __construct(
        private readonly VinsiaPayService $vinsiaPay,
        private readonly BookingService $bookings,
    ) {}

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
            Log::info('VINSIA PAY webhook duplikat diabaikan', ['delivery' => $deliveryId]);

            return response()->json(['status' => 'duplicate']);
        }

        $payload = $request->all();

        if (($payload['event'] ?? '') === 'payment.refunded') {
            return $this->handleRefund($payload);
        }

        // Event lain yang belum dikenal dicatat saja.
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

        [$isPaid, $isFailed] = $this->classifyStatus($payload);

        if ($isPaid) {
            $this->markPaymentPaid($payment, $payload);
        } elseif ($isFailed && $payment->status !== Payment::STATUS_PAID) {
            // Pembayaran yang sudah lunas tidak boleh diturunkan oleh kiriman gagal/kedaluwarsa yang datang terlambat.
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
            [$isPaid, $isFailed] = $this->classifyStatus($remote);
            if ($isPaid) {
                $this->markPaymentPaid($payment, $remote);
            } elseif ($isFailed && $payment->status !== Payment::STATUS_PAID) {
                $payment->update(['status' => Payment::STATUS_FAILED, 'payload' => $remote]);
            }
        }

        return response()->json([
            'local' => $payment->fresh()->status,
            'booking_status' => $booking->fresh()->status,
            'remote' => $remote,
        ]);
    }

    /**
     * Tentukan hasil bayar dari status gateway.
     * Lunas hanya bila settlement/capture dan fraud_status bukan deny/challenge; fraud deny dianggap gagal.
     *
     * @param  array<string, mixed>  $data
     * @return array{0: bool, 1: bool} [lunas, gagal]
     */
    private function classifyStatus(array $data): array
    {
        $status = strtolower((string) ($data['transaction_status'] ?? ''));
        $fraud = strtolower((string) ($data['fraud_status'] ?? ''));

        if ($fraud === 'deny') {
            return [false, true];
        }

        $isPaid = in_array($status, ['settlement', 'capture'], true) && $fraud !== 'challenge';
        $isFailed = in_array($status, ['expire', 'cancel', 'deny'], true);

        return [$isPaid, $isFailed];
    }

    /** Refund dari gateway: tandai pembayaran, batalkan pesanan, dan catat agar admin tahu. */
    private function handleRefund(array $payload): JsonResponse
    {
        $payment = Payment::where('order_id', $payload['order_id'] ?? null)->first();

        if ($payment && $payment->status !== Payment::STATUS_REFUNDED) {
            DB::transaction(function () use ($payment, $payload) {
                $payment->update(['status' => Payment::STATUS_REFUNDED, 'payload' => $payload]);

                if ($payment->booking && in_array($payment->booking->status, [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED], true)) {
                    $payment->booking->update(['status' => Booking::STATUS_CANCELLED, 'cancelled_at' => now()]);
                }
            });

            ActivityLog::log('pembayaran direfund oleh gateway', (string) $payment->booking?->code, 'warning', 'x');
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Tandai pembayaran lunas dan konfirmasi pesanan.
     *
     * - Nominal dari gateway harus sama dengan nominal pembayaran (kalau gateway mengirimkannya).
     * - Pembayaran yang masuk setelah batas waktu hanya mengonfirmasi pesanan bila slotnya masih kosong.
     *   Kalau slot sudah dipakai orang lain, pembayaran dicatat lunas tetapi ditandai perlu refund.
     */
    private function markPaymentPaid(Payment $payment, array $payload): void
    {
        DB::transaction(function () use ($payment, $payload) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($payment->status === Payment::STATUS_PAID) {
                return; // sudah diproses (kiriman ulang)
            }

            if (isset($payload['gross_amount']) && (int) round((float) $payload['gross_amount']) !== (int) $payment->amount) {
                Log::warning('VINSIA PAY: nominal tidak sesuai, pembayaran diabaikan', [
                    'order_id' => $payment->order_id,
                    'expected' => $payment->amount,
                    'received' => $payload['gross_amount'],
                ]);

                return;
            }

            $payment->update([
                'status' => Payment::STATUS_PAID,
                'payment_type' => $payload['payment_type'] ?? $payment->payment_type,
                'transaction_id' => $payload['transaction_id'] ?? $payment->transaction_id,
                'paid_at' => $payment->paid_at ?? now(),
                'payload' => $payload,
            ]);

            $booking = $payment->booking_id ? Booking::whereKey($payment->booking_id)->lockForUpdate()->first() : null;

            if (! $booking) {
                return;
            }

            if ($booking->status === Booking::STATUS_PENDING && ! $booking->isExpired()) {
                $booking->update(['status' => Booking::STATUS_CONFIRMED]);
                Log::info('VINSIA PAY: booking dikonfirmasi', ['booking' => $booking->code]);

                return;
            }

            $autoCancelled = $booking->status === Booking::STATUS_CANCELLED && str_contains((string) $booking->notes, 'otomatis');
            $lateButPending = $booking->status === Booking::STATUS_PENDING && $booking->isExpired();

            if (($lateButPending || $autoCancelled) && $this->bookings->slotIsFree($booking)) {
                $booking->update(['status' => Booking::STATUS_CONFIRMED, 'cancelled_at' => null]);
                ActivityLog::log('pembayaran terlambat diterima, slot masih kosong', $booking->code, 'success', 'check-circle');

                return;
            }

            if ($booking->status !== Booking::STATUS_CONFIRMED) {
                $payment->update(['payload' => $payload + ['needs_refund' => true]]);
                Log::warning('VINSIA PAY: pembayaran masuk tetapi pesanan tidak bisa dikonfirmasi, perlu refund', ['booking' => $booking->code, 'order_id' => $payment->order_id]);
                ActivityLog::log('pembayaran masuk tetapi slot sudah terpakai: PERLU REFUND', $booking->code, 'danger', 'x');
            }
        });
    }
}
