@extends('layouts.guest')

@section('title', 'Masuk ke Akun')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-bold text-ink">Masuk ke Akun</h1>
        <p class="mt-1 text-sm text-muted">Masuk untuk mengelola reservasi dan tiket venue kamu.</p>
    </div>

    {{-- Pesan error umum (misal kredensial salah) --}}
    @if (session('status'))
        <div class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Alamat Email</label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                class="input w-full"
                required
                autofocus
            >
            @error('email')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-ink">Kata Sandi</label>
            </div>
            <div class="relative flex items-center">
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="••••••••"
                    class="input w-full"
                    style="padding-right: 2.75rem;"
                    required
                >
                <button
                    type="button"
                    id="toggle-password"
                    class="absolute flex items-center justify-center text-muted hover:text-ink focus:outline-none transition-colors cursor-pointer"
                    style="right: 14px; top: 50%; transform: translateY(-50%); width: 24px; height: 24px;"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                >
                    <span id="eye-icon" class="flex items-center justify-center">
                        <x-icon name="eye" class="h-4 w-4" />
                    </span>
                    <span id="eye-off-icon" class="hidden flex items-center justify-center">
                        <x-icon name="eye-off" class="h-4 w-4" />
                    </span>
                </button>
            </div>
            @error('password')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <label for="remember" class="inline-flex cursor-pointer items-center select-none" style="gap: 6px;">
            <input
                type="checkbox"
                name="remember"
                id="remember"
                class="h-4 w-4 shrink-0 rounded border-line accent-brand"
            >
            <span class="text-sm text-muted hover:text-ink transition-colors">Ingat saya</span>
        </label>

        {{-- Tombol Submit --}}
        <button type="submit" class="btn btn-primary w-full">
            Masuk
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-muted">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-medium text-brand hover:underline">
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