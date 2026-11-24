<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi login (mendukung email atau username)
     */
    public function store(Request $request): RedirectResponse
    {
        $loginInput = $request->input('login') ?? $request->input('email');

        $request->merge(['login' => $loginInput]);

        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $password = $request->input('password');
        $remember = $request->boolean('remember');

        // Tentukan field autentikasi: email atau nama/username
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $authenticated = Auth::attempt([$fieldType => $loginInput, 'password' => $password], $remember);

        // Jika belum berhasil dan fieldType bukan email, coba juga jika ada kolom username
        if (! $authenticated && $fieldType === 'name' && Schema::hasColumn('users', 'username')) {
            $authenticated = Auth::attempt(['username' => $loginInput, 'password' => $password], $remember);
        }

        if ($authenticated) {
            /** @var User $user */
            $user = Auth::user();

            if (! $user->isActive()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi administrator.',
                ])->onlyInput('login', 'email');
            }

            $request->session()->regenerate();

            // Jika user adalah admin, arahkan ke dashboard admin
            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            // Jika user biasa/customer, arahkan ke profil terpadu
            return redirect()->intended(route('profile.edit'));
        }

        return back()->withErrors([
            'login' => 'Email/username atau kata sandi yang kamu masukkan salah.',
            'email' => 'Email/username atau kata sandi yang kamu masukkan salah.',
        ])->onlyInput('login', 'email');
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
