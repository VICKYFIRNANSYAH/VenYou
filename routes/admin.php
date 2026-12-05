<?php

use App\Http\Controllers\Admin\AccountingController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CourtController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\Settings\ProfileController;
use App\Http\Controllers\Admin\Settings\RoleController;
use App\Http\Controllers\Admin\Settings\UserController;
use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\VenuePhotoController;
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
    Route::get('/reservasi', [BookingController::class, 'index'])->name('bookings.index')->middleware('admin:booking-list');
    Route::post('/reservasi/scan', [BookingController::class, 'scan'])->name('bookings.scan')->middleware('throttle:60,1')->middleware('admin:booking-checkin');
    Route::post('/reservasi/bulk-action', [BookingController::class, 'bulkAction'])->name('bookings.bulk')->middleware('throttle:30,1');  // izin per aksi dicek di controller
    Route::patch('/reservasi/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status'); // izin per status dicek di controller
    Route::get('/venue', [VenueController::class, 'index'])->name('venues.index')->middleware('admin:venue-list');
    Route::redirect('/venues', '/admin/venue', 301);
    Route::post('/venue', [VenueController::class, 'store'])->name('venues.store')->middleware('admin:venue-create');
    Route::post('/venue/resolve-location', [VenueController::class, 'resolveLocation'])->name('venues.resolve-location')->middleware('admin:venue-create');
    Route::post('/venue/bulk-action', [VenueController::class, 'bulkAction'])->name('venues.bulk')->middleware('throttle:30,1');  // izin per aksi dicek di controller
    Route::put('/venue/{venue}', [VenueController::class, 'update'])->name('venues.update')->middleware('admin:venue-edit');
    Route::patch('/venue/{venue}/status', [VenueController::class, 'updateStatus'])->name('venues.status')->middleware('admin:venue-edit');
    Route::delete('/venue/{venue}', [VenueController::class, 'destroy'])->name('venues.destroy')->middleware('admin:venue-delete');

    // Galeri foto venue (unggah banyak foto, kompres otomatis)
    Route::post('/venue/{venue}/photos', [VenuePhotoController::class, 'store'])->name('venues.photos.store')->middleware(['throttle:20,1', 'admin:venue-edit']);
    Route::put('/venue/{venue}/photos/{photo}', [VenuePhotoController::class, 'update'])->name('venues.photos.update')->middleware('admin:venue-edit');
    Route::patch('/venue/{venue}/photos/{photo}/move', [VenuePhotoController::class, 'move'])->name('venues.photos.move')->middleware('admin:venue-edit');
    Route::delete('/venue/{venue}/photos/{photo}', [VenuePhotoController::class, 'destroy'])->name('venues.photos.destroy')->middleware('admin:venue-edit');

    // Lapangan
    Route::post('/venue/{venue}/courts', [CourtController::class, 'store'])->name('venues.courts.store')->middleware('admin:venue-edit');
    Route::put('/courts/{court}', [CourtController::class, 'update'])->name('courts.update')->middleware('admin:venue-edit');
    Route::patch('/courts/{court}/status', [CourtController::class, 'updateStatus'])->name('courts.status')->middleware('admin:venue-edit');
    Route::delete('/courts/{court}', [CourtController::class, 'destroy'])->name('courts.destroy')->middleware('admin:venue-delete');

    Route::get('/customer', [CustomerController::class, 'index'])->name('customers.index')->middleware('admin:customer-list');
    Route::get('/customer/export', [CustomerController::class, 'export'])->name('customers.export')->middleware('admin:customer-export');
    Route::redirect('/pembayaran', '/admin/accounting/pembayaran', 301);

    // Ulasan venue (moderasi)
    Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index')->middleware('admin:review-list');
    Route::patch('/ulasan/{review}/visibility', [ReviewController::class, 'toggleVisibility'])->name('reviews.visibility')->middleware('admin:review-moderate');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy')->middleware('admin:review-moderate');

    // Kotak Pesan (Inbox formulir kontak)
    Route::get('/pesan-masuk', [MessageController::class, 'index'])->name('messages.index')->middleware('admin:message-list');
    Route::post('/pesan-masuk/bulk-action', [MessageController::class, 'bulkAction'])->name('messages.bulk')->middleware(['admin:message-list', 'throttle:30,1']);
    Route::get('/pesan-masuk/{message}', [MessageController::class, 'show'])->name('messages.show')->middleware('admin:message-list');
    Route::patch('/pesan-masuk/{message}/toggle-read', [MessageController::class, 'toggleRead'])->name('messages.toggle-read')->middleware('admin:message-list');
    Route::delete('/pesan-masuk/{message}', [MessageController::class, 'destroy'])->name('messages.destroy')->middleware('admin:message-delete');

    // Keuangan
    Route::prefix('accounting')->group(function () {
        Route::get('/', [AccountingController::class, 'index'])->name('accounting.index')->middleware('admin:accounting-list');
        Route::get('/export', [AccountingController::class, 'export'])->name('accounting.export')->middleware('admin:report-export');
        Route::get('/pembayaran', [PaymentController::class, 'index'])->name('payments.index')->middleware('admin:accounting-list');
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index')->middleware('admin:accounting-list');
        Route::get('/laporan/export', [ReportController::class, 'export'])->name('reports.export')->middleware('admin:report-export');
        Route::get('/laporan/export-csv', [ReportController::class, 'exportCsv'])->middleware('admin:report-export');
        Route::get('/laporan/export-xlsx', [ReportController::class, 'exportXlsx'])->name('reports.export.xlsx')->middleware('admin:report-export');
    });

    // Sistem
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-log/export', [ActivityLogController::class, 'export'])->name('activity-logs.export');

    Route::prefix('pengaturan')->name('settings.')->group(function () {
        Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
        Route::post('/profil', [ProfileController::class, 'update'])->name('profile.update');

        // Izin dicek per aksi: melihat daftar TIDAK berarti boleh mengubah, menghapus, atau mengganti sandi.
        Route::get('/pengguna', [UserController::class, 'index'])->name('users')->middleware('admin:user-list');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store')->middleware('admin:user-create');
        Route::post('/pengguna/bulk-action', [UserController::class, 'bulkAction'])->name('users.bulk')->middleware(['admin:user-list', 'throttle:30,1']); // izin per aksi dicek di controller
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update')->middleware('admin:user-edit');
        Route::patch('/pengguna/{user}/role', [UserController::class, 'updateRole'])->name('users.role')->middleware('admin:user-edit');
        Route::patch('/pengguna/{user}/status', [UserController::class, 'updateStatus'])->name('users.status')->middleware('admin:user-edit');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('admin:user-delete');

        Route::get('/peran', [RoleController::class, 'index'])->name('roles')->middleware('admin:role-list');
        Route::post('/peran', [RoleController::class, 'store'])->name('roles.store')->middleware('admin:role-create');
        Route::post('/peran/duplicate', [RoleController::class, 'duplicate'])->name('roles.duplicate')->middleware('admin:role-create');
        Route::put('/peran/{role}', [RoleController::class, 'update'])->name('roles.update')->middleware('admin:role-edit');
        Route::delete('/peran/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('admin:role-delete');
    });
});
