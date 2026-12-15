<?php

// Catatan: ?: (bukan nilai bawaan env()) supaya baris kosong di .env (VINSIA_PAY_BASE_URL=) tidak merusak URL.
$baseUrl = rtrim(env('VINSIA_PAY_BASE_URL') ?: 'https://pay.vinsia.web.id', '/');

return [
    'base_url' => $baseUrl,
    'client_id' => env('VINSIA_PAY_CLIENT_ID'),
    'client_key' => env('VINSIA_PAY_CLIENT_KEY'),
    'server_key' => env('VINSIA_PAY_SERVER_KEY'),
    // Client Secret = kunci untuk MEMVERIFIKASI webhook (dashboard: Merchant > Kredensial). Bukan Server Key.
    'client_secret' => env('VINSIA_PAY_CLIENT_SECRET'),
    'environment' => env('VINSIA_PAY_ENV', 'sandbox'),
    // Izinkan sandbox di production untuk mode simulasi (tugas kuliah, tidak ada uang yang ditagih).
    'simulation' => (bool) env('VINSIA_PAY_SIMULASI', false),
    // Hanya catatan. Alamat webhook didaftarkan di dashboard VINSIA Pay (Merchant > Webhook), bukan dikirim dari kode.
    'webhook_url' => env('VINSIA_PAY_WEBHOOK_URL'),
    'snap_js' => $baseUrl.'/snap/snap.js',
];
