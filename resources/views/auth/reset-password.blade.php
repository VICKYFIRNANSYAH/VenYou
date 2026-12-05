@extends('layouts.guest')

@section('title', 'Atur Ulang Kata Sandi')
@section('wrapper-width', 'max-w-md')

@section('content')
    <div class="mb-6 short:mb-4">
        <h1 class="font-display text-2xl font-extrabold tracking-tight text-ink">Buat Kata Sandi Baru</h1>
        <p class="mt-1.5 text-sm text-muted">Pilih kata sandi baru minimal 8 karakter untuk akunmu.</p>
    </div>

    <form action="{{ route('password.update') }}" method="POST" class="space-y-4 short:space-y-3">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="label">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email', $email) }}"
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
            <label for="password" class="label">Kata Sandi Baru</label>
            <input
                type="password"
                name="password"
                id="password"
                placeholder="Minimal 8 karakter"
                class="input w-full @error('password') !border-danger focus:!ring-danger/25 @enderror"
                required
                autofocus
                autocomplete="new-password"
            >
            @error('password')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-danger">
                    <x-icon name="alert" class="h-3.5 w-3.5 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">Ulangi Kata Sandi Baru</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                placeholder="Ketik ulang kata sandi"
                class="input w-full"
                required
                autocomplete="new-password"
            >
        </div>

        <button type="submit" class="btn btn-primary w-full py-3 text-sm shadow-soft short:py-2.5">
            Simpan Kata Sandi Baru
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-muted short:mt-4">
        <a href="{{ route('password.request') }}" class="font-semibold text-brand hover:underline">Minta tautan baru</a>
    </div>
@endsection
