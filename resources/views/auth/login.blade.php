@extends('layouts.guest')

@section('title', 'Masuk ke Akun')
@section('wrapper-width', 'max-w-md')

@section('content')
    <div class="mb-6 short:mb-4">
        <h1 class="font-display text-2xl font-extrabold tracking-tight text-ink">Masuk ke Akun</h1>
        <p class="mt-1.5 text-sm text-muted">Masuk untuk mengelola reservasi dan tiket venue kamu.</p>
    </div>

    <form action="{{ route('login.store') }}" method="POST" class="space-y-4 short:space-y-3">
        @csrf

        {{-- Email atau Username --}}
        <div>
            <label for="login" class="label">Email atau Username</label>
            <input
                type="text"
                name="login"
                id="login"
                value="{{ old('login', old('email')) }}"
                placeholder="nama@email.com atau username"
                class="input w-full @if($errors->has('login') || $errors->has('email')) !border-danger focus:!ring-danger/25 @endif"
                required
                autofocus
                autocomplete="username"
            >
            @if ($errors->has('login') || $errors->has('email'))
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-danger">
                    <x-icon name="alert" class="h-3.5 w-3.5 shrink-0" />
                    <span>{{ $errors->first('login') ?: $errors->first('email') }}</span>
                </p>
            @endif
        </div>

        {{-- Password --}}
        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="label">Kata Sandi</label>
                <a href="{{ route('password.request') }}" class="mb-1.5 text-xs font-semibold text-brand hover:underline">Lupa kata sandi?</a>
            </div>
            <div class="relative flex items-center">
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="••••••••"
                    class="input w-full pr-11 @error('password') !border-danger focus:!ring-danger/25 @enderror"
                    required
                    autocomplete="current-password"
                >
                <button
                    type="button"
                    id="toggle-password"
                    class="absolute inset-y-0 right-0 flex w-11 cursor-pointer items-center justify-center rounded-r-lg text-muted transition-colors hover:text-ink focus-visible:text-brand focus-visible:outline-none"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                >
                    <span id="eye-icon"><x-icon name="eye" class="h-4 w-4" /></span>
                    <span id="eye-off-icon" class="hidden"><x-icon name="eye-off" class="h-4 w-4" /></span>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-danger">
                    <x-icon name="alert" class="h-3.5 w-3.5 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center justify-between pt-0.5">
            <label for="remember" class="inline-flex cursor-pointer select-none items-center gap-2">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    class="h-4 w-4 shrink-0 rounded border-line accent-brand"
                >
                <span class="text-sm text-muted transition-colors hover:text-ink">Ingat saya</span>
            </label>
        </div>

        {{-- Tombol Submit --}}
        <button type="submit" class="btn btn-primary w-full py-3 text-sm shadow-soft short:py-2.5">
            Masuk
        </button>
    </form>

    @include('auth._google', ['label' => 'Masuk dengan Google'])

    <div class="mt-6 text-center text-sm text-muted short:mt-4">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-brand hover:underline">
            Daftar sekarang
        </a>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        const eyeOffIcon = document.getElementById('eye-off-icon');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                eyeIcon.classList.toggle('hidden', isPassword);
                eyeOffIcon.classList.toggle('hidden', !isPassword);
            });
        }
    });
</script>
@endpush
