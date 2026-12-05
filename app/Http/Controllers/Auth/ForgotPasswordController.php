<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        // Hanya akun aktif yang dikirimi tautan. Jawaban selalu sama agar email terdaftar tidak bisa ditebak.
        $user = User::where('email', $data['email'])->where('status', '!=', User::STATUS_INACTIVE)->first();

        if ($user) {
            Password::sendResetLink(['email' => $user->email]);
        }

        return back()->with('success', 'Jika email terdaftar, tautan untuk mengatur ulang kata sandi sudah kami kirim. Periksa kotak masuk dan folder spam.');
    }
}
