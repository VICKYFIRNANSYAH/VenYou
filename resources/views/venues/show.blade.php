@extends('layouts.app')

@section('title', $venue->name.($venue->isBookable() ? ' - Jadwal & Booking - ' : ' - Info Lokasi - ').config('app.name', 'VenYou'))

@section('content')
    @php
        use App\Support\Format;

        $dateParam = $date->toDateString();
        $dayUrl = fn (string $day) => route('venues.show', ['venue' => $venue->slug, 'date' => $day]).'#jadwal';
        $totalFree = collect($grid)->sum('available');
        $gallery = $venue->gallery;
        $reviewCount = max($venue->reviews_count, $venue->reviews->count());
    @endphp

    <div class="space-y-10 pb-20">

        {{-- Breadcrumb --}}
        <nav class="flex flex-wrap items-center gap-1.5 text-xs text-muted" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-brand">Beranda</a>
            <x-icon name="chevron-right" class="h-3 w-3 text-subtle" />
            <a href="{{ route('venues.index') }}" class="hover:text-brand">Venue</a>
            <x-icon name="chevron-right" class="h-3 w-3 text-subtle" />
            <a href="{{ route('venues.index', ['sport' => $venue->sport]) }}" class="hover:text-brand">{{ $venue->sport_label }}</a>
            <x-icon name="chevron-right" class="h-3 w-3 text-subtle" />
            <span class="font-semibold text-ink">{{ $venue->name }}</span>
        </nav>

        {{-- Judul --}}
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <h1 class="font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">{{ $venue->name }}</h1>
                <p class="mt-2 flex items-start gap-2 text-sm text-muted">
                    <x-icon name="pin" class="mt-0.5 h-4 w-4 shrink-0 text-brand" />
                    <span>{{ $venue->address }}</span>
                </p>
            </div>
            <div class="flex shrink-0 items-center gap-3">
                <span class="badge badge-brand !px-3 !py-1.5 !text-sm">{{ $venue->sport_label }}</span>
                <span class="badge badge-success !px-3 !py-1.5 !text-sm">@if (! $venue->isBookable())Belum mitra @elseif ($reviewCount > 0)&#9733; {{ number_format($venue->rating, 1) }}@else Venue baru @endif</span>
                @if ($venue->isBookable())<a href="#ulasan" class="text-xs text-muted hover:text-brand">{{ $reviewCount }} ulasan</a>@endif
            </div>
        </header>

        {{-- Galeri + ringkasan --}}
        <div class="grid items-start gap-6 lg:grid-cols-12 reveal-on-scroll">
            <div class="space-y-3 lg:col-span-8" data-gallery>
                <div class="relative aspect-[16/9] overflow-hidden rounded-card border border-line bg-line shadow-soft">
                    <img src="{{ $gallery[0]['url'] }}" alt="{{ $gallery[0]['caption'] }}" data-gallery-main class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-linear-to-t from-brand-950/45 via-transparent to-transparent"></div>
                    <p data-gallery-caption class="absolute bottom-4 left-4 rounded-lg bg-black/50 px-3 py-1.5 text-xs text-white backdrop-blur-md">{{ $venue->isBookable() ? $gallery[0]['caption'] : 'Foto ilustrasi, bukan foto venue ini' }}</p>
                </div>

                @if (count($gallery) > 1)
                    <div class="flex gap-2.5 overflow-x-auto pb-1" role="list" aria-label="Foto venue">
                        @foreach ($gallery as $i => $photo)
                            <button type="button" role="listitem" data-gallery-thumb data-src="{{ $photo['url'] }}" data-caption="{{ $photo['caption'] }}"
                                    aria-label="Tampilkan foto: {{ $photo['caption'] }}"
                                    class="relative h-16 w-28 shrink-0 overflow-hidden rounded-lg border-2 transition-colors {{ $i === 0 ? 'border-brand' : 'border-transparent opacity-80 hover:opacity-100' }}">
                                <img src="{{ $photo['thumb'] ?? $photo['url'] }}" alt="" loading="lazy" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="lg:sticky lg:top-24 lg:col-span-4">
                <div class="card space-y-5 p-5">
                    @if (! $venue->isBookable())
                        <p class="font-display text-xl font-bold text-ink">Belum mitra VenYou</p>
                        <p class="text-sm text-muted">Halaman ini hanya informasi lokasi. Pemesanan dan pembayaran lewat VenYou belum tersedia untuk venue ini.</p>
                        <a href="{{ $venue->gmaps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary w-full">Buka di Google Maps <x-icon name="external" class="h-4 w-4" /></a>
                    @else
                    <div>
                        <p class="text-xs text-muted">Tarif mulai dari</p>
                        <p class="font-display text-3xl font-bold tracking-tight text-brand tabular">
                            {{ Format::rupiah($venue->price_start) }}<span class="text-sm font-medium text-muted"> /jam</span>
                        </p>
                    </div>

                    <ul class="space-y-2.5 text-sm">
                        <li class="flex items-center justify-between"><span class="text-muted">Jumlah lapangan</span><span class="font-semibold text-ink">{{ $venue->courts->count() }}</span></li>
                        <li class="flex items-center justify-between"><span class="text-muted">Jam operasional</span><span class="font-semibold text-ink">{{ $venue->open_hours_label }}</span></li>
                        <li class="flex items-center justify-between"><span class="text-muted">Jam kosong {{ Format::dateShort($date) }}</span><span class="font-semibold text-ink">{{ $totalFree }}</span></li>
                    </ul>

                    <a href="#jadwal" class="btn btn-primary w-full">Pilih Jadwal Main <x-icon name="chevron-down" class="h-4 w-4" /></a>

                    <div class="space-y-2 border-t border-line pt-4 text-xs text-muted">
                        <p class="flex items-start gap-2"><x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-brand" /> Slot ditahan {{ config('venyou.booking_hold_minutes', 30) }} menit setelah pesanan dibuat.</p>
                        <p class="flex items-start gap-2"><x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-brand" /> Jadwal diperbarui langsung, tidak ada booking ganda.</p>
                    </div>
                    @endif
                </div>
            </aside>
        </div>

        @if ($venue->isBookable())
        {{-- Jadwal: tabel semua lapangan --}}
        <section id="jadwal" class="scroll-mt-24 space-y-4 reveal-on-scroll">
            <div>
                <h2 class="font-display text-2xl font-extrabold tracking-tight text-ink">Jadwal lapangan</h2>
                <p class="mt-1 text-sm text-muted">Klik jam mulai, lalu klik jam selesai untuk memesan beberapa jam berurutan (maksimal {{ $maxHours }} jam).</p>
            </div>

            <nav class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-2" aria-label="Pilih tanggal">
                @foreach ($days as $day)
                    @php $active = $day->isSameDay($date); @endphp
                    <a href="{{ $dayUrl($day->toDateString()) }}" @if ($active) aria-current="date" @endif
                       class="flex w-[4.4rem] shrink-0 flex-col items-center rounded-xl border px-2 py-2.5 text-center transition-colors {{ $active ? 'border-brand bg-brand text-brand-ink shadow-soft' : 'border-line bg-surface text-ink hover:border-brand/50' }}">
                        <span class="text-[10px] font-semibold uppercase tracking-wider {{ $active ? 'text-brand-ink/80' : 'text-muted' }}">{{ $day->isToday() ? 'Hari ini' : $day->locale('id')->isoFormat('ddd') }}</span>
                        <span class="text-xl font-bold leading-tight tabular">{{ $day->format('d') }}</span>
                        <span class="text-[10px] {{ $active ? 'text-brand-ink/80' : 'text-muted' }}">{{ $day->locale('id')->isoFormat('MMM') }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm font-semibold text-ink">{{ Format::dateLong($date) }}</p>
                <ul class="flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-muted" aria-label="Keterangan">
                    <li class="flex items-center gap-2"><span class="tt-cell tt-available !h-5 !min-w-5"></span> Kosong</li>
                    <li class="flex items-center gap-2"><span class="tt-cell tt-selected !h-5 !min-w-5"></span> Dipilih</li>
                    <li class="flex items-center gap-2"><span class="tt-cell tt-booked !h-5 !min-w-5"></span> Penuh</li>
                    <li class="flex items-center gap-2"><span class="tt-cell tt-disabled !h-5 !min-w-5"></span> Lewat / tutup</li>
                </ul>
            </div>

            <div class="card overflow-hidden" data-timetable data-checkout-url="{{ route('booking.checkout') }}" data-date="{{ $dateParam }}" data-max-hours="{{ $maxHours }}"
                 @if ($preselect) data-preselect='@json($preselect)' @endif>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[58rem] border-separate border-spacing-0 text-sm">
                        <thead>
                            <tr>
                                <th scope="col" class="sticky left-0 z-10 w-48 border-b border-line bg-surface px-4 py-3 text-left text-xs font-semibold text-muted">Lapangan</th>
                                @foreach ($hours as $h)
                                    <th scope="col" class="border-b border-line px-0.5 py-3 text-center text-[11px] font-semibold text-muted tabular">{{ Format::hour($h) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($grid as $row)
                                @php $court = $row['court']; @endphp
                                <tr>
                                    <th scope="row" class="sticky left-0 z-10 border-b border-line bg-surface px-4 py-3 text-left align-middle">
                                        <span class="block text-sm font-bold text-ink">{{ $court->name }}</span>
                                        <span class="block text-[11px] font-normal text-muted">{{ $court->surface }} &middot; {{ $court->size }}</span>
                                        <span class="mt-0.5 block text-xs font-semibold text-brand tabular">{{ Format::rupiah($court->price_per_hour) }}<span class="font-normal text-muted"> /jam</span></span>
                                    </th>
                                    @foreach ($row['slots'] as $slot)
                                        <td class="border-b border-line p-1 align-middle">
                                            @if ($slot['state'] === 'available')
                                                <a href="{{ route('booking.checkout', ['court_id' => $court->id, 'date' => $dateParam, 'start_hour' => $slot['hour'], 'duration' => 1]) }}"
                                                   class="tt-cell tt-available" data-cell data-court="{{ $court->id }}" data-court-name="{{ $court->name }}"
                                                   data-price="{{ $court->price_per_hour }}" data-hour="{{ $slot['hour'] }}"
                                                   title="{{ $court->name }}, {{ $slot['label'] }}">{{ number_format($court->price_per_hour / 1000, 0, ',', '.') }}rb</a>
                                            @elseif ($slot['state'] === 'booked')
                                                <span class="tt-cell tt-booked" data-cell data-court="{{ $court->id }}" data-hour="{{ $slot['hour'] }}" title="Sudah dipesan">Penuh</span>
                                            @else
                                                <span class="tt-cell tt-disabled" data-cell data-court="{{ $court->id }}" data-hour="{{ $slot['hour'] }}" title="{{ $slot['state'] === 'past' ? 'Waktu sudah lewat' : 'Di luar jam buka' }}">&ndash;</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p data-hint class="border-t border-line bg-canvas px-4 py-2.5 text-xs text-muted">Klik jam mulai, lalu jam selesai. Harga dalam ribu rupiah per jam.</p>
            </div>
        </section>

        @endif

        {{-- Lokasi + peta --}}
        <section class="card overflow-hidden reveal-on-scroll" aria-labelledby="lokasi">
            <div class="grid md:grid-cols-5">
                <div class="space-y-4 p-6 md:col-span-2">
                    <h2 id="lokasi" class="font-display text-xl font-extrabold tracking-tight text-ink">Lokasi</h2>
                    <p class="flex items-start gap-2 text-sm text-muted"><x-icon name="pin" class="mt-0.5 h-4 w-4 shrink-0 text-brand" /> {{ $venue->address }}</p>
@if ($venue->isBookable())
                    <p class="flex items-center gap-2 text-sm text-muted"><x-icon name="clock" class="h-4 w-4 shrink-0 text-brand" /> Buka setiap hari {{ $venue->open_hours_label }}</p>
@endif
                    @if ($venue->latitude && $venue->longitude)
                        <p class="flex items-center gap-2 text-xs text-muted"><x-icon name="compass" class="h-4 w-4 shrink-0 text-brand" /> Titik Koordinat: {{ number_format($venue->latitude, 6) }}, {{ number_format($venue->longitude, 6) }}</p>
                    @endif
                    <a href="{{ $venue->gmaps_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">
                        Buka di Google Maps <x-icon name="external" class="h-3.5 w-3.5" />
                    </a>
                </div>
                <div class="relative h-72 bg-line md:col-span-3 md:h-auto md:min-h-[18rem]">
                    <iframe src="{{ $venue->gmaps_embed_url }}" title="Peta lokasi {{ $venue->name }}" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" class="absolute inset-0 h-full w-full border-0"></iframe>
                </div>
            </div>
        </section>

        @if (! $venue->isBookable())
            <section class="card p-6">
                <h2 class="font-display text-xl font-extrabold tracking-tight text-ink">Tentang venue</h2>
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $venue->description }}</p>
            </section>
        @else
        {{-- Tentang, fasilitas, aturan --}}
        <div class="grid gap-6 md:grid-cols-2 reveal-on-scroll">
            <section class="card space-y-5 p-6">
                <div>
                    <h2 class="font-display text-xl font-extrabold tracking-tight text-ink">Tentang venue</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $venue->description }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-ink">Fasilitas</h3>
                    <ul class="mt-2.5 flex flex-wrap gap-2">
                        @foreach (($venue->facilities ?? []) as $facility)
                            <li class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-canvas px-2.5 py-1.5 text-xs font-medium text-ink">
                                <x-icon name="check-circle" class="h-3.5 w-3.5 text-success" /> {{ $facility }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section class="card p-6">
                <h2 class="font-display text-xl font-extrabold tracking-tight text-ink">Aturan venue</h2>
                @if (! empty($venue->rules))
                    <ol class="mt-3 space-y-2.5 text-sm text-muted">
                        @foreach (($venue->rules ?? []) as $i => $rule)
                            <li class="flex gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded bg-brand-soft text-[11px] font-bold text-brand">{{ $i + 1 }}</span>
                                <span class="leading-relaxed">{{ $rule }}</span>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="mt-3 text-sm text-muted">Pengelola belum menambahkan aturan khusus untuk venue ini.</p>
                @endif
            </section>
        </div>

        {{-- Ulasan --}}
        <section id="ulasan" class="scroll-mt-24 space-y-4 reveal-on-scroll">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 class="font-display text-2xl font-extrabold tracking-tight text-ink">Ulasan pemain</h2>
                <p @class(['flex items-center gap-2 text-sm text-muted', 'hidden' => $reviewCount === 0])>
                    <span class="font-display text-2xl font-bold text-ink">{{ number_format($venue->rating, 1) }}</span>
                    <span class="text-status-checked" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    <span>dari {{ $reviewCount }} ulasan</span>
                </p>
            </div>

            @forelse ($venue->reviews as $review)
                @if ($loop->first)<div class="grid gap-4 md:grid-cols-2">@endif
                <article class="card p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-brand/10 text-sm font-bold text-brand">{{ mb_strtoupper(mb_substr($review->reviewer_name, 0, 1)) }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="flex items-center gap-1.5 truncate text-sm font-semibold text-ink">{{ $review->reviewer_name }}@if ($review->isVerified()) <span class="badge badge-success !px-1.5 !py-0 !text-[10px]">Sudah bermain</span>@endif</p>
                            <p class="text-[11px] text-muted">{{ Format::dateShort($review->created_at) }}</p>
                        </div>
                        <span class="text-sm text-status-checked" aria-label="Rating {{ $review->rating }} dari 5">{{ str_repeat('★', $review->rating) }}<span class="text-line">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $review->comment }}</p>
                </article>
                @if ($loop->last)</div>@endif
            @empty
                <div class="card"><x-admin.empty-state icon="inbox" title="Belum ada ulasan" text="Ulasan dari pemain yang sudah bermain di venue ini akan tampil di sini." /></div>
            @endforelse
        </section>
        @endif
    </div>

    {{-- Ringkasan pilihan jam (muncul saat jam dipilih; dikendalikan resources/js/modules/timetable.js) --}}
    <div data-summary hidden class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-surface/95 shadow-pop backdrop-blur-md">
        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-12">
            <div class="min-w-0">
                <p class="truncate text-xs text-muted" data-summary-court></p>
                <p class="text-sm font-bold text-ink" data-summary-time></p>
            </div>
            <div class="flex items-center gap-3 sm:gap-5">
                <div class="text-right">
                    <p class="text-[11px] text-muted">Total</p>
                    <p class="font-display text-xl font-bold leading-tight text-brand tabular" data-summary-total></p>
                </div>
                <button type="button" data-summary-clear class="btn btn-ghost btn-sm">Hapus</button>
                <a href="#" data-summary-go class="btn btn-primary">Lanjut <x-icon name="chevron-right" class="h-4 w-4" /></a>
            </div>
        </div>
    </div>
@endsection
