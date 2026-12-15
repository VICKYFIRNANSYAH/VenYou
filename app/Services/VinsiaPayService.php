<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Client untuk VINSIA PAY (Midtrans-compatible Snap gateway).
 * Server key hanya dipakai di backend — tidak pernah dikirim ke browser.
 */
class VinsiaPayService
{
    /** Batas umur timestamp webhook (detik). */
    public const WEBHOOK_TOLERANCE_SECONDS = 300;

    /**
     * Klien HTTP ke gateway. Gateway meminta Basic Auth dengan Server Key sebagai username
     * dan password kosong (gaya Midtrans), BUKAN header "Bearer".
     */
    private function client(int $timeout): PendingRequest
    {
        return Http::withBasicAuth((string) config('vinsiapay.server_key'), '')
            ->acceptJson()
            ->timeout($timeout);
    }

    public function isConfigured(): bool
    {
        return ! empty(config('vinsiapay.server_key'))
            && ! empty(config('vinsiapay.client_key'))
            && $this->environmentMismatch() === null;
    }

    /**
     * Pengaman agar kredensial sandbox dan production tidak tertukar:
     * aplikasi produksi wajib memakai VINSIA_PAY_ENV=production, selain itu (staging/lokal/testing) wajib sandbox.
     * Mengembalikan pesan masalah, atau null bila sudah sesuai.
     */
    public function environmentMismatch(): ?string
    {
        $gateway = strtolower((string) config('vinsiapay.environment'));
        $expected = app()->environment('production') ? 'production' : 'sandbox';

        $simulasi = $gateway === 'sandbox' && config('vinsiapay.simulation');

        if ($gateway === $expected || $simulasi) {
            return null;
        }

        return "VINSIA_PAY_ENV={$gateway} tidak sesuai dengan APP_ENV=".app()->environment().". Aplikasi ini wajib memakai kredensial {$expected}.";
    }

    /**
     * Buat transaksi dan dapatkan Snap token + redirect_url.
     *
     * @return array{token: string, redirect_url: string}
     */
    public function createTransaction(string $orderId, int $grossAmount, array $customer, array $items = []): array
    {
        if ($mismatch = $this->environmentMismatch()) {
            Log::critical('VINSIA PAY diblokir: '.$mismatch);
            throw new RuntimeException('Pembayaran diblokir: lingkungan gateway tidak sesuai dengan lingkungan aplikasi. Hubungi pengelola.');
        }

        if (! $this->isConfigured()) {
            throw new RuntimeException('VINSIA PAY belum dikonfigurasi (server/client key kosong).');
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $customer['name'] ?? 'Pelanggan',
                'email' => $customer['email'] ?? 'customer@example.com',
                'phone' => $customer['phone'] ?? '',
            ],
            'item_details' => $items ?: [[
                'id' => 'BOOKING-'.$orderId,
                'price' => $grossAmount,
                'quantity' => 1,
                'name' => 'Pemesanan Lapangan VenYou',
            ]],
        ];

        try {
            $response = $this->client(20)->asJson()->withHeaders(['Idempotency-Key' => $orderId])->post(config('vinsiapay.base_url').'/snap/v1/transactions', $payload);
        } catch (ConnectionException $e) {
            Log::error('VINSIA PAY tidak dapat dihubungi', ['order_id' => $orderId, 'error' => $e->getMessage()]);
            throw new RuntimeException('Gateway pembayaran tidak dapat dihubungi. Coba lagi beberapa saat.', 0, $e);
        }

        if (! $response->successful()) {
            Log::warning('VINSIA PAY create transaction failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new RuntimeException(match ($response->status()) {
                401, 403 => 'Kredensial VINSIA PAY ditolak (HTTP '.$response->status().'). Periksa VINSIA_PAY_SERVER_KEY dan VINSIA_PAY_CLIENT_KEY.',
                default => 'Gagal membuat transaksi VINSIA PAY (HTTP '.$response->status().').',
            });
        }

        $data = $response->json();

        if (empty($data['token'])) {
            throw new RuntimeException('VINSIA PAY tidak mengembalikan Snap token.');
        }

        return [
            'token' => $data['token'],
            'redirect_url' => $data['redirect_url'] ?? null,
        ];
    }

    /** Cek status transaksi ke VINSIA PAY (sinkronisasi manual / fallback webhook). */
    public function getStatus(string $orderId): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        try {
            $response = $this->client(15)->get(config('vinsiapay.base_url').'/v2/'.$orderId.'/status');
        } catch (ConnectionException) {
            return null;
        }

        return $response->successful() ? $response->json() : null;
    }

    /**
     * Verifikasi webhook sesuai dokumentasi VINSIA Pay (dashboard: Merchant > Webhook, dan /docs):
     *
     *  - X-Vinsia-Pay-Signature-V2 = HMAC-SHA256("{timestamp}.{body mentah}", Client Secret)
     *  - X-Vinsia-Pay-Timestamp   : tolak bila lebih tua dari 5 menit (mencegah kiriman yang disadap diputar ulang)
     *
     * Hanya V2 yang diterima. Tanda tangan lama (X-Vinsia-Pay-Signature, tanpa timestamp) dan `signature_key`
     * ala Midtrans bersifat statis sehingga satu kiriman yang disadap bisa diputar ulang selamanya.
     * Kuncinya adalah Client Secret, BUKAN Server Key.
     */
    public function verifyWebhook(Request $request): bool
    {
        if ($mismatch = $this->environmentMismatch()) {
            Log::critical('VINSIA PAY webhook ditolak: '.$mismatch);

            return false;
        }

        $secret = (string) config('vinsiapay.client_secret');

        if ($secret === '') {
            Log::error('VINSIA PAY webhook ditolak: VINSIA_PAY_CLIENT_SECRET belum diisi.');

            return false;
        }

        $v2 = (string) $request->header('X-Vinsia-Pay-Signature-V2', '');
        $timestamp = (string) $request->header('X-Vinsia-Pay-Timestamp', '');

        if ($v2 === '' || ! ctype_digit($timestamp) || abs(time() - (int) $timestamp) > self::WEBHOOK_TOLERANCE_SECONDS) {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret), $v2);
    }
}
