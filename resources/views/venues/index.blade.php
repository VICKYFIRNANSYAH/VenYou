@extends('layouts.app')

@section('title', 'Cari & Booking Lapangan Olahraga - '.config('app.name', 'VenYou'))

@section('content')
    @php
        use App\Support\Format;

        $f = $activeFilters;
        $hours = range(6, 22);
        $sportButtons = collect($categories)->reject(fn ($cat) => $cat['key'] === 'all')->values();
        $duration = (int) $f['duration'];
        $startHour = (int) substr((string) $f['start_hour'], 0, 2);
        // Semua kontrol filter tergabung dalam satu form lewat atribut form="catalog-form".
    @endphp

    <div class="space-y-8">
        <form id="catalog-form" action="{{ route('venues.index') }}" method="GET" data-auto-submit></form>

        {{-- 1. Header halaman --}}
        <section class="flex flex-col gap-2 border-b border-line pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="font-display text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Cari &amp; Booking Lapangan Olahraga</h1>
                <p class="mt-1 text-sm text-muted">Pilih cabang dan jam main, cek slot lapangan yang tersedia, lalu arahkan kursor ke daftar venue untuk melihat foto lapangan.</p>
            </div>
            <p class="text-xs font-medium text-muted">
                Slot acuan: <span class="font-semibold text-ink">{{ Format::dateLong($f['date']) }}</span> &middot; <span class="font-semibold text-ink">{{ $f['start_hour'] }}</span> ({{ $duration }} jam)
            </p>
        </section>

        {{-- 2. Panel atas: Jam kosong hari ini (kiri) + Form sewa / Cari lapangan (kanan) --}}
        <section class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-12" aria-label="Papan jadwal dan form pencarian">
            {{-- Kiri: Jam kosong hari ini --}}
            <div class="flex flex-col justify-between rounded border border-catalog-board-line bg-catalog-board p-5 text-catalog-board-ink shadow-soft lg:col-span-7">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-catalog-board-line pb-3.5">
                        <h2 class="font-display text-lg font-bold tracking-tight text-catalog-board-ink">Jam kosong hari ini</h2>
                        <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-catalog-gold">
                            {{ strtoupper(Format::dateShort($f['date'])) }} &bull; JAM {{ $f['start_hour'] }}
                        </span>
                    </div>

                    @if ($todaySlots !== [])
                        <div class="mt-3 overflow-x-auto">
                            <table class="w-full border-collapse text-left text-xs sm:text-sm">
                                <thead>
                                    <tr class="border-b border-catalog-board-line text-[10px] font-bold uppercase tracking-widest text-catalog-board-muted">
                                        <th class="py-2.5 pr-3">Lapangan</th>
                                        <th class="py-2.5 px-3">Cabang</th>
                                        <th class="py-2.5 px-3">Jam</th>
                                        <th class="py-2.5 pl-3 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-catalog-board-line/80">
                                    @foreach ($todaySlots as $slot)
                                        <tr class="transition-colors hover:bg-white/5">
                                            <td class="py-2.5 pr-3">
                                                <a href="{{ $slot['url'] }}" class="font-semibold text-catalog-board-ink hover:text-catalog-gold">
                                                    {{ $slot['court_name'] }}
                                                </a>
                                                <span class="block text-[11px] text-catalog-board-muted">{{ $slot['venue_name'] }}</span>
                                            </td>
                                            <td class="whitespace-nowrap py-2.5 px-3 text-catalog-board-muted">{{ $slot['sport_label'] }}</td>
                                            <td class="whitespace-nowrap py-2.5 px-3 font-mono text-xs text-catalog-board-ink tabular">{{ $slot['time_label'] }}</td>
                                            <td class="whitespace-nowrap py-2.5 pl-3 text-right">
                                                @if ($slot['is_free'])
                                                    <a href="{{ $slot['url'] }}" class="inline-block rounded-sm bg-catalog-gold px-2.5 py-1 font-mono text-[10px] font-extrabold uppercase tracking-wider text-catalog-gold-ink transition hover:brightness-95">
                                                        {{ $slot['status_label'] }}
                                                    </a>
                                                @else
                                                    <span class="inline-block rounded-sm border border-catalog-board-line px-2.5 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-catalog-board-muted">
                                                        {{ $slot['status_label'] }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="my-8 rounded border border-dashed border-catalog-board-line p-6 text-center">
                            <p class="text-sm font-semibold text-catalog-board-ink">Tidak ada slot tersedia untuk pilihan ini</p>
                            <p class="mt-1 text-xs text-catalog-board-muted">Coba ubah tanggal, jam mulai, atau reset filter pada panel sebelah kanan.</p>
                        </div>
                    @endif
                </div>

                <div class="mt-4 flex items-center justify-between border-t border-catalog-board-line pt-3.5 text-xs">
                    <a href="#daftar-venue" class="inline-flex items-center gap-1.5 font-mono text-[11px] font-bold uppercase tracking-wider text-catalog-gold hover:underline">
                        Lihat daftar venue &darr;
                    </a>
                    <span class="text-[11px] text-catalog-board-muted">{{ count($todaySlots) }} slot ditampilkan</span>
                </div>
            </div>

            {{-- Kanan: Form Sewa / Cari Lapangan --}}
            <div class="flex flex-col overflow-hidden rounded border border-ink/20 bg-surface shadow-soft lg:col-span-5">
                <div class="catalog-hazard-stripe" aria-hidden="true"></div>

                <div class="flex flex-1 flex-col justify-between p-5">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-muted">Form Sewa</p>
                                <h2 class="font-display text-xl font-extrabold tracking-tight text-ink">Cari lapangan</h2>
                            </div>
                            <label class="cursor-pointer rounded border px-2.5 py-1 text-[11px] font-semibold transition {{ $f['sport'] === 'all' ? 'border-catalog-board bg-catalog-board text-catalog-board-ink' : 'border-line bg-canvas text-muted hover:border-ink/40 hover:text-ink' }}">
                                <input type="radio" name="sport" value="all" form="catalog-form" @checked($f['sport'] === 'all') class="sr-only">
                                Semua Cabang
                            </label>
                        </div>

                        <fieldset>
                            <legend class="mb-2 block text-xs font-semibold text-muted">Cabang olahraga</legend>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($sportButtons as $cat)
                                    @php $on = $f['sport'] === $cat['key']; @endphp
                                    <label class="flex cursor-pointer items-center justify-center rounded border px-3 py-2.5 text-xs font-bold transition {{ $on ? 'border-catalog-board bg-catalog-board text-catalog-board-ink shadow-xs' : 'border-line bg-surface text-ink hover:border-ink/50' }}">
                                        <input type="radio" name="sport" value="{{ $cat['key'] }}" form="catalog-form" @checked($on) class="sr-only">
                                        <span>{{ $cat['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <div>
                            <label for="f-q" class="label">Lokasi / nama venue</label>
                            <input type="search" name="q" id="f-q" form="catalog-form" data-no-auto value="{{ $f['q'] }}" maxlength="80"
                                   placeholder="mis. Surabaya Barat atau Arena Futsal"
                                   class="input">
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div>
                                <label for="f-date" class="label">Tanggal</label>
                                <input type="date" name="date" id="f-date" form="catalog-form" value="{{ $f['date'] }}"
                                       min="{{ now()->toDateString() }}" max="{{ now()->addDays(max(1, (int) config('venyou.booking_window_days', 7)) - 1)->toDateString() }}"
                                       class="input !px-2.5 !py-2 text-xs font-semibold">
                            </div>
                            <div>
                                <label for="f-start-hour" class="label">Jam mulai</label>
                                <select name="start_hour" id="f-start-hour" form="catalog-form" class="input !px-2.5 !py-2 text-xs font-semibold">
                                    @foreach ($hours as $h)
                                        <option value="{{ Format::hour($h) }}" @selected($f['start_hour'] === Format::hour($h))>{{ Format::hour($h) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="f-duration" class="label">Durasi</label>
                                <select name="duration" id="f-duration" form="catalog-form" class="input !px-2.5 !py-2 text-xs font-semibold">
                                    @foreach ($durations as $d)
                                        <option value="{{ $d }}" @selected($f['duration'] === $d)>{{ $d }} jam</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="pt-5">
                        <button type="submit" form="catalog-form"
                                class="btn w-full rounded bg-catalog-gold py-2.5 text-sm font-extrabold text-catalog-gold-ink shadow-xs hover:brightness-95">
                            <x-icon name="search" class="h-4 w-4" /> Cek jam kosong
                        </button>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Bar Filter Pencarian (ringkas & tetap sinkron dengan #catalog-form) --}}
        <section class="rounded border border-line bg-surface p-4 shadow-soft" aria-label="Filter pencarian">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line pb-3">
                <div class="flex items-center gap-2">
                    <x-icon name="filter" class="h-4 w-4 text-brand" />
                    <h2 class="text-sm font-bold text-ink">Filter Pencarian</h2>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <label class="flex cursor-pointer items-center gap-2 text-xs font-semibold text-ink">
                        <input type="checkbox" name="available" value="1" form="catalog-form" @checked($f['available']) class="h-4 w-4 accent-brand">
                        <span>Hanya yang masih kosong</span>
                    </label>
                    <a href="{{ route('venues.index') }}" class="text-xs font-semibold text-brand hover:underline">Reset</a>
                </div>
            </div>

            <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label for="f-sort" class="label">Urutkan</label>
                    <select name="sort" id="f-sort" form="catalog-form" class="input !py-2 text-xs">
                        <option value="recommended" @selected($f['sort'] === 'recommended')>Rekomendasi</option>
                        <option value="rating" @selected($f['sort'] === 'rating')>Rating tertinggi</option>
                        <option value="price_asc" @selected($f['sort'] === 'price_asc')>Harga termurah</option>
                        <option value="price_desc" @selected($f['sort'] === 'price_desc')>Harga termahal</option>
                    </select>
                </div>

                <div>
                    <label for="f-city" class="label">Kota</label>
                    <select name="city" id="f-city" form="catalog-form" class="input !py-2 text-xs">
                        <option value="all">Semua kota</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city }}" @selected(strtolower($f['city']) === strtolower($city))>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="f-session" class="label">Sesi waktu main</label>
                    <select name="time_session" id="f-session" form="catalog-form" class="input !py-2 text-xs">
                        @foreach ($timeSessions as $session)
                            <option value="{{ $session['key'] }}" @selected($f['time_session'] === $session['key'])>{{ $session['label'] }} ({{ $session['time'] }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="f-price" class="label">Harga maksimal / jam</label>
                    <select name="max_price" id="f-price" form="catalog-form" class="input !py-2 text-xs">
                        @foreach ([['', 'Semua harga'], ['80000', 'Di bawah Rp 80.000'], ['150000', 'Hingga Rp 150.000'], ['300000', 'Hingga Rp 300.000']] as [$value, $label])
                            <option value="{{ $value }}" @selected((string) $f['max_price'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="f-facility" class="label">Fasilitas</label>
                    <select name="facility" id="f-facility" form="catalog-form" class="input !py-2 text-xs">
                        @foreach (['' => 'Semua fasilitas', 'Parkir' => 'Parkir', 'WiFi' => 'WiFi', 'Loker' => 'Loker', 'Kantin' => 'Kantin', 'Toilet' => 'Toilet', 'Musholla' => 'Musholla'] as $value => $label)
                            <option value="{{ $value }}" @selected(strtolower((string) $f['facility']) === strtolower($value))>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <noscript>
                <div class="mt-3">
                    <button type="submit" form="catalog-form" class="btn btn-primary btn-sm">Terapkan Filter</button>
                </div>
            </noscript>
        </section>

        {{-- 4. Daftar Venue (Tabel Editorial + Hover Image Preview di Desktop, Kartu Ringkas di Mobile) --}}
        <section id="daftar-venue" class="space-y-4" aria-live="polite">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div class="flex items-baseline gap-2.5">
                    <span class="font-mono text-xs font-bold text-muted">02</span>
                    <h2 class="font-display text-2xl font-extrabold tracking-tight text-ink">Daftar venue</h2>
                    @if ($f['sport'] !== 'all')
                        <span class="badge badge-brand uppercase">{{ $f['sport'] }}</span>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-3 text-xs text-muted">
                    <span class="hidden md:inline-flex items-center gap-1.5 rounded border border-line bg-surface px-2.5 py-1 text-[11px] font-medium text-muted">
                        <x-icon name="eye" class="h-3.5 w-3.5 text-brand" />
                        Arahkan kursor ke baris venue untuk melihat foto
                    </span>
                    <span class="font-semibold text-ink underline decoration-line underline-offset-4">
                        Semua venue ({{ $totalResults }})
                    </span>
                </div>
            </div>

            @if ($venues->isNotEmpty())
                {{-- Tabel Desktop --}}
                <div class="hidden overflow-hidden rounded border border-ink/20 bg-surface shadow-soft md:block">
                    <div class="overflow-x-auto">
                        <table class="catalog-table">
                            <thead>
                                <tr>
                                    <th>Venue</th>
                                    <th>Cabang</th>
                                    <th>Lokasi</th>
                                    <th>Permukaan</th>
                                    <th>Ketersediaan</th>
                                    <th>Mulai dari</th>
                                    <th class="text-right"><span class="sr-only">Aksi</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($venues as $venue)
                                    @php
                                        $availability = $venue->availability;
                                        $free = $availability['courts_free'];
                                        $total = $availability['courts_total'];
                                        $showUrl = route('venues.show', [
                                            'venue' => $venue->slug,
                                            'date' => $f['date'],
                                            'start_hour' => Format::hour($startHour),
                                            'duration' => $duration,
                                        ]).'#jadwal';
                                        $surface = $venue->surface_summary ?? 'Standar Arena';
                                        $statusSummary = $free > 0
                                            ? $free.'/'.$total.' lapangan kosong · '.Format::hour($startHour).'–'.Format::hour($startHour + $duration)
                                            : 'Penuh '.Format::hour($startHour).'–'.Format::hour($startHour + $duration);
                                    @endphp
                                    <tr class="cursor-pointer"
                                        data-catalog-row
                                        data-href="{{ $showUrl }}"
                                        data-preview-image="{{ $venue->thumb_url }}"
                                        data-preview-name="{{ $venue->name }}"
                                        data-preview-sport="{{ $venue->sport_label }}"
                                        data-preview-rating="{{ number_format($venue->rating, 1) }}"
                                        data-preview-reviews="{{ $venue->reviews_count }}"
                                        data-preview-location="{{ $venue->area }}, {{ $venue->city }}"
                                        data-preview-surface="{{ $surface }}"
                                        data-preview-status="{{ $statusSummary }}"
                                        data-preview-free="{{ $free > 0 ? '1' : '0' }}"
                                        data-preview-price="{{ Format::rupiah($venue->price_start) }} /jam">
                                        <td>
                                            <a href="{{ $showUrl }}" class="font-bold text-ink transition-colors hover:text-brand">
                                                {{ $venue->name }}
                                            </a>
                                            <div class="mt-0.5 flex items-center gap-2 text-[11px] text-muted">
                                                <span><span class="text-status-checked">&#9733;</span> {{ number_format($venue->rating, 1) }} ({{ $venue->reviews_count }})</span>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap text-muted">{{ $venue->sport_label }}</td>
                                        <td class="whitespace-nowrap text-muted">{{ $venue->area }}, {{ $venue->city }}</td>
                                        <td class="text-muted">{{ $surface }}</td>
                                        <td>
                                            @if ($free > 0)
                                                <span class="badge badge-success">
                                                    <x-icon name="check-circle" class="h-3.5 w-3.5" />
                                                    {{ $free }}/{{ $total }} lapangan kosong &middot; {{ Format::hour($startHour) }}&ndash;{{ Format::hour($startHour + $duration) }}
                                                </span>
                                            @else
                                                <span class="badge badge-danger">
                                                    <x-icon name="alert" class="h-3.5 w-3.5" />
                                                    Penuh {{ Format::hour($startHour) }}&ndash;{{ Format::hour($startHour + $duration) }}
                                                </span>
                                                @if (count($availability['free_hours']) > 0)
                                                    <p class="mt-1 text-[11px] text-muted">
                                                        Jam lain kosong: {{ collect($availability['free_hours'])->take(3)->map(fn ($h) => Format::hour($h))->implode(', ') }}
                                                    </p>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap">
                                            <span class="font-display text-base font-extrabold text-ink tabular">{{ Format::rupiah($venue->price_start) }}</span>
                                            <span class="text-[11px] text-muted">/jam</span>
                                            @if ($duration > 1)
                                                <p class="text-[11px] font-semibold text-brand">Total {{ $duration }} jam: {{ Format::rupiah($venue->price_start * $duration) }}</p>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap text-right">
                                            <a href="{{ $showUrl }}"
                                               class="inline-flex items-center justify-center rounded border border-ink/30 bg-surface px-3.5 py-2 text-xs font-bold text-ink transition-colors hover:border-catalog-board hover:bg-catalog-board hover:text-catalog-board-ink">
                                                Lihat jadwal
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Tampilan Mobile (< md): tetap tampilkan thumbnail langsung karena layar sentuh tidak memiliki hover --}}
                <div class="space-y-3 md:hidden">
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

    {{-- Floating Hover Preview Card (Desktop) --}}
    <div id="catalog-hover-preview"
         aria-hidden="true"
         class="catalog-hover-preview hidden overflow-hidden rounded border border-ink/25 bg-surface shadow-pop md:block">
        <div class="relative h-40 w-full overflow-hidden bg-catalog-board">
            <img data-preview-img src="" alt="" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-linear-to-t from-black/65 via-transparent to-black/15"></div>
            <span data-preview-sport class="absolute left-2.5 top-2.5 rounded bg-catalog-gold px-2 py-0.5 font-mono text-[10px] font-extrabold uppercase tracking-wider text-catalog-gold-ink"></span>
            <span data-preview-rating class="absolute right-2.5 top-2.5 rounded bg-surface/95 px-2 py-0.5 text-[11px] font-bold text-ink"></span>
        </div>
        <div class="space-y-2 p-3.5">
            <div>
                <p data-preview-name class="text-sm font-extrabold leading-snug text-ink"></p>
                <p data-preview-location class="mt-0.5 text-[11px] text-muted"></p>
            </div>
            <div class="flex items-center justify-between gap-2 border-t border-line pt-2 text-[11px]">
                <span data-preview-surface class="truncate font-medium text-muted"></span>
                <span data-preview-price class="shrink-0 font-bold text-ink tabular"></span>
            </div>
            <div>
                <span data-preview-status class="inline-flex items-center rounded px-2 py-0.5 text-[11px] font-bold"></span>
            </div>
        </div>
    </div>
@endsection
