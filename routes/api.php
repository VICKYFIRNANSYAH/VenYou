<?php

use App\Http\Controllers\Api\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rute stateless API untuk callback webhook dan integrasi pihak ketiga.
|
*/

Route::post('/webhooks/payment', [PaymentWebhookController::class, 'handle'])
    ->name('api.webhooks.payment');
