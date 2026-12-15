<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\VenueCatalogController;
use App\Models\Court;
use App\Models\Venue;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $topVenues = collect();
    $stats = ['venues' => 0, 'courts' => 0, 'rating' => null];

    if (Schema::hasTable('venues')) {
        $sports = ['futsal', 'badminton', 'basket'];
        $topVenues = collect($sports)->map(function (string $sport) {
            return Venue::query()
                ->where('is_active', true)
                ->where('sport', $sport)
                ->with('courts')
                ->withMin(['courts as price_start' => fn ($q) => $q->where('is_active', true)], 'price_per_hour')
                ->orderByDesc('rating')
                ->orderByDesc('reviews_count')
                ->orderBy('id')
                ->first();
        })->filter()->values();

        // Angka di kartu statistik diambil dari data nyata, bukan ditulis manual.
        $stats = [
            'venues' => Venue::query()->where('is_active', true)->count(),
            'courts' => Court::query()->where('is_active', true)->whereHas('venue', fn ($q) => $q->where('is_active', true))->count(),
            'rating' => Venue::query()->where('is_active', true)->where('rating', '>', 0)->avg('rating'),
        ];
    }

    return view('welcome', compact('topVenues', 'stats'));
});

// Auth
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1')->name('register.store');
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:30,1')->name('login.store');
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->middleware('throttle:20,1')->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('throttle:20,1')->name('auth.google.callback');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
Route::get('/lupa-password', [ForgotPasswordController::class, 'create'])->name('password.request');
Route::post('/lupa-password', [ForgotPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'store'])->middleware('throttle:10,1')->name('password.update');

// Katalog venue
Route::get('/venues', [VenueCatalogController::class, 'index'])->name('venues.index');
Route::get('/venues/{venue:slug}', [VenueCatalogController::class, 'show'])->name('venues.show');
Route::redirect('/venue', '/venues', 301);
Route::get('/venue/{slug}', fn ($slug) => redirect('/venues/'.$slug, 301));

// Halaman Kontak & Bantuan
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');

// Syarat & Ketentuan Layanan
Route::view('/syarat-ketentuan', 'terms')->name('terms');
Route::redirect('/syarat-dan-ketentuan', '/syarat-ketentuan', 301);

// FAQ
Route::view('/faq', 'faq')->name('faq.index');

// SEO: robots.txt dan sitemap.xml dinamis (menggantikan public/robots.txt statis)
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);

// Profil pengguna, riwayat booking, & asisten chatbot (terpadu khusus user login)
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/pesanan', fn () => redirect()->route('profile.edit', ['tab' => 'pesanan']))->name('bookings.index');
    Route::post('/pesanan/{booking:code}/ulasan', [ReviewController::class, 'store'])->middleware('throttle:10,1')->name('reviews.store');
    Route::put('/ulasan/{review}', [ReviewController::class, 'update'])->middleware('throttle:20,1')->name('reviews.update');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->middleware('throttle:20,1')->name('reviews.destroy');
    Route::get('/dashboard', fn () => redirect()->route('profile.edit'))->name('dashboard');

    Route::prefix('chatbot')->name('chatbot.')->group(function () {
        Route::get('/history', [ChatbotController::class, 'history'])->name('history');
        Route::post('/message', [ChatbotController::class, 'send'])->middleware('throttle:30,1')->name('send');
        Route::post('/nearest', [ChatbotController::class, 'nearest'])->middleware('throttle:30,1')->name('nearest');
        Route::post('/book', [ChatbotController::class, 'book'])->middleware('throttle:10,1')->name('book');
        Route::delete('/history', [ChatbotController::class, 'reset'])->name('reset');
    });
});

// Pemesanan (pemesan tamu tidak perlu login; halaman status memakai signed URL)
Route::get('/booking/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
Route::post('/booking', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('booking.store');
Route::get('/booking/{booking:code}', [BookingController::class, 'show'])->middleware('signed')->name('booking.show');
Route::post('/booking/{booking:code}/cancel', [BookingController::class, 'cancel'])->middleware('signed')->name('booking.cancel');

// Pembayaran via Payment Gateway (route bertanda tangan, dipanggil dari halaman status booking)
Route::post('/payment/{booking:code}/create', [PaymentController::class, 'create'])
    ->middleware('signed')->name('payment.create');
Route::get('/payment/{booking:code}/status', [PaymentController::class, 'status'])
    ->middleware('signed')->name('payment.status');
// Webhook gateway: tanpa session/CSRF, diverifikasi lewat signature_key
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])
    ->name('payment.webhook');

// Panel admin (/admin/*)
require __DIR__.'/admin.php';
