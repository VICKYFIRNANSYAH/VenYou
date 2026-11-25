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
    </x-admin.page-header>

    @if ($demo)
        <div class="mb-6 flex items-start gap-3 rounded-card border border-brand/25 bg-brand-soft px-4 py-3 text-sm animate-fade-in" role="status">
            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-brand" />
            <p class="text-ink">
                <span class="font-semibold">Pratinjau data contoh.</span>
                <span class="text-muted">Angka di bawah merupakan data peraga pratinjau. Data riil muncul otomatis saat transaksi reservasi dibuat di sistem.</span>
            </p>
        </div>
    @endif

    {{-- KPI --}}
    <section class="stagger grid grid-cols-2 gap-3 md:grid-cols-4" aria-label="Ringkasan utama">
        @foreach ($kpis as $kpi)
            @php $kpiUrl = !empty($kpi['route']) && Route::has($kpi['route']) ? route($kpi['route']) : '#'; @endphp
            <a href="{{ $kpiUrl }}" class="card card-hover p-3.5 sm:p-4 block group transition-all duration-fast hover:border-brand/40" title="Buka menu {{ $kpi['label'] }}">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-muted group-hover:text-brand transition-colors truncate">{{ $kpi['label'] }}</p>
                        <p class="tabular mt-1 text-lg sm:text-xl font-bold tracking-tight text-ink truncate">{{ $fmt($kpi) }}</p>
                    </div>
                    <span class="flex h-8 w-8 sm:h-9 sm:w-9 shrink-0 items-center justify-center rounded-xl transition-transform group-hover:scale-105" style="background: rgb(var(--c-{{ $kpi['color'] }}) / 0.12); color: rgb(var(--c-{{ $kpi['color'] }}))">
                        <x-icon :name="$kpi['icon']" class="h-4 w-4" />
                    </span>
                </div>

                @if ($kpi['delta'] !== null || count($kpi['spark']) > 1)
                    <div class="mt-2 flex items-center justify-between gap-1.5">
                        @if ($kpi['delta'] !== null)
                            <span class="badge {{ $kpi['delta'] >= 0 ? 'badge-success' : 'badge-danger' }} !px-1.5 !text-[10px]">
                                <x-icon :name="$kpi['delta'] >= 0 ? 'trending-up' : 'trending-down'" class="h-2.5 w-2.5" />
                                {{ $kpi['delta'] >= 0 ? '+' : '' }}{{ number_format($kpi['delta'], 1, ',', '.') }}%
                            </span>
                        @endif
                        @if (count($kpi['spark']) > 1)
                            <x-chart.spark :values="$kpi['spark']" :color="$kpi['color']" />
                        @endif
                    </div>
                @endif

                <div class="mt-2 flex items-center justify-between text-[11px] text-muted">
                    <span class="truncate">{{ $kpi['hint'] }}</span>
                    <span class="text-brand font-medium opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-0.5 shrink-0 ml-1">Buka &rarr;</span>
                </div>
            </a>
        @endforeach
    </section>

    {{-- Tren Pendapatan --}}
    <section class="mt-6">
        <article class="card animate-fade-up flex flex-col" style="animation-delay: 120ms">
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
    </section>

    {{-- Distribusi Reservasi & Jam Sibuk --}}
    <section class="mt-6 grid gap-6 lg:grid-cols-12">
        <article class="card animate-fade-up flex flex-col lg:col-span-6" style="animation-delay: 180ms">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Status Reservasi</h3>
                    <p class="card-subtitle">Komposisi seluruh reservasi</p>
                </div>
            </div>
            <div class="flex flex-1 items-center p-5">
                @if (count($statusBreakdown))
                    @php $totalBooking = array_sum(array_column($statusBreakdown, 'value')); @endphp
                    <div class="flex w-full flex-col items-center gap-5 sm:flex-row">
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

        <article class="card animate-fade-up flex flex-col lg:col-span-6" style="animation-delay: 240ms">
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
@endsection
