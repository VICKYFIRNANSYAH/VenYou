<?php

use App\Http\Controllers\Admin\AccountingController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\Settings\ProfileController;
use App\Http\Controllers\Admin\Settings\RoleController;
use App\Http\Controllers\Admin\Settings\UserController;
use App\Http\Controllers\Admin\VenueController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Panel Admin (/admin/*) — dimuat dari routes/web.php
|--------------------------------------------------------------------------
| Satu blok per menu sidebar (config/admin_menu.php). Nama route mengikuti
| pola admin.{menu}.index agar menu otomatis menandai halaman aktif.
*/

// TODO: Tambahkan middleware ['auth', 'admin'] setelah fitur Auth & Role selesai
Route::prefix('admin')->name('admin.')->group(function () {
    // Utama
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Operasional
    Route::get('/reservasi', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/venue', [VenueController::class, 'index'])->name('venues.index');
    Route::get('/customer', [CustomerController::class, 'index'])->name('customers.index');

    // Keuangan
    Route::prefix('accounting')->group(function () {
        Route::get('/', [AccountingController::class, 'index'])->name('accounting.index');
        Route::get('/pembayaran', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    });

    // Sistem
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    Route::prefix('pengaturan')->name('settings.')->group(function () {
        Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
        Route::get('/pengguna', [UserController::class, 'index'])->name('users');
        Route::get('/peran', [RoleController::class, 'index'])->name('roles');
    });
});
