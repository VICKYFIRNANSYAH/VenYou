@extends('layouts.app')

@section('title', 'VenYou - Temukan & Booking Lapangan Terbaik')

{{-- Hero full-bleed: Backdrop imersif model Pomaii dengan smooth crossfade & soft organic framing --}}
@section('hero')
    <section class="relative overflow-hidden pt-[5.5rem] lg:pt-[6.5rem] pb-12 lg:pb-16" id="hero-slider-container">
        {{-- 1. Background Slider Images with Smooth Crossfade --}}
        <div class="absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
            @php
                $slides = [
                    [
                        'webp' => asset('images/hero-soccer-sunny.webp'),
                        'image' => asset('images/hero-soccer-sunny.jpg'),
                        'alt' => 'Lapangan Mini Soccer Berumput Asri di Bawah Sinar Matahari Pagi',
                    ],
                    [
                        'webp' => asset('images/hero-court-sunny.webp'),
                        'image' => asset('images/hero-court-sunny.jpg'),
                        'alt' => 'Lapangan Olahraga Outdoor Modern Bernuansa Biru dan Terakota Hangat',
                    ],
                    [
                        'webp' => asset('images/hero-badminton-sunny.webp'),
                        'image' => asset('images/hero-badminton-sunny.jpg'),
                        'alt' => 'Paviliun Lapangan Olahraga Indoor Tenang dengan Pencahayaan Alami',
                    ],
                ];
            @endphp

            @foreach ($slides as $idx => $s)
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $idx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}"
                     data-slide-index="{{ $idx }}">
                    <picture class="block h-full w-full">
                        <source srcset="{{ $s['webp'] }}" type="image/webp">
                        <img src="{{ $s['image'] }}"
                             alt="{{ $s['alt'] }}"
                             width="1376"
                             height="768"
                             class="h-full w-full object-cover object-center"
                             loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                             fetchpriority="{{ $idx === 0 ? 'high' : 'auto' }}"
                             decoding="async">
                    </picture>
                </div>
            @endforeach

            {{-- Overlay Gradasi Organik: Memastikan teks di kiri kontras tinggi, foto tetap bersinar megah --}}
            {{-- Lapisan 1: Gradasi horizontal lembut (Desktop: pekat di kiri, transparan di kanan) --}}
            <div class="absolute inset-0 bg-linear-to-r from-canvas via-canvas/92 to-transparent sm:to-transparent lg:via-canvas/85 lg:to-transparent"></div>

            {{-- Lapisan Transisi Bawah: Memudar halus ke warna background kanvas di bawahnya (tanpa potongan garis kaku) --}}
            <div class="absolute inset-x-0 bottom-0 h-64 sm:h-80 lg:h-96 pointer-events-none z-10"
                 style="background: linear-gradient(to top, rgb(var(--c-canvas)) 0%, rgb(var(--c-canvas)) 22%, rgb(var(--c-canvas) / 0.9) 48%, rgb(var(--c-canvas) / 0.4) 75%, transparent 100%);"></div>
            <div class="absolute inset-0 bg-linear-to-b from-canvas/60 via-transparent to-transparent sm:hidden pointer-events-none"></div>

            {{-- Lapisan 3: Organic decorative wave blur di sudut layar (gaya Pomaii) --}}
            <div class="absolute right-0 bottom-0 h-72 w-72 rounded-full bg-brand/10 blur-3xl pointer-events-none"></div>
            <div class="absolute left-0 top-20 h-60 w-60 rounded-full bg-brand/5 blur-2xl pointer-events-none"></div>
        </div>

        {{-- 2. Konten Utama Hero: Headline & CTA Bersih dan Elegan --}}
        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="pt-6 pb-10 lg:pt-10 lg:pb-14 max-w-2xl space-y-6">
                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.6rem] font-black leading-[1.08] text-ink tracking-tight">
                    Lapangan terbaik
                    <span class="block text-brand">untuk mainmu.</span>
                </h1>

                <p class="text-muted text-base sm:text-lg leading-relaxed max-w-xl">
                    Temukan venue futsal, badminton, hingga basket terdekat, cek jadwal kosong secara langsung, dan booking secara instan.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}"
                       class="inline-flex items-center gap-3 rounded-full bg-brand pl-6 pr-2.5 py-2.5 text-sm font-semibold text-brand-ink shadow-float hover:bg-brand-hover transition-colors">
                        <span>Mulai Booking</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-surface text-brand">
                            &rarr;
                        </span>
                    </a>

                    @guest
                        <a href="{{ Route::has('register') ? route('register') : '#' }}"
                           class="inline-flex items-center gap-1.5 rounded-full bg-surface/85 backdrop-blur-md px-5 py-2.5 text-sm font-semibold text-ink hover:text-brand border border-line/80 shadow-xs transition-colors">
                            <span>Daftar Akun</span>
                            <span>&rarr;</span>
                        </a>
                    @endguest
                </div>
            </div>
        </div>

        {{-- Kolom pencarian melayang --}}
        <div class="relative z-20 mx-auto mt-0 max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Floating Search Bar --}}
        <form action="{{ Route::has('venues.index') ? route('venues.index') : '#' }}" method="GET"
              class="relative mx-auto -mt-6 lg:mt-6 max-w-5xl rounded-2xl lg:rounded-full bg-surface p-3 sm:px-6 sm:py-3.5 shadow-float border border-line">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-3 flex items-center gap-3 lg:border-r lg:border-line lg:pr-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-soft text-brand">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <label class="block text-[11px] font-semibold text-muted">Lokasi / Nama Venue</label>
                        <input type="text" name="q" placeholder="Cari venue atau kota..."
                               class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-medium text-ink placeholder:text-muted/70 focus:outline-none focus:ring-0">
                    </div>
                </div>

                <div class="lg:col-span-3 flex items-center gap-3 lg:border-r lg:border-line lg:pr-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-soft text-brand">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <label class="block text-[11px] font-semibold text-muted">Tanggal Main</label>
                        <input type="date" name="date" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}" max="{{ now()->addDays(max(1, (int) config('venyou.booking_window_days', 7)) - 1)->toDateString() }}"
                               class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-medium text-ink focus:outline-none focus:ring-0">
                    </div>
                </div>

                <div class="lg:col-span-3 flex items-center gap-3 lg:border-r lg:border-line lg:pr-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-soft text-brand">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <label class="block text-[11px] font-semibold text-muted">Cabang Olahraga</label>
                        <select name="sport"
                                class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-medium text-ink focus:outline-none focus:ring-0">
                            <option value="">Semua Olahraga</option>
                            <option value="futsal">Futsal</option>
                            <option value="badminton">Badminton</option>
                            <option value="basket">Basket</option>
                        </select>
                    </div>
                </div>

                <div class="lg:col-span-2 flex items-center gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-soft text-brand">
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
                            class="flex h-11 w-full lg:w-11 items-center justify-center rounded-full bg-brand text-brand-ink hover:bg-brand-hover transition-colors shadow-soft">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                        </svg>
                    </button>
                </div>
            </div>
        </form>
        </div>
    </section>

    {{-- Script Timer Crossfade Otomatis Hero (Tanpa Tombol/Pill Berantakan) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const slides = document.querySelectorAll('.hero-slide');
            if (slides.length <= 1) return;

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

            function startTimer() {
                if (!slideInterval) {
                    slideInterval = setInterval(nextSlide, 5000);
                }
            }

            function stopTimer() {
                if (slideInterval) {
                    clearInterval(slideInterval);
                    slideInterval = null;
                }
            }

            const container = document.getElementById('hero-slider-container');
            if (container) {
                container.addEventListener('mouseenter', stopTimer);
                container.addEventListener('mouseleave', startTimer);
            }

            startTimer();
        });
    </script>
