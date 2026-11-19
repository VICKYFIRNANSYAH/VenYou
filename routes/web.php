<?php

use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// TODO: Tambahkan middleware ['auth'] setelah fitur Auth & Role selesai
Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

// Panel admin (/admin/*)
require __DIR__.'/admin.php';
