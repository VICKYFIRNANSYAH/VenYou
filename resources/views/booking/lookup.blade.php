@extends('layouts.app')

@section('title', 'Cek Pesanan - '.config('app.name', 'VenYou'))

@section('content')
    <div class="mx-auto max-w-md space-y-6 py-6">
        <div class="text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-soft text-brand"><x-icon name="receipt" class="h-7 w-7" /></span>
            <h1 class="mt-4 font-display text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Cek pesanan</h1>
            <p class="mt-1 text-sm text-muted">Masukkan kode booking dan nomor WhatsApp yang kamu pakai saat memesan.</p>
        </div>

        <form method="POST" action="{{ route('booking.find') }}" class="card space-y-5 p-6" novalidate>
            @csrf
            <div>
                <label for="code" class="label">Kode booking</label>
                <input id="code" name="code" type="text" required maxlength="20" autocomplete="off" value="{{ old('code') }}"
                       placeholder="VY-261119-ABCDE" class="input uppercase tabular @error('code') !border-danger @enderror">
                @error('code') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="label">Nomor WhatsApp</label>
                <input id="phone" name="phone" type="tel" inputmode="tel" required maxlength="20" placeholder="081234567890" class="input @error('phone') !border-danger @enderror">
                @error('phone') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="btn btn-primary w-full">Cari Pesanan</button>
        </form>

        <p class="text-center text-xs text-muted">Belum punya pesanan? <a href="{{ route('venues.index') }}" class="font-semibold text-brand hover:underline">Cari lapangan</a></p>
    </div>
@endsection