@endsection

@section('content')
    {{-- Lower Showcase: Promo + Stats & Venue Populer --}}
    <section id="katalog" class="mt-8 grid gap-6 lg:grid-cols-12">
        {{-- Kiri: Promo Card + Stats --}}
        <div class="lg:col-span-4 flex flex-col gap-5 reveal-on-scroll">
            <div class="relative overflow-hidden rounded-2xl bg-linear-to-r from-[#1D63ED] via-[#1552CC] to-[#0E43B3] p-6 text-white shadow-soft flex flex-col justify-between min-h-[195px]">
                <picture class="absolute inset-y-0 right-0 h-full w-1/2 opacity-35 mix-blend-luminosity">
                    <source srcset="{{ asset('images/venue-futsal.webp') }}" type="image/webp">
                    <img src="{{ asset('images/venue-futsal.jpg') }}"
                         alt="Lapangan Futsal"
                         loading="lazy"
                         decoding="async"
                         class="h-full w-full object-cover">
                </picture>
                <div class="absolute inset-0 bg-linear-to-r from-[#1D63ED] via-[#1D63ED]/90 to-transparent"></div>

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
                       class="inline-flex items-center gap-2 rounded-full bg-surface px-4 py-2 text-xs font-semibold text-brand hover:bg-brand-soft transition-colors">
                        <span>Jelajahi Venue</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3 rounded-2xl bg-surface p-4 border border-line shadow-soft text-center">
                <div>
                    <p class="text-lg font-bold text-ink">50+</p>
                    <p class="text-[11px] text-muted">Venue</p>
                </div>
                <div class="border-x border-line">
                    <p class="text-lg font-bold text-ink">120+</p>
                    <p class="text-[11px] text-muted">Lapangan</p>
                </div>
                <div>
                    <p class="text-lg font-bold text-ink">4.9</p>
                    <p class="text-[11px] text-muted">Rating</p>
                </div>
            </div>
        </div>

        {{-- Kanan: Venue Populer --}}
        <div class="lg:col-span-8">
            <div class="flex items-center justify-between mb-4 reveal-on-scroll">
                <div>
                    <h2 class="text-lg font-bold text-ink">Rating Tertinggi</h2>
                    <p class="text-xs text-muted">3 venue terbaik di setiap cabang olahraga</p>
                </div>
                <a href="{{ Route::has('venues.index') ? route('venues.index') : '#' }}"
                   class="text-xs font-semibold text-brand hover:text-brand-hover">
                    Lihat semua &gt;
                </a>
            </div>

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
                            'image_url' => asset('images/venue-futsal.jpg'),
                            'slug' => 'arena-futsal-pro-surabaya',
                        ],
                        (object) [
                            'name' => 'Smash Badminton Center',
                            'sport_label' => 'Badminton',
                            'sport' => 'badminton',
                            'rating' => 4.9,
                            'price_start' => 70000,
                            'image_url' => asset('images/venue-badminton.jpg'),
                            'slug' => 'smash-badminton-center-surabaya',
                        ],
                        (object) [
                            'name' => 'Hoops Basketball Arena',
                            'sport_label' => 'Basket',
                            'sport' => 'basket',
                            'rating' => 4.9,
                            'price_start' => 150000,
                            'image_url' => asset('images/venue-basket.jpg'),
                            'slug' => 'hoops-basketball-arena-surabaya',
                        ],
                    ]);
            @endphp

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($displayVenues as $venue)
                    @php
                        $targetUrl = Route::has('venues.show') && !empty($venue->slug)
                            ? route('venues.show', $venue->slug)
                            : (Route::has('venues.index') ? route('venues.index') : '#');
                        $venueImage = $venue->image_url ?? asset($venue->image ?? 'images/venue-futsal.jpg');
                        $sportName = $venue->sport_label ?? ucfirst($venue->sport ?? 'Olahraga');
                        $priceLabel = isset($venue->price_start) ? Format::rupiahCompact($venue->price_start) : 'Rp 100rb';
                    @endphp
                    <a href="{{ $targetUrl }}"
                       class="group relative h-60 overflow-hidden rounded-2xl shadow-soft flex flex-col justify-between p-4 text-white bg-slate-800 transition duration-base ease-smooth hover:border-brand/40 hover:shadow-float reveal-on-scroll"
                       style="transition-delay: {{ $loop->index * 120 }}ms;">
                        <img src="{{ $venueImage }}"
                             alt="{{ $venue->name }}"
                             loading="lazy"
                             decoding="async"
                             class="absolute inset-0 h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 bg-linear-to-t from-brand-950/85 via-brand-900/20 to-brand-950/25"></div>

                        <div class="relative z-10 flex items-center justify-between">
                            <span class="rounded-full bg-brand px-2.5 py-0.5 text-[10px] font-bold text-brand-ink shadow-xs">
                                {{ $sportName }}
                            </span>
                            <span class="rounded-full bg-surface px-2 py-0.5 text-[10px] font-bold text-ink shadow-xs">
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

    {{-- Section: Cara Booking Praktis (Tanpa Teori Berbelit) --}}
    <section id="cara-booking" class="mt-20 pt-6">
        <div class="text-center max-w-2xl mx-auto space-y-2 reveal-on-scroll">
            <h2 class="text-2xl sm:text-3xl font-display font-extrabold text-ink tracking-tight">
                3 Langkah Praktis Booking Lapangan
            </h2>
            <p class="text-sm text-muted">
                Semua dilakukan langsung di layar ponsel Anda tanpa menunggu balasan chat pengelola.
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
                    Lihat foto asli fasilitas lapangan, ulasan pemain, dan pilih jam main yang statusnya masih hijau (kosong).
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
                    Saat tiba di venue, cukup tunjukkan kode booking atau scan QR tiket di layar ponsel ke pengelola. Lapangan siap digunakan!
                </p>
            </div>
        </div>
    </section>

    {{-- Teaser FAQ / Pusat Bantuan --}}
    <section class="mt-20 reveal-on-scroll">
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
               class="btn btn-secondary rounded-full px-6 py-2.5 shrink-0 text-xs sm:text-sm font-semibold hover:border-brand/40 shadow-xs flex items-center gap-2">
                <span>Buka Halaman FAQ</span>
                <span>&rarr;</span>
            </a>
        </div>
    </section>
    {{-- Section: Mitra Venue (Tone Profesional & Solutif) --}}
    <section id="gabung-mitra" class="mt-20 reveal-on-scroll reveal-scale">
        <div class="rounded-3xl bg-brand-950 border border-white/10 p-8 sm:p-12 text-white shadow-float relative overflow-hidden">
            <div class="relative z-10 w-full space-y-4">
                <h2 class="text-2xl sm:text-3xl font-display font-black leading-tight">
                    Punya Lapangan Olahraga? Gabung Jadi Mitra VenYou
                </h2>
                <p class="text-sm text-white/80 leading-relaxed max-w-4xl">
                    Tinggalkan pencatatan manual di buku tulis yang rawan dobel booking. Hubungkan venue Anda ke sistem reservasi otomatis VenYou dan jangkau ribuan pemain aktif di kotamu.
                </p>
                <div class="pt-3 flex flex-wrap items-center gap-4">
                    <a href="https://wa.me/" target="_blank"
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
