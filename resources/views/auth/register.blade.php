@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-bold text-ink">Buat Akun Baru</h1>
        <p class="mt-1 text-sm text-muted">Daftar untuk mulai reservasi venue dan lapangan di VenYou.</p>
    </div>

    <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-ink">Nama Lengkap</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                class="input w-full"
                required
                autofocus
            >
            @error('name')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                class="input w-full"
                required
            >
            @error('email')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                placeholder="Minimal 8 karakter"
                class="input w-full"
                required
            >
            @error('password')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-ink">Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                placeholder="Ulangi password"
                class="input w-full"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-full">
            Daftar Sekarang
        </button>
    </form>

    @if (Route::has('login'))
        <p class="mt-6 text-center text-sm text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-brand hover:underline">Masuk di sini</a>
        </p>
    @endif
@endsection