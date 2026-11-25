<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'password' => $request->validated('password'), // Otomatis di-hash karena casts() di User.php
            'role' => User::ROLE_CUSTOMER,
        ]);

        Auth::login($user);

        // Pesanan tamu TIDAK otomatis ditautkan lewat email: email belum diverifikasi, jadi siapa pun bisa
        // mendaftar dengan email orang lain. Pesanan tamu ditautkan lewat Cek Pesanan (kode booking + nomor WhatsApp).

        return redirect('/')->with('success', 'Registrasi berhasil! Selamat datang di VenYou.');
    }
}
