@extends('layouts.app')

@section('title', 'VenYou - Temukan & Booking Lapangan Terbaik')

@push('preload')
    {{-- Hanya satu gambar hero yang diunduh pertama kali: versi kecil di ponsel, versi penuh di layar lebar. --}}
    <link rel="preload" as="image" href="{{ asset('images/hero-soccer-sunny-768.webp') }}" type="image/webp" media="(max-width: 768px)" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('images/hero-soccer-sunny.webp') }}" type="image/webp" media="(min-width: 769px)" fetchpriority="high">
@endpush

{{-- Hero Section --}}
@section('hero')
    <section class="relative overflow-hidden pt-10 lg:pt-14 pb-4 lg:pb-6" id="hero-slider-container">
        {{-- Background Image Slider --}}
        <div class="absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
            @php
                $slides = [
                    [
                        'base' => 'hero-soccer-sunny',
                        'alt' => 'Lapangan Mini Soccer Berumput Asri di Bawah Sinar Matahari Pagi',
                    ],
                    [
                        'base' => 'hero-court-sunny',
                        'alt' => 'Lapangan Olahraga Outdoor Modern Bernuansa Biru dan Terakota Hangat',
                    ],
                    [
                        'base' => 'hero-badminton-sunny',
                        'alt' => 'Paviliun Lapangan Olahraga Indoor Tenang dengan Pencahayaan Alami',
                    ],
                ];
            @endphp

            @php
                $s = $slides[0];
                $extra = collect($slides)->slice(1)->values()->map(fn ($x) => [
                    'small' => asset('images/'.$x['base'].'-768.webp'),
                    'large' => asset('images/'.$x['base'].'.webp'),
                    'fallback' => asset('images/'.$x['base'].'.jpg'),
                    'alt' => $x['alt'],
                ]);
            @endphp

            <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100" data-slide-index="0">
                <picture class="block h-full w-full">
                    <source srcset="{{ asset('images/'.$s['base'].'-768.webp') }}" media="(max-width: 768px)" type="image/webp">
                    <source srcset="{{ asset('images/'.$s['base'].'.webp') }}" type="image/webp">
                    <img src="{{ asset('images/'.$s['base'].'.jpg') }}"
                         alt="{{ $s['alt'] }}"
                         width="1376"
                         height="768"
                         class="h-full w-full object-cover object-center"
                         loading="eager"
                         fetchpriority="high"
                         decoding="async">
                </picture>
            </div>

            {{-- Slide ke-2 dan ke-3 dibuat oleh skrip di bawah setelah halaman selesai tampil (data ada di atribut ini). --}}
            <template id="hero-extra-slides" data-slides='@json($extra)'></template>

            {{-- Gradient Overlays --}}
            <div class="absolute inset-0 bg-linear-to-r from-canvas via-canvas/92 to-transparent sm:to-transparent lg:via-canvas/85 lg:to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 h-64 sm:h-80 lg:h-96 pointer-events-none z-10"
                 style="background: linear-gradient(to top, rgb(var(--c-canvas)) 0%, rgb(var(--c-canvas)) 22%, rgb(var(--c-canvas) / 0.9) 48%, rgb(var(--c-canvas) / 0.4) 75%, transparent 100%);"></div>
            <div class="absolute inset-0 bg-linear-to-b from-canvas/60 via-transparent to-transparent sm:hidden pointer-events-none"></div>

        </div>

        {{-- Konten Utama Hero --}}
        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="pt-6 pb-10 lg:pt-10 lg:pb-14 max-w-2xl space-y-6">
                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.6rem] font-black leading-[1.08] text-ink tracking-tight">
                    Lapangan terbaik
                    <span class="block text-brand">untuk mainmu.</span>
                </h1>

                <p class="text-muted text-base sm:text-lg leading-relaxed max-w-xl">
                    Temukan venue futsal, badminton, basket, dan mini soccer terdekat, cek jadwal kosong secara langsung, lalu booking saat itu juga.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}"
                       class="inline-flex h-12 items-center gap-3 rounded bg-brand pl-5 pr-2 text-sm font-semibold text-brand-ink shadow-float hover:bg-brand-hover transition-colors">
                        <span>Mulai Booking</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded bg-surface text-brand">
                            &rarr;
                        </span>
                    </a>

                    @guest
                        <a href="{{ Route::has('register') ? route('register') : '#' }}"
                           class="inline-flex h-12 items-center gap-1.5 rounded border border-line bg-surface/95 px-5 text-sm font-semibold text-ink shadow-xs transition-colors hover:border-brand/50 hover:text-brand">
                            <span>Daftar Akun</span>
                            <span>&rarr;</span>
                        </a>
                    @endguest
                </div>
            </div>
        </div>

        {{-- Floating Search Bar --}}
        <div class="relative z-20 mx-auto mt-0 max-w-7xl px-4 sm:px-6 lg:px-8">
        <form action="{{ Route::has('venues.index') ? route('venues.index') : '#' }}" method="GET"
              class="relative rounded border border-line bg-surface p-3 shadow-float sm:px-5 sm:py-3.5 lg:mt-6">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-3 flex items-center gap-3 lg:border-r lg:border-line lg:pr-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-brand-soft text-brand">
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
                </div>

                <div class="lg:col-span-3 flex items-center gap-3 lg:border-r lg:border-line lg:pr-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-brand-soft text-brand">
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

                <div class="lg:col-span-3 flex items-center gap-3 lg:border-r lg:border-line lg:pr-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-brand-soft text-brand">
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

                <div class="lg:col-span-2 flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-brand-soft text-brand">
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

                <div class="lg:col-span-1 flex justify-end">
                    <button type="submit" aria-label="Cari Venue"
                            class="flex h-11 w-full lg:w-11 items-center justify-center rounded bg-brand text-brand-ink hover:bg-brand-hover transition-colors shadow-soft">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                        </svg>
                    </button>
                </div>
            </div>
        </form>
        </div>
    </section>

    {{-- Skrip Otomasi Hero Slider --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let slides = document.querySelectorAll('.hero-slide');

            let currentSlide = 0;
            let slideInterval = null;

            function showSlide(index) {
                slides.forEach((slide, idx) => {
                    if (idx === index) {
                        slide.classList.remove('opacity-0', 'pointer-events-none');
                        slide.classList.add('opacity-100');
                    } else {
                        slide.classList.remove('opacity-100');
                        slide.classList.add('opacity-0', 'pointer-events-none');
                    }
                });
                currentSlide = index;
            }

            function nextSlide() {
                const next = (currentSlide + 1) % slides.length;
                showSlide(next);
            }

            let ready = false;

            function startTimer() {
                if (ready && !slideInterval) {
                    slideInterval = setInterval(nextSlide, 5000);
                }
            }

            function stopTimer() {
                if (slideInterval) {
                    clearInterval(slideInterval);
                    slideInterval = null;
                }
            }

            // Slide ke-2 dan ke-3 baru dibuat dan diunduh setelah halaman selesai tampil agar tidak menunda tampilan awal.
            function loadRemainingSlides() {
                const holder = document.getElementById('hero-extra-slides');
                if (!holder) return;
                const first = document.querySelector('.hero-slide');
                let anchor = first;
                JSON.parse(holder.dataset.slides || '[]').forEach((s, i) => {
                    const el = document.createElement('div');
                    el.className = 'hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 pointer-events-none';
                    el.dataset.slideIndex = String(i + 1);
                    el.innerHTML = '<picture class="block h-full w-full"><source srcset="' + s.small + '" media="(max-width: 768px)" type="image/webp"><source srcset="' + s.large + '" type="image/webp"><img src="' + s.fallback + '" alt="" width="1376" height="768" class="h-full w-full object-cover object-center" decoding="async"></picture>';
                    el.querySelector('img').alt = s.alt;
                    anchor.after(el);
                    anchor = el;
                });
                holder.remove();
                slides = document.querySelectorAll('.hero-slide');
                ready = slides.length > 1;
                startTimer();
            }

            const container = document.getElementById('hero-slider-container');
            if (container) {
                container.addEventListener('mouseenter', stopTimer);
                container.addEventListener('mouseleave', startTimer);
            }

            const defer = () => setTimeout(loadRemainingSlides, 2500);
            if (document.readyState === 'complete') {
                defer();
            } else {
                window.addEventListener('load', defer, { once: true });
            }
        });
    </script>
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
                    <a href="{{ config('venyou.whatsapp_url', 'https://wa.me/6285936577552') }}" target="_blank"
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
