@extends('layouts.app')

@section('title', 'Cari & Booking Lapangan Olahraga - '.config('app.name', 'VenYou'))

@section('content')
    @php
        use App\Support\Format;

        $f = $activeFilters;
        $hours = range(6, 22);
        // Tautan chip memakai filter yang sudah divalidasi, bukan query mentah dari URL.
        $chipQuery = collect($f)->except('sport')->filter(fn ($v) => $v !== null && $v !== '' && $v !== false && $v !== 'all')->all();
        // Semua kontrol filter (kapsul pencarian + sidebar) tergabung dalam satu form lewat atribut form="catalog-form".
    @endphp

    <div class="space-y-8">
        <form id="catalog-form" action="{{ route('venues.index') }}" method="GET" data-auto-submit></form>

        @auth
            @if (auth()->user()->role === 'admin')
                <div class="flex items-center justify-between rounded-xl border border-brand/30 bg-brand/5 px-4 py-2.5 text-xs shadow-xs">
                    <div class="flex items-center gap-2 text-ink">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand text-brand-ink text-[10px] font-bold">A</span>
                        <span>Mode Admin: Masuk sebagai Administrator. Ingin menambah atau mengelola venue?</span>
                    </div>
                    <a href="{{ route('admin.venues.index') }}" class="btn btn-primary btn-sm !py-1 text-xs">
                        Buka Kelola Venue Admin &rarr;
                    </a>
                </div>
            @endif
        @endauth

        {{-- 1. Judul + kapsul pencarian --}}
        <section class="space-y-4">
            <div>
                <h1 class="font-display text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Cari &amp; Booking Lapangan Olahraga</h1>
                <p class="mt-1 text-sm text-muted">Pilih tanggal dan jam main, lihat lapangan yang benar-benar kosong, lalu booking tanpa antre.</p>
            </div>

            <div class="rounded-2xl border border-line bg-surface p-2 shadow-soft sm:rounded-full sm:p-2.5">
                <div class="flex flex-col items-stretch divide-y divide-line/70 sm:flex-row sm:items-center sm:divide-x sm:divide-y-0">
                    <div class="flex flex-1 items-center gap-3 px-4 py-2 sm:py-1">
                        <x-icon name="search" class="h-4 w-4 shrink-0 text-brand" />
                        <div class="min-w-0 flex-1">
                            <label for="f-q" class="block text-[10px] font-bold uppercase tracking-wider text-muted">Kota / Venue</label>
                            <input type="search" name="q" id="f-q" form="catalog-form" data-no-auto value="{{ $f['q'] }}" maxlength="80"
                                   placeholder="Cari kota atau nama venue..."
                                   class="w-full border-0 bg-transparent p-0 text-sm font-semibold text-ink placeholder:font-normal placeholder:text-subtle focus:outline-hidden focus:ring-0">
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2.5 px-4 py-2 sm:w-48 sm:py-1">
                        <x-icon name="layers" class="h-4 w-4 shrink-0 text-brand" />
                        <div class="min-w-0 flex-1">
                            <label for="f-sport" class="block text-[10px] font-bold uppercase tracking-wider text-muted">Cabang</label>
                            <select name="sport" id="f-sport" form="catalog-form" class="w-full border-0 bg-transparent p-0 text-sm font-semibold text-ink focus:outline-hidden focus:ring-0">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat['key'] }}" @selected($f['sport'] === $cat['key']) class="bg-surface text-ink">{{ $cat['key'] === 'all' ? 'Semua Olahraga' : $cat['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2.5 px-4 py-2 sm:py-1">
                        <x-icon name="calendar" class="h-4 w-4 shrink-0 text-brand" />
                        <div>
                            <label for="f-date" class="block text-[10px] font-bold uppercase tracking-wider text-muted">Tanggal &amp; jam mulai</label>
                            <div class="flex items-center gap-2 text-sm">
                                <input type="date" name="date" id="f-date" form="catalog-form" value="{{ $f['date'] }}"
                                       min="{{ now()->toDateString() }}" max="{{ now()->addDays(max(1, (int) config('venyou.booking_window_days', 7)) - 1)->toDateString() }}"
                                       class="border-0 bg-transparent p-0 font-semibold text-ink focus:outline-hidden focus:ring-0">
                                <span class="text-subtle" aria-hidden="true">&bull;</span>
                                <select name="start_hour" aria-label="Jam mulai" form="catalog-form" class="border-0 bg-transparent p-0 font-semibold text-brand focus:outline-hidden focus:ring-0">
                                    @foreach ($hours as $h)
                                        <option value="{{ Format::hour($h) }}" @selected($f['start_hour'] === Format::hour($h)) class="bg-surface text-ink">{{ Format::hour($h) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2.5 px-4 py-2 sm:w-32 sm:py-1">
                        <x-icon name="clock" class="h-4 w-4 shrink-0 text-brand" />
                        <div class="min-w-0 flex-1">
                            <label for="f-duration" class="block text-[10px] font-bold uppercase tracking-wider text-muted">Durasi</label>
                            <select name="duration" id="f-duration" form="catalog-form" class="w-full border-0 bg-transparent p-0 text-sm font-semibold text-ink focus:outline-hidden focus:ring-0">
                                @foreach ($durations as $d)
                                    <option value="{{ $d }}" @selected($f['duration'] === $d) class="bg-surface text-ink">{{ $d }} jam</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="shrink-0 p-1.5 sm:py-0 sm:pl-2 sm:pr-1">
                        <button type="submit" form="catalog-form" class="btn btn-primary w-full rounded-xl px-6 sm:w-auto sm:rounded-full">
                            <x-icon name="search" class="h-4 w-4" /> Cari
                        </button>
                    </div>
                </div>
            </div>

            {{-- Chip cabang --}}
            <nav class="flex items-center gap-2 overflow-x-auto pb-1 text-xs" aria-label="Cabang olahraga">
                @foreach ($categories as $cat)
                    @php $on = $f['sport'] === $cat['key']; @endphp
                    <a href="{{ route('venues.index', array_merge($chipQuery, ['sport' => $cat['key']])) }}"
                       @if ($on) aria-current="true" @endif
                       class="shrink-0 rounded-full border px-4 py-1.5 font-semibold transition-colors {{ $on ? 'border-brand bg-brand text-brand-ink shadow-xs' : 'border-line bg-surface text-ink hover:border-brand/50 hover:text-brand' }}">
                        {{ $cat['label'] }}
                    </a>
                @endforeach
            </nav>
        </section>

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            {{-- 2. Sidebar filter --}}
            <aside class="lg:col-span-4 xl:col-span-3" aria-label="Filter pencarian">
                <div class="card space-y-5 p-5 lg:sticky lg:top-24">
                    <div class="flex items-center justify-between border-b border-line pb-3.5">
                        <div class="flex items-center gap-2">
                            <x-icon name="filter" class="h-4 w-4 text-brand" />
                            <h2 class="text-sm font-bold text-ink">Filter Pencarian</h2>
                        </div>
                        <a href="{{ route('venues.index') }}" class="text-xs font-semibold text-brand hover:underline">Reset</a>
                    </div>

                    <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-line bg-canvas px-3.5 py-2.5">
                        <span class="text-xs font-semibold text-ink">Hanya yang masih kosong</span>
                        <input type="checkbox" name="available" value="1" form="catalog-form" @checked($f['available']) class="h-4 w-4 accent-brand">
                    </label>

                    <div>
                        <label for="f-sort" class="label">Urutkan</label>
                        <select name="sort" id="f-sort" form="catalog-form" class="input">
                            <option value="recommended" @selected($f['sort'] === 'recommended')>Rekomendasi</option>
                            <option value="rating" @selected($f['sort'] === 'rating')>Rating tertinggi</option>
                            <option value="price_asc" @selected($f['sort'] === 'price_asc')>Harga termurah</option>
                            <option value="price_desc" @selected($f['sort'] === 'price_desc')>Harga termahal</option>
                        </select>
                    </div>

                    <div>
                        <label for="f-city" class="label">Kota</label>
                        <select name="city" id="f-city" form="catalog-form" class="input">
                            <option value="all">Semua kota</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city }}" @selected(strtolower($f['city']) === strtolower($city))>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>

                    <fieldset class="border-t border-line pt-4">
                        <legend class="label !mb-2.5 uppercase tracking-wider">Sesi waktu main</legend>
                        <div class="space-y-2 text-xs">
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
                    </fieldset>

                    <fieldset class="border-t border-line pt-4">
                        <legend class="label !mb-2.5 uppercase tracking-wider">Harga maksimal / jam</legend>
                        <div class="space-y-2 text-xs">
                            @foreach ([['', 'Semua harga'], ['80000', 'Di bawah Rp 80.000'], ['150000', 'Hingga Rp 150.000'], ['300000', 'Hingga Rp 300.000']] as [$value, $label])
                                <label class="flex cursor-pointer items-center gap-2.5 text-muted hover:text-ink">
                                    <input type="radio" name="max_price" value="{{ $value }}" form="catalog-form" @checked((string) $f['max_price'] === $value) class="accent-brand">
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset class="border-t border-line pt-4">
                        <legend class="label !mb-2.5 uppercase tracking-wider">Fasilitas</legend>
                        <div class="space-y-2 text-xs">
                            @foreach (['' => 'Semua fasilitas', 'Parkir' => 'Parkir', 'WiFi' => 'WiFi', 'Loker' => 'Loker', 'Kantin' => 'Kantin', 'Toilet' => 'Toilet', 'Musholla' => 'Musholla'] as $value => $label)
                                <label class="flex cursor-pointer items-center gap-2.5 text-muted hover:text-ink">
                                    <input type="radio" name="facility" value="{{ $value }}" form="catalog-form" @checked(strtolower((string) $f['facility']) === strtolower($value)) class="accent-brand">
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <noscript>
                        <button type="submit" form="catalog-form" class="btn btn-primary w-full">Terapkan Filter</button>
                    </noscript>
                </div>
            </aside>

            {{-- 3. Hasil --}}
            <section class="space-y-4 lg:col-span-8 xl:col-span-9" aria-live="polite">
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-surface p-4">
                    <p class="text-sm text-muted">
                        Menampilkan <span class="font-bold text-ink">{{ $totalResults }} venue</span>
                        @if ($f['sport'] !== 'all')
                            <span class="badge badge-brand ml-1 uppercase">{{ $f['sport'] }}</span>
                        @endif
                    </p>
                    <p class="text-xs text-muted">
                        Ketersediaan untuk <span class="font-semibold text-ink">{{ Format::dateLong($f['date']) }}</span>,
                        <span class="font-semibold text-ink">{{ $f['start_hour'] }}</span> &middot; {{ $f['duration'] }} jam
                    </p>
                </div>

                @if ($venues->isNotEmpty())
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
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
