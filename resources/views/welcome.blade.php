@extends('layouts.app')

@section('title', 'VenYou - Temukan & Booking Lapangan Terbaik')


{{-- Hero Section: gambar garis lapangan + judul besar + satu tombol, tanpa foto --}}
@section('hero')
    <section class="relative flex flex-col py-4 sm:py-6" id="hero">
        <div class="flex w-full flex-1 px-4 sm:px-6 lg:px-12">
            <div class="relative flex w-full flex-col justify-between gap-6 overflow-hidden rounded-3xl border border-ink/20 p-4 sm:p-8 lg:min-h-[min(calc(100svh-7rem),34rem)] lg:p-10">
                {{-- Garis lapangan (dekorasi, disembunyikan dari pembaca layar) --}}
                <div class="pointer-events-none absolute inset-0 opacity-60 md:opacity-100" aria-hidden="true">
                    <div class="absolute inset-y-0 left-1/2 w-px bg-ink/20"></div>
                    <div class="absolute left-1/2 top-1/2 h-32 w-32 md:h-48 md:w-48 -translate-x-1/2 -translate-y-1/2 rounded-full border border-ink/20 lg:h-60 lg:w-60"></div>
                    <div class="absolute left-0 top-1/2 h-2/5 w-4 md:w-10 -translate-y-1/2 border-y border-r border-ink/20"></div>
                    <div class="absolute right-0 top-1/2 h-2/5 w-12 md:w-28 -translate-y-1/2 rounded-l-full border border-r-0 border-ink/20 lg:w-36"></div>
                </div>

                <h1 class="relative my-auto font-display text-[clamp(2.25rem,min(5.8vw,13svh),6.5rem)] font-bold leading-[1.1] tracking-[-0.02em] text-ink">
                    <span class="block">Main jam berapa?</span>
                    <span class="block text-balance">Lapangannya <span class="mt-1 inline-block whitespace-nowrap rounded bg-brand px-[0.2em] pb-[0.08em] text-brand-ink shadow-[6px_6px_0_0_rgb(var(--c-ink)/0.85)]">sudah siap.</span></span>
                </h1>

                {{-- Pencarian langsung tersedia di layar pertama --}}
                <form action="{{ Route::has('venues.index') ? route('venues.index') : '#' }}" method="GET"
                      class="relative z-10 rounded-card border border-line bg-surface p-3 shadow-float sm:px-4 sm:py-3">
                    <div class="grid grid-cols-2 gap-3 xl:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)_minmax(0,1.15fr)_minmax(0,0.7fr)_auto] xl:gap-4 xl:items-center">
                        <div class="col-span-2 flex items-center gap-3 xl:col-span-1 xl:border-r xl:border-line xl:pr-4">
                            <span class="hidden sm:flex h-9 w-9 shrink-0 items-center justify-center rounded bg-brand-soft text-brand">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <label for="hero-q" class="block text-[11px] font-semibold text-muted">Lokasi / Nama Venue</label>
                                <input type="text" id="hero-q" name="q" placeholder="Cari venue atau kota..." aria-label="Lokasi atau nama venue"
                                       class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-medium text-ink placeholder:text-muted/70 focus:outline-none focus:ring-0">
                            </div>
                            <button type="button" data-locate title="Cari dari lokasi saya"
                                    class="inline-flex shrink-0 cursor-pointer items-center gap-1 text-xs font-semibold text-brand hover:underline disabled:opacity-50">
                                <x-icon name="pin" class="h-4 w-4" /> Terdekat
                            </button>
                        </div>
        
                        <div class="flex items-center gap-3 xl:border-r xl:border-line xl:pr-4">
                            <span class="hidden sm:flex h-9 w-9 shrink-0 items-center justify-center rounded bg-brand-soft text-brand">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <label for="hero-date" class="block text-[11px] font-semibold text-muted">Tanggal Main</label>
                                <input type="date" id="hero-date" name="date" aria-label="Pilih tanggal main" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}" max="{{ now()->addDays(max(1, (int) config('venyou.booking_window_days', 7)) - 1)->toDateString() }}"
                                       class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-medium text-ink focus:outline-none focus:ring-0">
                            </div>
                        </div>
        
                        <div class="flex items-center gap-3 xl:border-r xl:border-line xl:pr-4">
                            <span class="hidden sm:flex h-9 w-9 shrink-0 items-center justify-center rounded bg-brand-soft text-brand">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <label for="hero-sport" class="block text-[11px] font-semibold text-muted">Cabang Olahraga</label>
                                <select id="hero-sport" name="sport" aria-label="Pilih cabang olahraga"
                                        class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-medium text-ink focus:outline-none focus:ring-0">
                                    <option value="">Semua Olahraga</option>
                                    @foreach (\App\Models\Venue::SPORTS as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
        
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:flex h-9 w-9 shrink-0 items-center justify-center rounded bg-brand-soft text-brand">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <label for="hero-duration" class="block text-[11px] font-semibold text-muted">Durasi</label>
                                <select id="hero-duration" name="duration"
                                        class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-medium text-ink focus:outline-none focus:ring-0">
                                    @foreach ([1, 2, 3, 4] as $d)
                                        <option value="{{ $d }}">{{ $d }} jam</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
        
                        <div class="col-span-2 flex justify-end xl:col-span-1">
                            <button type="submit" aria-label="Cari Venue"
                                    class="flex h-10 w-full items-center justify-center gap-2 rounded text-sm font-bold shadow-[4px_4px_0_0_rgb(var(--c-ink)/0.85)] xl:w-auto xl:px-6 bg-brand text-brand-ink hover:bg-brand-hover transition-colors ">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                                </svg>
                                <span>Cari</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </section>

@endsection

@section('content')
    {{-- Katalog & Ringkasan Metrik --}}
    <section id="katalog" class="grid gap-x-6 gap-y-4 lg:grid-cols-12">
        <div class="flex items-end justify-between gap-4 lg:col-span-12 reveal-on-scroll">
            <div>
                <h2 class="text-lg font-bold text-ink">Rating Tertinggi</h2>
                <p class="text-xs text-muted">Venue dengan rating terbaik di futsal, badminton, dan basket</p>
            </div>
            <a href="{{ Route::has('venues.index') ? route('venues.index') : '#' }}"
               class="shrink-0 text-xs font-semibold text-brand hover:text-brand-hover">
                Lihat semua &gt;
            </a>
        </div>

        {{-- Kartu Promo & Statistik --}}
        <div class="order-last lg:order-none lg:col-span-4 flex flex-col gap-4 reveal-on-scroll">
            <div class="relative overflow-hidden rounded-2xl bg-linear-to-r from-[#ea580c] via-[#c2410c] to-[#9a3412] p-6 text-white shadow-soft flex flex-1 flex-col justify-between min-h-[195px]">
                <img src="{{ asset('images/venue-futsal-card.webp') }}"
                     alt="Lapangan Futsal"
                     width="640"
                     height="480"
                     loading="lazy"
                     decoding="async"
                     class="absolute inset-y-0 right-0 h-full w-1/2 object-cover opacity-30 grayscale">
                <div class="absolute inset-0 bg-linear-to-r from-[#ea580c] via-[#ea580c]/90 to-transparent"></div>

                <div class="relative z-10 max-w-[14rem]">
                    <h2 class="text-xl font-bold leading-snug">
                        Jadwal Langsung &amp; Tiket Otomatis
                    </h2>
                    <p class="mt-1 text-xs text-white/80">
                        Pilih jam main, bayar instan online, dan tunjukkan kode booking saat tiba.
                    </p>
                </div>

                <div class="relative z-10 pt-4">
                    <a href="{{ Route::has('venues.index') ? route('venues.index') : '#' }}"
                       class="inline-flex items-center gap-2 rounded bg-surface px-4 py-2 text-xs font-semibold text-brand hover:bg-brand-soft transition-colors">
                        <span>Jelajahi Venue</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3 rounded-2xl bg-surface p-4 border border-line shadow-soft text-center">
                <div>
                    <p class="text-lg font-bold text-ink">{{ $stats['venues'] }}</p>
                    <p class="text-[11px] text-muted">Venue</p>
                </div>
                <div class="border-x border-line">
                    <p class="text-lg font-bold text-ink">{{ $stats['courts'] }}</p>
                    <p class="text-[11px] text-muted">Lapangan</p>
                </div>
                <div>
                    <p class="text-lg font-bold text-ink">{{ $stats['rating'] ? number_format($stats['rating'], 1) : '-' }}</p>
                    <p class="text-[11px] text-muted">Rating</p>
                </div>
            </div>
        </div>

        {{-- Rekomendasi Venue Unggulan --}}
        <div class="lg:col-span-8">
            @php
                use App\Support\Format;

                $displayVenues = ($topVenues ?? collect())->isNotEmpty()
                    ? $topVenues
                    : collect([
                        (object) [
                            'name' => 'Arena Futsal Pro Surabaya',
                            'sport_label' => 'Futsal',
                            'sport' => 'futsal',
                            'rating' => 4.9,
                            'price_start' => 120000,
                            'image_url' => asset('images/venue-futsal-card.webp'),
                            'slug' => 'arena-futsal-pro-surabaya',
                        ],
                        (object) [
                            'name' => 'Smash Badminton Center',
                            'sport_label' => 'Badminton',
                            'sport' => 'badminton',
                            'rating' => 4.9,
                            'price_start' => 70000,
                            'image_url' => asset('images/venue-badminton-card.webp'),
                            'slug' => 'smash-badminton-center-surabaya',
                        ],
                        (object) [
                            'name' => 'Hoops Basketball Arena',
                            'sport_label' => 'Basket',
                            'sport' => 'basket',
                            'rating' => 4.9,
                            'price_start' => 150000,
                            'image_url' => asset('images/venue-basket-card.webp'),
                            'slug' => 'hoops-basketball-arena-surabaya',
                        ],
                    ]);
            @endphp

            <div class="grid h-full gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($displayVenues as $venue)
                    @php
                        $targetUrl = Route::has('venues.show') && !empty($venue->slug)
                            ? route('venues.show', $venue->slug)
                            : (Route::has('venues.index') ? route('venues.index') : '#');
                        $venueImage = $venue->thumb_url ?? $venue->image_url ?? asset($venue->image ?? 'images/venue-futsal-card.webp');
                        $sportName = $venue->sport_label ?? ucfirst($venue->sport ?? 'Olahraga');
                        $priceLabel = isset($venue->price_start) ? Format::rupiahCompact($venue->price_start) : 'Rp 100rb';
                    @endphp
                    <a href="{{ $targetUrl }}"
                       class="group relative min-h-60 overflow-hidden rounded-2xl shadow-soft flex flex-col justify-between p-4 text-white bg-slate-800 transition duration-base ease-smooth hover:border-brand/40 hover:shadow-float reveal-on-scroll"
                       style="transition-delay: {{ $loop->index * 120 }}ms;">
                        <img src="{{ $venueImage }}"
                             alt="{{ $venue->name }}"
                             width="640"
                             height="480"
                             loading="lazy"
                             decoding="async"
                             class="absolute inset-0 h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 bg-linear-to-t from-brand-950/85 via-brand-900/20 to-brand-950/25"></div>

                        <div class="relative z-10 flex items-center justify-between">
                            <span class="rounded bg-brand px-2.5 py-0.5 text-[10px] font-bold text-brand-ink shadow-xs">
                                {{ $sportName }}
                            </span>
                            <span class="rounded bg-surface px-2 py-0.5 text-[10px] font-bold text-ink shadow-xs">
                                <span class="text-status-checked">&#9733;</span> {{ number_format((float) $venue->rating, 1) }}
                            </span>
                        </div>

                        <div class="relative z-10">
                            <h3 class="font-bold text-sm leading-snug group-hover:underline">
                                {{ $venue->name }}
                            </h3>
                            <p class="mt-0.5 text-xs text-white/85">Mulai {{ $priceLabel }}/jam</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Langkah Pemesanan --}}
    <section id="cara-booking" class="defer-render mt-20 pt-6">
        <div class="text-center max-w-2xl mx-auto space-y-2 reveal-on-scroll">
            <h2 class="text-2xl sm:text-3xl font-display font-extrabold text-ink tracking-tight">
                3 Langkah Praktis Booking Lapangan
            </h2>
            <p class="text-sm text-muted">
                Semua dilakukan langsung di layar ponselmu tanpa menunggu balasan chat pengelola.
            </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            {{-- Langkah 1 --}}
            <div class="rounded-2xl bg-surface p-6 border border-line shadow-soft space-y-3 hover:border-brand/40 transition-all reveal-on-scroll"
                 style="transition-delay: 100ms;">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-soft text-brand font-display font-extrabold text-base">
                    01
                </div>
                <h3 class="font-display font-bold text-base text-ink">Pilih Venue &amp; Jam Kosong</h3>
                <p class="text-xs text-muted leading-relaxed">
                    Lihat foto asli fasilitas lapangan, ulasan pemain, dan pilih jam main yang masih kosong.
                </p>
            </div>

            {{-- Langkah 2 --}}
            <div class="rounded-2xl bg-surface p-6 border border-line shadow-soft space-y-3 hover:border-brand/40 transition-all reveal-on-scroll"
                 style="transition-delay: 200ms;">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand/15 text-brand font-display font-extrabold text-base">
                    02
                </div>
                <h3 class="font-display font-bold text-base text-ink">Booking dan Bayar</h3>
                <p class="text-xs text-muted leading-relaxed">
                    Pilih metode pembayaran yang tersedia dan selesaikan transaksi secara aman. Slot jadwal langsung otomatis terkunci.
                </p>
            </div>

            {{-- Langkah 3 --}}
            <div class="rounded-2xl bg-surface p-6 border border-line shadow-soft space-y-3 hover:border-brand/40 transition-all reveal-on-scroll"
                 style="transition-delay: 300ms;">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-success/10 text-success font-display font-extrabold text-base">
                    03
                </div>
                <h3 class="font-display font-bold text-base text-ink">Tunjukkan E-Tiket di Lokasi</h3>
                <p class="text-xs text-muted leading-relaxed">
                    Saat tiba di venue, cukup tunjukkan kode booking atau scan QR tiket di ponselmu ke pengelola. Lapangan siap digunakan!
                </p>
            </div>
        </div>
    </section>

    {{-- Teaser FAQ / Pusat Bantuan --}}
    <section class="defer-render mt-20 reveal-on-scroll">
        <div class="rounded-2xl border border-line bg-surface p-6 sm:p-8 shadow-soft flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-1.5 text-center md:text-left">
                <h2 class="text-xl sm:text-2xl font-bold font-display text-ink tracking-tight">
                    Punya Pertanyaan Seputar Sewa Lapangan?
                </h2>
                <p class="text-xs sm:text-sm text-muted max-w-xl">
                    Pelajari metode pembayaran, sistem penguncian slot anti-bentrok, hingga ketentuan reschedule di halaman Tanya Jawab kami.
                </p>
            </div>
            <a href="{{ Route::has('faq.index') ? route('faq.index') : url('/faq') }}"
               class="btn btn-secondary rounded px-6 py-2.5 shrink-0 text-xs sm:text-sm font-semibold hover:border-brand/40 shadow-xs flex items-center gap-2">
                <span>Buka Halaman FAQ</span>
                <span>&rarr;</span>
            </a>
        </div>
    </section>
    {{-- Registrasi Kemitraan Venue --}}
    <section id="gabung-mitra" class="defer-render mt-20 reveal-on-scroll reveal-scale">
        <div class="rounded-3xl bg-brand-950 border border-white/10 p-8 sm:p-12 text-white shadow-float relative overflow-hidden">
            <div class="relative z-10 w-full space-y-4">
                <h2 class="text-2xl sm:text-3xl font-display font-black leading-tight">
                    Punya Lapangan Olahraga? Gabung Jadi Mitra VenYou
                </h2>
                <p class="text-sm text-white/80 leading-relaxed max-w-4xl">
                    Tinggalkan pencatatan manual di buku tulis yang rawan dobel booking. Hubungkan venuemu ke sistem reservasi otomatis VenYou dan jangkau ribuan pemain aktif di kotamu.
                </p>
                <div class="pt-3 flex flex-wrap items-center gap-4">
                    <a href="{{ config('venyou.whatsapp_url') }}" target="_blank"
                       class="inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-3.5 text-xs sm:text-sm font-bold text-white shadow-soft hover:bg-brand-hover transition-colors">
                        <span>Konsultasi Kemitraan via WhatsApp</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="#katalog"
                       class="rounded-xl border border-white/10 bg-brand-900/60 px-5 py-3.5 text-xs sm:text-sm font-semibold text-white/80 hover:bg-brand-950 transition-colors">
                        Lihat Contoh Tampilan Venue
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
