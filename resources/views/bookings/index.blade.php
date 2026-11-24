@extends('layouts.app')

@section('title', 'Riwayat Booking - VenYou')

@section('content')
<div class="mx-auto max-w-6xl py-12 px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-ink">Riwayat Booking</h1>
            <p class="mt-1 text-muted">Kelola dan lacak semua pesanan Anda.</p>
        </div>
        <a href="{{ route('venues.index') }}" class="btn btn-primary w-full sm:w-auto">
            <x-icon name="plus" class="h-4 w-4" /> Booking Baru
        </a>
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

    {{-- Filter & Search --}}
    <div class="card p-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <label for="search" class="sr-only">Cari booking</label>
                <div class="relative">
                    <x-icon name="search" class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-subtle" />
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                           placeholder="Cari kode, venue, lapangan..."
                           class="input pl-10 w-full">
                </div>
            </div>

            <div class="min-w-[150px]">
                <select name="status" class="input w-full">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="checked" {{ request('status') === 'checked' ? 'selected' : '' }}>Sedang Main</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    <option value="noshow" {{ request('status') === 'noshow' ? 'selected' : '' }}>No Show</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary whitespace-nowrap">
                <x-icon name="filter" class="h-4 w-4" /> Filter
            </button>

            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary whitespace-nowrap">
                    <x-icon name="x" class="h-4 w-4" /> Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Daftar booking --}}
    @if ($bookings->isEmpty())
        <div class="card p-12 text-center">
            <x-icon name="calendar-x" class="mx-auto h-16 w-16 text-subtle" />
            <h3 class="mt-4 text-lg font-semibold text-ink">Belum ada riwayat booking</h3>
            <p class="mt-1 text-muted">Mulai booking lapangan favorit Anda sekarang.</p>
            <a href="{{ route('venues.index') }}" class="mt-4 inline-block btn btn-primary">
                <x-icon name="plus" class="h-4 w-4" /> Booking Sekarang
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full" role="table">
                <thead>
                    <tr class="border-b border-line text-left text-sm font-medium text-muted">
                        <th class="pb-3 pr-4">Booking</th>
                        <th class="pb-3 pr-4 hidden md:table-cell">Venue / Lapangan</th>
                        <th class="pb-3 pr-4 hidden lg:table-cell">Tanggal & Waktu</th>
                        <th class="pb-3 pr-4">Status</th>
                        <th class="pb-3 pr-4 text-right">Total</th>
                        <th class="pb-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/50">
                    @foreach ($bookings as $booking)
                        <tr class="hover:bg-ink/5 dark:hover:bg-white/5 transition-colors">
                            <td class="py-4 pr-4">
                                <div>
                                    <p class="font-mono text-sm font-semibold text-ink">{{ $booking->code }}</p>
                                    <p class="text-xs text-muted">{{ $booking->created_at->format('d M Y H:i') }}</p>
                                </div>
                            </td>
                            <td class="py-4 pr-4 hidden md:table-cell">
                                <p class="font-medium text-ink">{{ $booking->court->venue->name }}</p>
                                <p class="text-sm text-muted">{{ $booking->court->name }}</p>
                            </td>
                            <td class="py-4 pr-4 hidden lg:table-cell text-sm text-muted">
                                {{ $booking->booking_date->format('d M Y') }}<br>
                                {{ $booking->start_time }} - {{ $booking->end_time }}
                            </td>
                            <td class="py-4 pr-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @match($booking->status)
                                        @case('pending') bg-yellow-500/10 text-yellow-400 border border-yellow-500/30 @break
                                        @case('confirmed') bg-blue-500/10 text-blue-400 border border-blue-500/30 @break
                                        @case('checked') bg-green-500/10 text-green-400 border border-green-500/30 @break
                                        @case('completed') bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 @break
                                        @case('cancelled') bg-neutral-500/10 text-neutral-400 border border-neutral-500/30 @break
                                        @case('noshow') bg-red-500/10 text-red-400 border border-red-500/30 @break
                                        @default bg-neutral-500/10 text-neutral-400 border border-neutral-500/30
                                    @endmatch">
                                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-right font-mono text-sm font-semibold text-ink">
                                Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($booking->status === 'pending')
                                        <a href="{{ route('booking.show', $booking->code) }}"
                                           class="btn btn-primary btn-sm">
                                            <x-icon name="credit-card" class="h-3.5 w-3.5" /> Bayar
                                        </a>
                                    @elseif ($booking->status === 'confirmed')
                                        <a href="{{ route('booking.show', $booking->code) }}"
                                           class="btn btn-secondary btn-sm">
                                            <x-icon name="qrcode" class="h-3.5 w-3.5" /> QR Check-in
                                        </a>
                                    @elseif (in_array($booking->status, ['completed', 'cancelled', 'no_show']))
                                        <a href="{{ route('booking.show', $booking->code) }}"
                                           class="btn btn-ghost btn-sm">
                                            <x-icon name="eye" class="h-3.5 w-3.5" /> Detail
                                        </a>
                                    @else
                                        <a href="{{ route('booking.show', $booking->code) }}"
                                           class="btn btn-ghost btn-sm">
                                            <x-icon name="eye" class="h-3.5 w-3.5" /> Detail
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        {{ $bookings->links() }}
    @endif
</div>
@endsection