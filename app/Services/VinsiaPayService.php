<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Client untuk VINSIA PAY (Midtrans-compatible Snap gateway).
 * Server key hanya dipakai di backend — tidak pernah dikirim ke browser.
 */
class VinsiaPayService
{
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

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.config('vinsiapay.server_key'),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->timeout(20)->post(rtrim(config('vinsiapay.base_url'), '/').'/snap/v1/transactions', $payload);

        if (! $response->successful()) {
            Log::warning('VINSIA PAY create transaction failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new RuntimeException('Gagal membuat transaksi VINSIA PAY (HTTP '.$response->status().').');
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

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.config('vinsiapay.server_key'),
            'Accept' => 'application/json',
        ])->timeout(15)->get(rtrim(config('vinsiapay.base_url'), '/').'/v2/'.$orderId.'/status');

        return $response->successful() ? $response->json() : null;
    }

    /** Verifikasi signature webhook (Midtrans-style: sha512(order_id|status_code|gross_amount|server_key)). */
    public function verifySignature(array $payload): bool
    {
        $expected = $payload['signature_key'] ?? '';
        $orderId = $payload['order_id'] ?? '';
        $statusCode = $payload['status_code'] ?? '';
        $gross = $payload['gross_amount'] ?? '';
        $key = config('vinsiapay.server_key');

        $computed = hash('sha512', $orderId.'|'.$statusCode.'|'.$gross.'|'.$key);

        return hash_equals($computed, (string) $expected);
    }
}
