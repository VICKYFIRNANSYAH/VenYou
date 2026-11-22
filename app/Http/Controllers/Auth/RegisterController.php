<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // Otomatis di-hash karena casts() di User.php
            'role' => User::ROLE_CUSTOMER,
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'ProsesRegistrasi berhasil! Selamat datang di VenYou.');
    }
}
