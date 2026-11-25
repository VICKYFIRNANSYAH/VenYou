<?php

use App\Http\Controllers\Admin\AccountingController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CourtController;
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

// Proteksi panel admin: hanya user terautentikasi dengan peran admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Utama
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::redirect('/overview', '/admin', 301);

    // Operasional
    Route::get('/reservasi', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/reservasi/scan', [BookingController::class, 'scan'])->name('bookings.scan')->middleware('throttle:60,1');
    Route::post('/reservasi/bulk-action', [BookingController::class, 'bulkAction'])->name('bookings.bulk')->middleware('throttle:30,1');
    Route::patch('/reservasi/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::get('/venue', [VenueController::class, 'index'])->name('venues.index');
    Route::redirect('/venues', '/admin/venue', 301);
    Route::post('/venue', [VenueController::class, 'store'])->name('venues.store');
    Route::post('/venue/resolve-location', [VenueController::class, 'resolveLocation'])->name('venues.resolve-location');
    Route::post('/venue/bulk-action', [VenueController::class, 'bulkAction'])->name('venues.bulk')->middleware('throttle:30,1');
    Route::put('/venue/{venue}', [VenueController::class, 'update'])->name('venues.update');
    Route::patch('/venue/{venue}/status', [VenueController::class, 'updateStatus'])->name('venues.status');
    Route::delete('/venue/{venue}', [VenueController::class, 'destroy'])->name('venues.destroy');

    // Lapangan
    Route::post('/venue/{venue}/courts', [CourtController::class, 'store'])->name('venues.courts.store');
    Route::put('/courts/{court}', [CourtController::class, 'update'])->name('courts.update');
    Route::patch('/courts/{court}/status', [CourtController::class, 'updateStatus'])->name('courts.status');
    Route::delete('/courts/{court}', [CourtController::class, 'destroy'])->name('courts.destroy');

    Route::get('/customer', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customer/export', [CustomerController::class, 'export'])->name('customers.export');
    Route::redirect('/pembayaran', '/admin/accounting/pembayaran', 301);

    // Keuangan
    Route::prefix('accounting')->group(function () {
        Route::get('/', [AccountingController::class, 'index'])->name('accounting.index');
        Route::get('/export', [AccountingController::class, 'export'])->name('accounting.export');
        Route::get('/pembayaran', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/laporan/export-csv', [ReportController::class, 'exportCsv']);
        Route::get('/laporan/export-xlsx', [ReportController::class, 'exportXlsx'])->name('reports.export.xlsx');
    });

    // Sistem
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-log/export', [ActivityLogController::class, 'export'])->name('activity-logs.export');

    Route::prefix('pengaturan')->name('settings.')->group(function () {
        Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
        Route::post('/profil', [ProfileController::class, 'update'])->name('profile.update');

        Route::middleware('admin:user-list')->group(function () {
            Route::get('/pengguna', [UserController::class, 'index'])->name('users');
            Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
            Route::post('/pengguna/bulk-action', [UserController::class, 'bulkAction'])->name('users.bulk')->middleware('throttle:30,1');
            Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
            Route::patch('/pengguna/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
            Route::patch('/pengguna/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');
            Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        });

        Route::middleware('admin:role-list')->group(function () {
            Route::get('/peran', [RoleController::class, 'index'])->name('roles');
            Route::post('/peran', [RoleController::class, 'store'])->name('roles.store');
            Route::post('/peran/duplicate', [RoleController::class, 'duplicate'])->name('roles.duplicate');
            Route::put('/peran/{role}', [RoleController::class, 'update'])->name('roles.update');
            Route::delete('/peran/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
        });
    });
});
