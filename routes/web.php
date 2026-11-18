<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Panel admin (/admin/*)
require __DIR__.'/admin.php';
