<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Batalkan pesanan tiket yang melewati batas bayar setiap 5 menit
Schedule::command('bookings:expire-pending')->everyFiveMinutes();

// Bersihkan log percakapan chatbot yang melewati masa retensi audit (30 hari)
Schedule::command('chatbot:prune-messages')->daily();

// Optimasi media historis: jalankan sekali --force, lalu harian simulasi cek ukuran
Schedule::command('media:optimize --force')->dailyAt('03:00')->runInBackground();
