<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirect;
use Throwable;

/** Masuk atau daftar dengan akun Google (OAuth 2.0). */
class GoogleAuthController extends Controller
{
    public static function isConfigured(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    public function redirect(): SymfonyRedirect
    {
        abort_unless(self::isConfigured(), 404);

        return Socialite::driver('google')->scopes(['openid', 'profile', 'email'])->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        abort_unless(self::isConfigured(), 404);

        // Pengguna menolak izin atau Google mengembalikan error.
        if ($request->filled('error')) {
            return $this->fail('Masuk dengan Google dibatalkan.');
        }

        try {
            $google = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::warning('Login Google gagal', ['error' => $e->getMessage()]);

            return $this->fail('Masuk dengan Google gagal. Silakan coba lagi.');
        }

        $email = Str::lower(trim((string) $google->getEmail()));
        if ($email === '' || ! $this->emailIsVerified($google)) {
            return $this->fail('Akun Google Anda tidak memiliki email yang terverifikasi.');
        }

        $user = User::where('google_id', $google->getId())->first() ?? $this->linkOrCreate($google, $email);

        if (! $user->isActive()) {
            return $this->fail('Akun Anda sedang dinonaktifkan. Silakan hubungi administrator.');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        $default = $user->role === User::ROLE_ADMIN ? route('admin.dashboard') : route('profile.edit');

        return redirect()->intended($default);
    }

    /** Tautkan ke akun dengan email yang sama (email Google sudah terverifikasi), atau buat akun customer baru. */
    private function linkOrCreate(SocialiteUser $google, string $email): User
    {
        $user = User::whereRaw('lower(email) = ?', [$email])->first();

        if ($user === null) {
            $new = new User([
                'name' => $google->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'google_id' => $google->getId(),
                'avatar' => $google->getAvatar(),
                'password' => Str::random(40), // tidak dipakai; otomatis di-hash oleh casts()
                'role' => User::ROLE_CUSTOMER,
            ]);
            $new->email_verified_at = now();
            $new->save();

            return $new;
        }

        $user->google_id = $google->getId();
        $user->avatar ??= $google->getAvatar();

        // Akun lokal yang emailnya belum terverifikasi bisa saja dibuat orang lain dengan email ini.
        // Kata sandi lamanya dibuang agar pembuat akun palsu itu tidak ikut mendapat akses.
        if ($user->email_verified_at === null) {
            $user->password = Str::random(40);
            $user->setRememberToken(Str::random(60));
            $user->email_verified_at = now();
        }

        $user->save();

        return $user;
    }

    private function emailIsVerified(SocialiteUser $google): bool
    {
        $raw = (array) ($google->user ?? []);

        return filter_var($raw['email_verified'] ?? $raw['verified_email'] ?? false, FILTER_VALIDATE_BOOLEAN);
    }

    private function fail(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['login' => $message]);
    }
}
