@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi')
@section('wrapper-width', 'max-w-md')

@section('content')
    <div class="mb-6 short:mb-4">
        <h1 class="font-display text-2xl font-extrabold tracking-tight text-ink">Lupa Kata Sandi?</h1>
        <p class="mt-1.5 text-sm text-muted">Masukkan email akunmu. Kami kirim tautan untuk membuat kata sandi baru.</p>
    </div>

    <form action="{{ route('password.email') }}" method="POST" class="space-y-4 short:space-y-3">
        @csrf

        <div>
            <label for="email" class="label">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                class="input w-full @error('email') !border-danger focus:!ring-danger/25 @enderror"
                required
                autofocus
                autocomplete="email"
            >
            @error('email')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-danger">
                    <x-icon name="alert" class="h-3.5 w-3.5 shrink-0" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-full py-3 text-sm shadow-soft short:py-2.5">
            Kirim Tautan Atur Ulang
        </button>
    </form>

    <div class="mt-6 text-center text-sm text-muted short:mt-4">
        Ingat kata sandimu?
        <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Kembali masuk</a>
    </div>
@endsection
