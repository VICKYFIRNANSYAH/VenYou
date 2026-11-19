<?php

return [
    'base_url' => env('VINSIA_PAY_BASE_URL', 'https://pay.vinsia.web.id'),
    'client_id' => env('VINSIA_PAY_CLIENT_ID'),
    'client_key' => env('VINSIA_PAY_CLIENT_KEY'),
    'server_key' => env('VINSIA_PAY_SERVER_KEY'),
    'environment' => env('VINSIA_PAY_ENV', 'sandbox'),
    'webhook_url' => env('VINSIA_PAY_WEBHOOK_URL'),
    'snap_js' => env('VINSIA_PAY_BASE_URL', 'https://pay.vinsia.web.id').'/snap/snap.js',
];
