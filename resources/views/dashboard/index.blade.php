@extends('layouts.app')

@section('title', 'Dashboard Saya - '.config('app.name', 'VenYou'))

@section('content')
    @php
        $displayName = $user?->name ?? 'Sobat VenYou';
        $displayEmail = $user?->email ?? 'Belum masuk ke akun';
    @endphp

    {{-- Header Sambutan --}}
    <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Portal Customer</p>
            <h1 class="mt-1 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                Halo, {{ $displayName }}
            </h1>
            <p class="mt-1 text-sm text-muted">
                Pantau jadwal main terdekat, status pembayaran, dan riwayat reservasi lapanganmu.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if (Route::has('bookings.index'))
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                    <x-icon name="calendar" class="h-4 w-4" />
                    <span>Riwayat Booking</span>
                </a>
            @endif
            <a href="{{ Route::has('venues.index') ? route('venues.index') : url('/#katalog') }}" class="btn btn-primary">
                <x-icon name="building" class="h-4 w-4" />
                <span>Booking Lapangan</span>
            </a>
        </div>
    </section>

    {{-- 4 Kartu Statistik --}}
    <section class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-muted">Total Booking</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand">
                    <x-icon name="calendar" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-ink">{{ \App\Support\Format::number($stats['totalBookings']) }}</p>
            <p class="mt-1 text-xs text-muted">Seluruh reservasi yang pernah dibuat</p>
        </div>

        <div class="card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-muted">Jadwal Mendatang</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-soft text-brand">
                    <x-icon name="clock" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-ink">{{ \App\Support\Format::number($stats['upcomingBookings']) }}</p>
            <p class="mt-1 text-xs text-muted">Sesi main aktif yang belum selesai</p>
        </div>

        <div class="card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-muted">Menunggu Pembayaran</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-warning/10 text-warning">
                    <x-icon name="credit-card" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-ink">{{ \App\Support\Format::number($stats['pendingPayments']) }}</p>
            <p class="mt-1 text-xs text-muted">Perlu upload bukti atau verifikasi</p>
        </div>

        <div class="card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-muted">Selesai Main</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-success/10 text-success">
                    <x-icon name="check" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-bold text-ink">{{ \App\Support\Format::number($stats['completedBookings']) }}</p>
            <p class="mt-1 text-xs text-muted">Sesi reservasi yang telah tuntas</p>
        </div>
    </section>

    {{-- Konten Utama --}}
    <section class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Kiri: Jadwal Terdekat & Riwayat Booking --}}
        <div class="space-y-6 lg:col-span-8">
            {{-- Jadwal Main Terdekat --}}
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-line px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-ink">Jadwal Main Terdekat</h2>
                        <p class="text-xs text-muted">Maksimal 3 jadwal aktif yang akan datang</p>
                    </div>
                    <a href="{{ Route::has('venues.index') ? route('venues.index') : url('/#katalog') }}"
                       class="text-xs font-semibold text-brand hover:text-brand-hover">
                        + Pesan Lagi
                    </a>
                </div>

                @if ($upcomingSchedules->isEmpty())
                    <x-admin.empty-state
                        icon="calendar"
                        title="Belum ada jadwal main mendatang"
                        text="Cari venue terdekat dan pilih jam main yang masih tersedia untuk mulai reservasi."
                    >
                        <a href="{{ Route::has('venues.index') ? route('venues.index') : url('/#katalog') }}" class="btn btn-primary btn-sm">
                            Cari Lapangan
                        </a>
                    </x-admin.empty-state>
                @else
                    <div class="divide-y divide-line">
                        @foreach ($upcomingSchedules as $schedule)
                            <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-ink">
                                        {{ $schedule->code ?? 'Booking #'.$schedule->id }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-muted">
                                        {{ $schedule->booking_date ?? '-' }}
                                        @if (! empty($schedule->start_time))
                                            &bull; {{ $schedule->start_time }} - {{ $schedule->end_time ?? '' }}
                                        @endif
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-semibold text-ink">
                                        {{ \App\Support\Format::rupiah($schedule->total_amount ?? 0) }}
                                    </span>
                                    <x-admin.status :value="$schedule->status ?? 'pending'" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Riwayat Booking Terbaru --}}
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-line px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold text-ink">Riwayat Booking Terbaru</h2>
                        <p class="text-xs text-muted">5 transaksi reservasi terakhir milikmu</p>
                    </div>
                    @if (Route::has('bookings.index'))
                        <a href="{{ route('bookings.index') }}" class="text-xs font-semibold text-brand hover:text-brand-hover">
                            Lihat semua &rarr;
                        </a>
                    @endif
                </div>

                @if ($recentBookings->isEmpty())
                    <x-admin.empty-state
                        icon="inbox"
                        title="Belum ada riwayat booking"
                        text="Semua riwayat pemesanan lapangan dan status pembayarannya akan tercatat di sini."
                    />
                @else
                    <div class="overflow-x-auto">
                        <table class="table-clean w-full text-left text-sm">
                            <thead>
                                <tr>
                                    <th class="px-5 py-3">Kode</th>
                                    <th class="px-5 py-3">Tanggal</th>
                                    <th class="px-5 py-3">Total</th>
                                    <th class="px-5 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentBookings as $booking)
                                    <tr>
                                        <td class="px-5 py-3 font-medium text-ink">{{ $booking->code ?? '#'.$booking->id }}</td>
                                        <td class="px-5 py-3 text-muted">{{ $booking->booking_date ?? '-' }}</td>
                                        <td class="px-5 py-3 font-medium text-ink">{{ \App\Support\Format::rupiah($booking->total_amount ?? 0) }}</td>
                                        <td class="px-5 py-3">
                                            <x-admin.status :value="$booking->status ?? 'pending'" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kanan: Akses Cepat & Info Akun --}}
        <div class="space-y-6 lg:col-span-4">
            <div class="card p-5">
                <h2 class="text-sm font-semibold text-ink">Akses Cepat</h2>
                <p class="mt-0.5 text-xs text-muted">Pintasan fitur utama untuk customer</p>

                <div class="mt-4 space-y-2.5 text-sm">
                    @php
                        $quickActions = [
                            ['label' => 'Katalog Venue', 'desc' => 'Cari lapangan & cek harga', 'route' => 'venues.index', 'fallback' => url('/#katalog')],
                            ['label' => 'Riwayat Booking', 'desc' => 'Cek tiket & status bayar', 'route' => 'bookings.index', 'fallback' => '#'],
                            ['label' => 'Profil Saya', 'desc' => 'Ubah nama, HP, & password', 'route' => 'profile.edit', 'fallback' => '#'],
                        ];
                    @endphp

                    @foreach ($quickActions as $action)
                        @php($ready = Route::has($action['route']))
                        <a href="{{ $ready ? route($action['route']) : $action['fallback'] }}"
                           class="flex items-center justify-between rounded-xl border border-line bg-canvas px-4 py-3 transition-colors hover:border-brand/50 hover:bg-brand-soft/40">
                            <div>
                                <p class="font-medium text-ink">{{ $action['label'] }}</p>
                                <p class="text-[11px] text-muted">{{ $action['desc'] }}</p>
                            </div>
                            <span class="text-xs font-semibold {{ $ready ? 'text-brand' : 'text-muted' }}">
                                {{ $ready ? 'Buka' : 'Soon' }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="card p-5">
                <h2 class="text-sm font-semibold text-ink">Informasi Akun</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between border-b border-line pb-2.5">
                        <dt class="text-muted">Nama</dt>
                        <dd class="font-medium text-ink">{{ $displayName }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-b border-line pb-2.5">
                        <dt class="text-muted">Email</dt>
                        <dd class="font-medium text-ink">{{ $displayEmail }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-muted">Peran</dt>
                        <dd>
                            <x-admin.status :value="$user ? 'active' : 'inactive'" />
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>
@endsection
