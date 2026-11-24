@extends('layouts.admin')

@section('title', 'Overview')

@php
    use App\Support\Format;

    $fmt = fn ($kpi) => match ($kpi['format']) {
        'rupiahCompact' => Format::rupiahCompact($kpi['value']),
        'percent' => $kpi['value'].'%',
        default => Format::number($kpi['value']),
    };
    $hasRevenue = array_sum($revenue['values']) > 0;
@endphp

@section('content')
    <x-admin.page-header title="Overview" subtitle="Pantau performa reservasi, pendapatan, dan aktivitas venue dalam satu tampilan.">
        {{-- Pilih rentang waktu --}}
        <div class="inline-flex rounded-lg border border-line bg-surface p-0.5 text-xs font-semibold" role="group" aria-label="Rentang waktu">
            @foreach ([7 => '7 Hari', 30 => '30 Hari', 90 => '90 Hari'] as $days => $text)
                <a href="{{ route('admin.dashboard', ['range' => $days]) }}"
                   @if ($range === $days) aria-current="true" @endif
                   class="rounded-md px-3 py-1.5 transition-colors duration-fast {{ $range === $days ? 'bg-brand text-brand-ink shadow-soft' : 'text-muted hover:text-ink' }}">
                    {{ $text }}
                </a>
            @endforeach
        </div>
        <button type="button" class="btn btn-secondary" disabled title="Segera hadir"><x-icon name="download" class="h-4 w-4" />Ekspor</button>
        <a href="{{ Route::has('admin.bookings.index') ? route('admin.bookings.index') : '#' }}" class="btn btn-primary"><x-icon name="plus" class="h-4 w-4" />Reservasi</a>
    </x-admin.page-header>

    @if ($demo)
        <div class="mb-6 flex items-start gap-3 rounded-card border border-brand/25 bg-brand-soft px-4 py-3 text-sm animate-fade-in" role="status">
            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-brand" />
            <p class="text-ink">
                <span class="font-semibold">Pratinjau data contoh.</span>
                <span class="text-muted">Angka di bawah fiktif dan hanya tampil di lingkungan lokal (<code class="text-xs">VENYOU_DEMO_DATA=true</code>). Data asli muncul otomatis setelah tabel booking tersedia.</span>
            </p>
        </div>
    @endif

    {{-- KPI --}}
    <section class="stagger grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan utama">
        @foreach ($kpis as $kpi)
            <article class="card card-hover p-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-muted">{{ $kpi['label'] }}</p>
                        <p class="tabular mt-2 text-[1.7rem] font-bold leading-none tracking-tight text-ink">{{ $fmt($kpi) }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl" style="background: rgb(var(--c-{{ $kpi['color'] }}) / 0.12); color: rgb(var(--c-{{ $kpi['color'] }}))">
                        <x-icon :name="$kpi['icon']" class="h-5 w-5" />
                    </span>
                </div>

                <div class="mt-4 flex items-center justify-between gap-3">
                    @if ($kpi['delta'] !== null)
                        <span class="badge {{ $kpi['delta'] >= 0 ? 'badge-success' : 'badge-danger' }} !px-2">
                            <x-icon :name="$kpi['delta'] >= 0 ? 'trending-up' : 'trending-down'" class="h-3 w-3" />
                            {{ $kpi['delta'] >= 0 ? '+' : '' }}{{ number_format($kpi['delta'], 1, ',', '.') }}%
                        </span>
                    @else
                        <span></span>
                    @endif
                    @if (count($kpi['spark']) > 1)
                        <x-chart.spark :values="$kpi['spark']" :color="$kpi['color']" />
                    @endif
                </div>
                <p class="mt-3 truncate text-xs text-muted">{{ $kpi['hint'] }}</p>
            </article>
        @endforeach
    </section>

    {{-- Pendapatan + Perlu tindakan --}}
    <section class="mt-6 grid gap-6 lg:grid-cols-12">
        <article class="card animate-fade-up flex flex-col lg:col-span-8" style="animation-delay: 120ms">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Tren Pendapatan</h3>
                    <p class="card-subtitle">Pemasukan harian dari reservasi, {{ $range }} hari terakhir</p>
                </div>
                @if ($hasRevenue)
                    <div class="shrink-0 whitespace-nowrap text-right">
                        <p class="tabular text-lg font-bold text-ink">{{ Format::rupiahCompact(array_sum($revenue['values'])) }}</p>
                        <p class="text-[11px] text-muted">Total periode</p>
                    </div>
                @endif
            </div>
            <div class="flex-1 p-5">
                @if ($hasRevenue)
                    <x-chart.area :values="$revenue['values']" :labels="$revenue['labels']" :formatter="fn ($v) => Format::rupiah($v)" color="chart-1" />
                @else
                    <x-admin.empty-state icon="trending-up" title="Belum ada data pendapatan" text="Grafik akan terisi setelah ada reservasi yang tercatat pada periode ini." />
                @endif
            </div>
        </article>

        <article class="card animate-fade-up flex flex-col lg:col-span-4" style="animation-delay: 180ms">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Perlu Tindakan</h3>
                    <p class="card-subtitle">Pembayaran menunggu verifikasi</p>
                </div>
                @if (count($pendingPayments))
                    <span class="badge badge-warning">{{ count($pendingPayments) }} menunggu</span>
                @endif
            </div>

            @forelse ($pendingPayments as $payment)
                <a href="{{ Route::has('admin.payments.index') ? route('admin.payments.index') : '#' }}"
                   class="flex items-center gap-3 border-b border-line px-5 py-3.5 transition-colors duration-fast last:border-0 hover:bg-canvas/70">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-warning/10 text-warning"><x-icon name="credit-card" class="h-4 w-4" /></span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold text-ink">{{ $payment['customer'] }}</span>
                        <span class="block truncate text-xs text-muted">{{ $payment['code'] }} &middot; {{ $payment['method'] }}</span>
                    </span>
                    <span class="text-right">
                        <span class="tabular block text-sm font-semibold text-ink">{{ Format::rupiahCompact($payment['amount']) }}</span>
                        <span class="block text-[11px] text-subtle">{{ $payment['ago'] }}</span>
                    </span>
                </a>
            @empty
                <x-admin.empty-state icon="check-circle" title="Semua sudah beres" text="Tidak ada pembayaran yang menunggu verifikasi saat ini." />
            @endforelse

            @if (count($pendingPayments))
                <div class="mt-auto border-t border-line p-3">
                    <a href="{{ Route::has('admin.payments.index') ? route('admin.payments.index') : '#' }}" class="btn btn-secondary w-full">Buka daftar verifikasi <x-icon name="arrow-up-right" class="h-4 w-4" /></a>
                </div>
            @endif
        </article>
    </section>

    {{-- Distribusi --}}
    <section class="mt-6 grid gap-6 lg:grid-cols-12">
        <article class="card animate-fade-up flex flex-col lg:col-span-4" style="animation-delay: 220ms">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Status Reservasi</h3>
                    <p class="card-subtitle">Komposisi seluruh reservasi</p>
                </div>
            </div>
            <div class="flex flex-1 items-center p-5">
                @if (count($statusBreakdown))
                    @php $totalBooking = array_sum(array_column($statusBreakdown, 'value')); @endphp
                    <div class="flex w-full flex-col items-center gap-5 sm:flex-row lg:flex-col xl:flex-row">
                        <x-chart.donut :segments="$statusBreakdown" :center="Format::number($totalBooking)" caption="Reservasi" />
                        <ul class="w-full space-y-2.5 text-sm">
                            @foreach ($statusBreakdown as $s)
                                <li class="flex items-center justify-between gap-3">
                                    <span class="inline-flex items-center gap-2 text-muted"><span class="status-dot" style="background: rgb(var(--c-{{ $s['color'] }}))"></span>{{ $s['label'] }}</span>
                                    <span class="tabular font-semibold text-ink">{{ Format::number($s['value']) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <x-admin.empty-state icon="layers" title="Belum ada reservasi" text="Distribusi status muncul setelah reservasi pertama dibuat." class="!py-8" />
                @endif
            </div>
        </article>

        <article class="card animate-fade-up flex flex-col lg:col-span-4" style="animation-delay: 260ms">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Okupansi per Venue</h3>
                    <p class="card-subtitle">Persentase jam terpakai</p>
                </div>
            </div>
            <div class="flex flex-1 flex-col justify-center space-y-4 p-5">
                @forelse ($occupancy as $row)
                    <div>
                        <div class="mb-1.5 flex items-center justify-between text-sm">
                            <span class="min-w-0 truncate font-medium text-ink">{{ $row['name'] }}</span>
                            <span class="tabular ml-3 font-semibold text-ink">{{ $row['value'] }}%</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-line/70">
                            <div class="chart-bar-x h-full rounded-full" style="width: {{ $row['value'] }}%; background: rgb(var(--c-chart-{{ ($loop->index % 6) + 1 }}))"></div>
                        </div>
                        <p class="mt-1 text-[11px] text-muted">{{ $row['sport'] }}</p>
                    </div>
                @empty
                    <x-admin.empty-state icon="building" title="Belum ada venue" text="Tambahkan venue untuk melihat tingkat okupansinya." class="!py-8" />
                @endforelse
            </div>
        </article>

        <article class="card animate-fade-up flex flex-col lg:col-span-4" style="animation-delay: 300ms">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Jam Terpadat</h3>
                    <p class="card-subtitle">Intensitas reservasi per jam mulai</p>
                </div>
            </div>
            <div class="flex flex-1 items-center p-5">
                @if (count($peakHours))
                    <div class="flex h-52 w-full items-end justify-between gap-2">
                        @foreach ($peakHours as $slot)
                            <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2" title="{{ $slot['hour'] }}:00 — {{ $slot['value'] }}%">
                                <div class="chart-bar-y w-full rounded-t-md bg-brand/20 transition-colors duration-fast group-hover:bg-brand"
                                     style="height: {{ max($slot['value'], 4) }}%; animation-delay: {{ $loop->index * 50 }}ms; {{ $slot['value'] >= 90 ? 'background: rgb(var(--c-brand))' : '' }}"></div>
                                <span class="text-[11px] text-muted">{{ $slot['hour'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-admin.empty-state icon="clock" title="Belum ada pola jam" text="Pola jam sibuk terbentuk dari data reservasi." class="!py-8" />
                @endif
            </div>
        </article>
    </section>

    {{-- Reservasi terbaru + aktivitas --}}
    <section class="mt-6 grid gap-6 lg:grid-cols-12">
        <article class="card animate-fade-up flex flex-col overflow-hidden lg:col-span-8" style="animation-delay: 340ms">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Reservasi Terbaru</h3>
                    <p class="card-subtitle">Reservasi terakhir yang masuk ke sistem</p>
                </div>
                <a href="{{ Route::has('admin.bookings.index') ? route('admin.bookings.index') : '#' }}" class="btn btn-ghost btn-sm text-brand">Lihat semua <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
            </div>

            @if (count($recentBookings))
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Venue</th>
                                <th>Jadwal</th>
                                <th class="text-right">Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentBookings as $b)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand/10 text-[10px] font-bold text-brand">{{ collect(explode(' ', $b['customer']))->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') }}</span>
                                            <div class="whitespace-nowrap">
                                                <p class="font-semibold text-ink">{{ $b['customer'] }}</p>
                                                <p class="tabular text-[11px] text-subtle">{{ $b['code'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap text-ink">{{ $b['venue'] }}<span class="block text-[11px] text-subtle">{{ $b['court'] }}</span></td>
                                    <td class="whitespace-nowrap text-ink">{{ $b['date'] }}<span class="block text-[11px] text-subtle">{{ $b['time'] }}</span></td>
                                    <td class="tabular whitespace-nowrap text-right font-semibold text-ink">{{ Format::rupiah($b['total']) }}</td>
                                    <td><x-admin.status :value="$b['status']" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-admin.empty-state icon="calendar" title="Belum ada data booking" text="Reservasi terbaru akan muncul di sini setelah modul reservasi tersedia dan digunakan." />
            @endif
        </article>

        <article class="card animate-fade-up flex flex-col lg:col-span-4" style="animation-delay: 380ms">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Aktivitas Terbaru</h3>
                    <p class="card-subtitle">Jejak tindakan admin &amp; customer</p>
                </div>
                <a href="{{ Route::has('admin.activity-logs.index') ? route('admin.activity-logs.index') : '#' }}" class="btn btn-ghost btn-sm text-brand">Semua</a>
            </div>

            @if (count($activities))
                <ol class="relative space-y-5 p-5">
                    <span class="absolute bottom-7 left-[2.1rem] top-7 w-px bg-line" aria-hidden="true"></span>
                    @foreach ($activities as $a)
                        @php
                            $tone = ['success' => 'bg-success/10 text-success', 'danger' => 'bg-danger/10 text-danger', 'warning' => 'bg-warning/10 text-warning', 'brand' => 'bg-brand/10 text-brand', 'neutral' => 'bg-muted/10 text-muted'][$a['tone']] ?? 'bg-muted/10 text-muted';
                        @endphp
                        <li class="relative flex gap-3">
                            <span class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full ring-4 ring-surface {{ $tone }}"><x-icon :name="$a['icon']" class="h-3.5 w-3.5" /></span>
                            <div class="min-w-0 text-sm">
                                <p class="text-ink"><span class="font-semibold">{{ $a['actor'] }}</span> <span class="text-muted">{{ $a['action'] }}</span></p>
                                <p class="truncate text-xs text-muted">{{ $a['target'] }}</p>
                                <p class="mt-0.5 text-[11px] text-subtle">{{ $a['time'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @else
                <x-admin.empty-state icon="history" title="Belum ada aktivitas" text="Jejak aktivitas akan tercatat otomatis setelah Activity Log aktif." />
            @endif
        </article>
    </section>
@endsection
