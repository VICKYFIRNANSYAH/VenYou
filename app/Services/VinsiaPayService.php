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
        return ! empty(config('vinsiapay.server_key')) && ! empty(config('vinsiapay.client_key'));
    }

    /**
     * Buat transaksi dan dapatkan Snap token + redirect_url.
     *
     * @return array{token: string, redirect_url: string}
     */
    public function createTransaction(string $orderId, int $grossAmount, array $customer, array $items = []): array
    {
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
     *  - X-Vinsia-Pay-Signature   : HMAC-SHA256(body mentah, Client Secret); hanya dipakai bila V2 tidak ada (merchant lama)
     *
     * Kuncinya adalah Client Secret, BUKAN Server Key, dan tidak ada `signature_key` ala Midtrans di badan permintaan.
     */
    public function verifyWebhook(Request $request): bool
    {
        $body = $request->getContent();
        $payload = $request->all();

        // 1. Dukung verifikasi standar Midtrans signature_key (SHA512) jika disediakan di payload
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $serverKey = (string) config('vinsiapay.server_key');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($signatureKey !== '' && $serverKey !== '' && $orderId !== '' && $statusCode !== '') {
            $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);
            if (hash_equals($expected, $signatureKey)) {
                return true;
            }
        }

        // 2. Verifikasi HMAC-SHA256 via Client Secret (Header X-Vinsia-Pay-Signature / V2)
        $secret = (string) config('vinsiapay.client_secret');

        if ($secret === '') {
            Log::error('VINSIA PAY webhook ditolak: VINSIA_PAY_CLIENT_SECRET belum diisi.');

            return false;
        }

        $v2 = (string) $request->header('X-Vinsia-Pay-Signature-V2', '');
        $timestamp = (string) $request->header('X-Vinsia-Pay-Timestamp', '');

        if ($v2 !== '') {
            if (! ctype_digit($timestamp) || abs(time() - (int) $timestamp) > self::WEBHOOK_TOLERANCE_SECONDS) {
                return false;
            }

            return hash_equals(hash_hmac('sha256', $timestamp.'.'.$body, $secret), $v2);
        }

        $legacy = (string) $request->header('X-Vinsia-Pay-Signature', '');

        return $legacy !== '' && hash_equals(hash_hmac('sha256', $body, $secret), $legacy);
    }
}
