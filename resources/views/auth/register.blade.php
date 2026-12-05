@extends('layouts.guest')

@section('title', 'Daftar Akun Baru')
@section('wrapper-width', 'max-w-lg')

@section('content')
    <div class="mb-6">
        <h1 class="font-display text-2xl font-extrabold tracking-tight text-ink">Buat Akun Baru</h1>
        <p class="mt-1.5 text-sm text-muted">Daftar untuk mulai reservasi venue dan lapangan di VenYou.</p>
    </div>

    <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
        @csrf

        {{-- Nama Lengkap (Full Width) --}}
        <div>
            <label for="name" class="label">Nama Lengkap</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Andi Pratama"
                class="input w-full @error('name') !border-danger focus:!ring-danger/25 @enderror"
                required
                autofocus
                autocomplete="name"
            >
            @error('name')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-danger">
                    <x-icon name="alert" class="h-3.5 w-3.5 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        {{-- Baris 2 Kolom: Email & WhatsApp --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="email" class="label">Alamat Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    class="input w-full @error('email') !border-danger focus:!ring-danger/25 @enderror"
                    required
                    autocomplete="email"
                >
                @error('email')
                    <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-danger">
                        <x-icon name="alert" class="h-3.5 w-3.5 shrink-0" />
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label for="phone" class="label">Nomor WhatsApp / HP</label>
                <input
                    type="tel"
                    name="phone"
                    id="phone"
                    value="{{ old('phone') }}"
                    placeholder="08xxxxxxxxxx"
                    class="input w-full @error('phone') !border-danger focus:!ring-danger/25 @enderror"
                    autocomplete="tel"
                >
                @error('phone')
                    <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-danger">
                        <x-icon name="alert" class="h-3.5 w-3.5 shrink-0" />
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>
        </div>

        {{-- Baris 2 Kolom: Kata Sandi & Konfirmasi --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="label">Kata Sandi</label>
                <div class="relative flex items-center">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Min. 8 karakter"
                        class="input w-full pr-11 @error('password') !border-danger focus:!ring-danger/25 @enderror"
                        required
                        autocomplete="new-password"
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

            <div>
                <label for="password_confirmation" class="label">Konfirmasi Sandi</label>
                <div class="relative flex items-center">
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        placeholder="Ulangi kata sandi"
                        class="input w-full pr-11"
                        required
                        autocomplete="new-password"
                    >
                    <button
                        type="button"
                        id="toggle-password-confirmation"
                        class="absolute inset-y-0 right-0 flex w-11 cursor-pointer items-center justify-center rounded-r-lg text-muted transition-colors hover:text-ink focus-visible:text-brand focus-visible:outline-none"
                        aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                    >
                        <span id="eye-icon-confirmation"><x-icon name="eye" class="h-4 w-4" /></span>
                        <span id="eye-off-icon-confirmation" class="hidden"><x-icon name="eye-off" class="h-4 w-4" /></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Persetujuan Syarat & Ketentuan --}}
        <div>
            <label for="terms" class="flex cursor-pointer select-none items-start gap-2">
                <input
                    type="checkbox"
                    name="terms"
                    id="terms"
                    value="1"
                    {{ old('terms') ? 'checked' : '' }}
                    class="mt-0.5 h-4 w-4 shrink-0 rounded border-line accent-brand"
                >
                <span class="text-sm leading-relaxed text-muted">
                    Saya menyetujui <a href="{{ route('terms') }}" class="text-brand hover:underline" target="_blank">Syarat & Ketentuan</a> serta Kebijakan Privasi VenYou.
                </span>
            </label>
            @error('terms')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-danger">
                    <x-icon name="alert" class="h-3.5 w-3.5 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        {{-- Tombol Submit --}}
        <button type="submit" class="btn btn-primary w-full py-3 text-sm shadow-soft">
            Daftar Sekarang
        </button>
    </form>

    @include('auth._google', ['label' => 'Daftar dengan Google'])

    <div class="mt-6 text-center text-sm text-muted">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">
            Masuk di sini
        </a>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function setupPasswordToggle(btnId, inputId, eyeId, eyeOffId) {
            const toggleBtn = document.getElementById(btnId);
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(eyeId);
            const eyeOffIcon = document.getElementById(eyeOffId);

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    if (eyeIcon) eyeIcon.classList.toggle('hidden', isPassword);
                    if (eyeOffIcon) eyeOffIcon.classList.toggle('hidden', !isPassword);
                });
            }
        }

        setupPasswordToggle('toggle-password', 'password', 'eye-icon', 'eye-off-icon');
        setupPasswordToggle('toggle-password-confirmation', 'password_confirmation', 'eye-icon-confirmation', 'eye-off-icon-confirmation');
    });
</script>
@endpush
