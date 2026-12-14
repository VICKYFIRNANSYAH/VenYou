@extends('layouts.app')

@section('title', 'Cari & Booking Lapangan Olahraga - '.config('app.name', 'VenYou'))

@section('content')
    @php
        use App\Support\Format;

        $f = $activeFilters;
        $hours = range(6, 22);
        // Semua kontrol filter (tab cabang, baris pencarian, sidebar) tergabung dalam satu form lewat atribut form="catalog-form".
    @endphp

    <div class="space-y-8">
        <form id="catalog-form" action="{{ route('venues.index') }}" method="GET" data-auto-submit></form>

        {{-- 1. Judul, cabang olahraga, dan baris pencarian --}}
        <section class="space-y-4">
            <div>
                <h1 class="font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">Cari lapangan</h1>
                <p class="mt-1 text-sm text-muted">Jadwal yang tampil sesuai tanggal dan jam yang kamu pilih.</p>
            </div>

            <fieldset class="flex min-w-0 gap-6 overflow-x-auto overflow-y-hidden border-b border-line">
                <legend class="sr-only">Cabang olahraga</legend>
                @foreach ($categories as $cat)
                    <label class="-mb-px shrink-0 cursor-pointer border-b-2 border-transparent pb-2.5 text-sm font-semibold text-muted transition-colors hover:text-ink has-checked:border-brand has-checked:text-ink has-focus-visible:text-brand">
                        <input type="radio" name="sport" value="{{ $cat['key'] }}" form="catalog-form" @checked($f['sport'] === $cat['key']) class="sr-only">
                        {{ $cat['label'] }}
                    </label>
                @endforeach
            </fieldset>

            <div class="grid grid-cols-2 gap-3 rounded-card border border-line bg-surface p-4 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_minmax(0,0.8fr)_minmax(0,0.8fr)_auto] lg:items-end">
                <div class="col-span-2 lg:col-span-1">
                    <label for="f-q" class="label">Kota atau nama venue</label>
                    <div class="flex gap-2">
                        <input type="search" name="q" id="f-q" form="catalog-form" data-no-auto value="{{ $f['q'] }}" maxlength="80"
                               placeholder="mis. Surabaya Barat" class="input min-w-0 flex-1">
                        <button type="button" data-locate form="catalog-form" title="Urutkan dari lokasi saya" class="btn btn-secondary shrink-0">
                            <x-icon name="pin" class="h-4 w-4" />
                            <span class="sr-only sm:not-sr-only">Terdekat</span>
                        </button>
                    </div>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <label for="f-date" class="label">Tanggal</label>
                    <input type="date" name="date" id="f-date" form="catalog-form" value="{{ $f['date'] }}"
                           min="{{ now()->toDateString() }}" max="{{ now()->addDays(max(1, (int) config('venyou.booking_window_days', 7)) - 1)->toDateString() }}"
                           class="input">
                </div>
                <div>
                    <label for="f-start-hour" class="label">Jam mulai</label>
                    <select name="start_hour" id="f-start-hour" form="catalog-form" class="input">
                        @foreach ($hours as $h)
                            <option value="{{ Format::hour($h) }}" @selected($f['start_hour'] === Format::hour($h))>{{ Format::hour($h) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="f-duration" class="label">Durasi</label>
                    <select name="duration" id="f-duration" form="catalog-form" class="input">
                        @foreach ($durations as $d)
                            <option value="{{ $d }}" @selected($f['duration'] === $d)>{{ $d }} jam</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" form="catalog-form" class="btn btn-primary col-span-2 py-2.5 lg:col-span-1">Cari</button>
                    @if ($f['lat'] !== null)
                        <input type="hidden" name="lat" value="{{ $f['lat'] }}" form="catalog-form">
                        <input type="hidden" name="lng" value="{{ $f['lng'] }}" form="catalog-form">
                        <p class="col-span-full text-xs text-muted">Jarak dihitung dari lokasimu.
                            <button type="button" data-locate-clear form="catalog-form" class="font-semibold text-brand hover:underline">Hapus lokasi</button>
                        </p>
                    @endif
            </div>
        </section>

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-6">
            {{-- 2. Sidebar filter --}}
            <aside class="lg:col-span-3 2xl:col-span-2" aria-label="Filter pencarian">
                <input type="checkbox" id="filter-toggle" class="peer sr-only">
                <label for="filter-toggle" class="btn btn-secondary w-full cursor-pointer peer-focus-visible:ring-2 peer-focus-visible:ring-brand lg:hidden">Filter dan urutan</label>
                <div class="card mt-3 hidden overflow-hidden peer-checked:block lg:sticky lg:top-24 lg:mt-0 lg:block">
                    <div class="h-2.5 bg-[repeating-linear-gradient(-45deg,rgb(var(--c-brand))_0_10px,rgb(28_25_23)_10px_20px)]" aria-hidden="true"></div>
                    <div class="space-y-3 p-4">
                    <div class="flex items-center justify-between border-b border-line pb-2.5">
                        <h2 class="text-sm font-bold text-ink">Filter</h2>
                        <a href="{{ route('venues.index') }}" class="text-xs font-semibold text-brand hover:underline">Reset</a>
                    </div>

                    <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-line bg-canvas px-3 py-2">
                        <span class="text-xs font-semibold text-ink">Hanya yang masih kosong</span>
                        <input type="checkbox" name="available" value="1" form="catalog-form" @checked($f['available']) class="h-4 w-4 accent-brand">
                    </label>

                    <div>
                        <label for="f-sort" class="label">Urutkan</label>
                        <select name="sort" id="f-sort" form="catalog-form" class="input py-2 text-xs">
                            <option value="recommended" @selected($f['sort'] === 'recommended')>Rekomendasi</option>
                            @if ($f['lat'] !== null)
                                <option value="nearest" @selected($f['sort'] === 'nearest')>Terdekat</option>
                            @endif
                            <option value="rating" @selected($f['sort'] === 'rating')>Rating tertinggi</option>
                            <option value="price_asc" @selected($f['sort'] === 'price_asc')>Harga termurah</option>
                            <option value="price_desc" @selected($f['sort'] === 'price_desc')>Harga termahal</option>
                        </select>
                    </div>

                    <div>
                        <label for="f-city" class="label">Kota</label>
                        <select name="city" id="f-city" form="catalog-form" class="input py-2 text-xs">
                            <option value="all">Semua kota</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city }}" @selected(strtolower($f['city']) === strtolower($city))>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>

                    <details open class="group border-t border-line pt-3">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-xs font-semibold text-muted hover:text-ink [&::-webkit-details-marker]:hidden">
                            Sesi waktu main
                            <svg class="h-4 w-4 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" /></svg>
                        </summary>
                        <div class="mt-2 space-y-1 text-xs">
                            @foreach ($timeSessions as $session)
                                <label class="flex cursor-pointer items-center justify-between text-muted hover:text-ink">
                                    <span class="flex items-center gap-2.5">
                                        <input type="radio" name="time_session" value="{{ $session['key'] }}" form="catalog-form" @checked($f['time_session'] === $session['key']) class="accent-brand">
                                        {{ $session['label'] }}
                                    </span>
                                    <span class="text-[10px] text-subtle">{{ $session['time'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </details>

                    <div>
                        <label for="f-max_price" class="label">Harga maksimal / jam</label>
                        <select name="max_price" id="f-max_price" form="catalog-form" class="input py-2 text-xs">
                            @foreach ([['', 'Semua harga'], ['80000', 'Di bawah Rp 80.000'], ['150000', 'Hingga Rp 150.000'], ['300000', 'Hingga Rp 300.000']] as [$value, $label])
                                <option value="{{ $value }}" @selected((string) $f['max_price'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="f-facility" class="label">Fasilitas</label>
                        <select name="facility" id="f-facility" form="catalog-form" class="input py-2 text-xs">
                            @foreach (['' => 'Semua fasilitas', 'Parkir' => 'Parkir', 'WiFi' => 'WiFi', 'Loker' => 'Loker', 'Kantin' => 'Kantin', 'Toilet' => 'Toilet', 'Musholla' => 'Musholla'] as $value => $label)
                                <option value="{{ $value }}" @selected(strtolower((string) $f['facility']) === strtolower($value))>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <noscript>
                        <button type="submit" form="catalog-form" class="btn btn-primary w-full">Terapkan Filter</button>
                    </noscript>
                    </div>
                </div>
            </aside>

            {{-- 3. Hasil --}}
            <section class="space-y-4 lg:col-span-9 2xl:col-span-10" aria-live="polite">
                @if ($venues->isNotEmpty())
                    <div class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,13.5rem),1fr))] gap-4">
                        @foreach ($venues as $venue)
                            @include('venues._card', ['venue' => $venue, 'activeFilters' => $f])
                        @endforeach
                    </div>
                @else
                    <div class="card">
                        <x-admin.empty-state icon="search" title="Tidak ada venue yang sesuai"
                                             text="Coba ubah kata kunci, longgarkan filter harga, atau pilih cabang olahraga lain.">
                            <a href="{{ route('venues.index') }}" class="btn btn-secondary">Reset semua filter</a>
                        </x-admin.empty-state>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
