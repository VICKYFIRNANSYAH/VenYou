@extends('layouts.app')

@section('title', 'Profil Saya - VenYou')

@section('content')
<div class="mx-auto max-w-3xl py-12 px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-ink">Profil Saya</h1>
        <p class="mt-1 text-muted">Kelola informasi akun dan preferensi Anda.</p>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="mb-6 rounded-lg bg-green-500/10 border border-green-500/30 p-4 text-green-400 text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-6 rounded-lg bg-red-500/10 border border-red-500/30 p-4 text-red-400 text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form profil --}}
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Avatar --}}
        <div class="card p-6">
            <h2 class="mb-4 text-lg font-semibold text-ink">Foto Profil</h2>
            <div class="flex items-center gap-4">
                <div class="relative">
                    @if (auth()->user()->avatarUrl())
                        <img src="{{ auth()->user()->avatarUrl() }}" alt="Avatar" class="h-20 w-20 rounded-full object-cover ring-2 ring-line">
                    @else
                        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-brand text-2xl font-bold text-brand-ink">
                            {{ $initials }}
                        </div>
                    @endif
                </div>
                <div>
                    <label class="btn btn-secondary" for="avatar">
                        <x-icon name="camera" class="h-4 w-4" /> Ganti Foto
                        <input type="file" id="avatar" name="avatar" accept="image/*" class="sr-only" @change="this.form.submit()">
                    </label>
                    <p class="mt-1 text-xs text-muted">Maksimal 2MB. Format: JPG, PNG, WebP.</p>
                </div>
            </div>
        </div>

        {{-- Informasi dasar --}}
        <div class="card p-6 space-y-4">
            <h2 class="text-lg font-semibold text-ink">Informasi Dasar</h2>

            <div>
                <label for="name" class="label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required
                       class="input mt-1 w-full" autocomplete="name" placeholder="Nama lengkap">
                @error('name')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="label">Email <span class="text-danger">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                       class="input mt-1 w-full" autocomplete="email" placeholder="email@domain.com">
                @error('email')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="label">Nomor WhatsApp</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                       class="input mt-1 w-full" autocomplete="tel" placeholder="08xx-xxxx-xxxx">
                <p class="mt-1 text-xs text-muted">Digunakan untuk notifikasi booking & login.</p>
                @error('phone')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Ganti kata sandi --}}
        <div class="card p-6 space-y-4 border-danger/20">
            <h2 class="flex items-center gap-2 text-lg font-semibold text-ink">
                <x-icon name="lock" class="h-5 w-5 text-danger" /> Keamanan
            </h2>
            <p class="text-sm text-muted">Kosongkan jika tidak ingin mengubah kata sandi.</p>

            <div>
                <label for="current_password" class="label">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                <input type="password" id="current_password" name="current_password"
                       class="input mt-1 w-full" autocomplete="current-password" placeholder="Masukkan kata sandi saat ini">
                @error('current_password')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="label">Kata Sandi Baru <span class="text-danger">*</span></label>
                <input type="password" id="password" name="password"
                       class="input mt-1 w-full" autocomplete="new-password" placeholder="Minimal 8 karakter">
                @error('password')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="label">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="input mt-1 w-full" autocomplete="new-password" placeholder="Ulangi kata sandi baru">
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Preferensi --}}
        <div class="card p-6 space-y-4">
            <h2 class="text-lg font-semibold text-ink">Preferensi</h2>

            <div class="flex items-center justify-between">
                <div>
                    <p class="font-medium text-ink">Mode Gelap</p>
                    <p class="text-sm text-muted">Ikuti preferensi sistem</p>
                </div>
                <x-theme-toggle />
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <p class="font-medium text-ink">Notifikasi WhatsApp</p>
                    <p class="text-sm text-muted">Reminder booking & status pembayaran</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-line peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-brand/50 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-line after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand"></div>
                </label>
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <p class="font-medium text-ink">Notifikasi Email</p>
                    <p class="text-sm text-muted">Invoice, konfirmasi, & promo</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-line peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-brand/50 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-line after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand"></div>
                </label>
            </div>
        </div>

        {{-- Tombol simpan --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <x-icon name="save" class="h-4 w-4" /> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection