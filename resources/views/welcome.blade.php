@extends('layouts.app')

@section('title', 'VenYou - Temukan & Booking Lapangan Terbaik')

{{-- Hero full-bleed: foto organik menempel ke tepi atas & kanan layar dan tembus ke belakang navbar --}}
@section('hero')
    <section class="relative pb-10 pt-[6.5rem] lg:pb-14 lg:pt-32">
        {{-- Bentuk organik (clip-path SVG, skala otomatis mengikuti ukuran kontainer): sisi kiri melengkung seperti ombak --}}
        <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
            <defs>
                <clipPath id="hero-blob" clipPathUnits="objectBoundingBox">
                    <path d="M0.30,0 L0.95,0 Q1,0 1,0.06 L1,0.46 C0.97,0.58 0.90,0.68 0.78,0.76 C0.62,0.87 0.44,0.94 0.28,0.88 C0.10,0.82 0,0.62 0,0.42 C0,0.20 0.12,0.04 0.30,0 Z" />
                </clipPath>
            </defs>
        </svg>

        {{-- Teks & CTA --}}
        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:min-h-[28rem] lg:grid-cols-12">
            {{-- Kiri: Copywriting & CTA --}}
            <div class="lg:col-span-5 space-y-5">
                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.4rem] font-black leading-[1.08] text-ink tracking-tight">
                    Lapangan terbaik
                    <span class="block text-brand">untuk mainmu.</span>
                </h1>

                <p class="text-muted text-base leading-relaxed max-w-md">
                    Temukan venue futsal, badminton, hingga basket terdekat, cek jadwal kosong secara langsung, dan booking tanpa antre.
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
                           class="text-sm font-semibold text-ink hover:text-brand transition-colors">
                            Daftar Akun &rarr;
                        </a>
                    @endguest
                </div>
            </div>
            </div>
        </div>

        {{-- Foto: desktop = kanvas penuh di kanan (mulai dari tepi atas layar); mobile = di bawah teks --}}
        <div class="relative z-0 mx-4 mt-10 h-80 sm:mx-6 sm:h-[26rem] lg:absolute lg:inset-y-auto lg:bottom-20 lg:right-0 lg:top-0 lg:mx-0 lg:mt-0 lg:h-auto lg:w-[58%]">
            {{-- Bayangan bentuk (lapisan tipis di belakang foto) --}}
            <div class="absolute -left-5 top-5 h-full w-full bg-brand/10 lg:top-8" style="clip-path: url(#hero-blob)"></div>

            <div class="relative h-full w-full overflow-hidden bg-line" style="clip-path: url(#hero-blob)">
                {{-- Ganti src dengan gambar dinamis kapan saja; bentuk mengikuti kontainer --}}
                <img src="{{ asset('images/hero-arena.jpg') }}"
                     alt="Kompleks Venue Olahraga VenYou"
                     class="h-full w-full object-cover">
                <div class="absolute inset-0 bg-linear-to-t from-brand-950/35 via-transparent to-transparent"></div>
            </div>

                {{-- Floating Badge Kiri Bawah Hero --}}
                <a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}"
                   aria-label="Lihat Katalog Lapangan"
                   class="hidden sm:flex absolute left-[2%] top-[58%] z-20 h-16 w-16 items-center justify-center rounded-full bg-surface shadow-float border border-line text-brand hover:scale-105 transition-transform">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z" />
                    </svg>
                </a>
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
                            <option value="mini-soccer">Mini Soccer</option>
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
@endsection

@section('content')
    {{-- Lower Showcase: Promo + Stats & Venue Populer --}}
    <section id="katalog" class="mt-8 grid gap-6 lg:grid-cols-12">
        {{-- Kiri: Promo Card + Stats --}}
        <div class="lg:col-span-4 flex flex-col gap-5">
            <div class="relative overflow-hidden rounded-2xl bg-linear-to-r from-[#1D63ED] via-[#1552CC] to-[#0E43B3] p-6 text-white shadow-soft flex flex-col justify-between min-h-[195px]">
                <img src="{{ asset('images/venue-futsal.jpg') }}"
                     alt="Lapangan Futsal"
                     class="absolute inset-y-0 right-0 h-full w-1/2 object-cover opacity-35 mix-blend-luminosity">
                <div class="absolute inset-0 bg-linear-to-r from-[#1D63ED] via-[#1D63ED]/90 to-transparent"></div>

                <div class="relative z-10 max-w-[14rem]">
                    <h2 class="text-xl font-bold leading-snug">
                        Jadwal Langsung &amp; Tiket Otomatis
                    </h2>
                    <p class="mt-1 text-xs text-white/80">
                        Pilih jam main, upload bukti bayar, dan tunjukkan kode booking saat tiba.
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
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-bold text-ink">Rating Tertinggi per Jenis Lapangan</h2>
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
                       class="group relative h-60 overflow-hidden rounded-2xl shadow-soft flex flex-col justify-between p-4 text-white bg-slate-800 transition duration-base ease-smooth hover:border-brand/40 hover:shadow-float">
                        <img src="{{ $venueImage }}"
                             alt="{{ $venue->name }}"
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
                <h3 class="font-display font-bold text-base text-ink">Bayar Instan via QRIS</h3>
                <p class="text-xs text-muted leading-relaxed">
                    Scan QRIS dengan aplikasi bank atau e-wallet apa saja (BCA, Mandiri, GoPay, Dana). Slot langsung otomatis terkunci.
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
                    Saat tiba di venue, cukup tunjukkan kode booking di layar ponsel ke penjaga lapangan. Lapangan siap digunakan!
                </p>
            </div>
        </div>
    </section>

    {{-- Section: FAQ / Tanya Jawab Nyata --}}
    <section id="faq" class="mt-20 pt-6">
        <div class="text-center max-w-2xl mx-auto space-y-2 reveal-on-scroll">
            <h2 class="text-2xl sm:text-3xl font-display font-extrabold text-ink tracking-tight">
                Pertanyaan yang Sering Diajukan
            </h2>
            <p class="text-sm text-muted">
                Hal-hal penting yang biasa ditanyakan pemain sebelum menyewa lapangan di VenYou.
            </p>
        </div>

        <div class="mt-10 max-w-3xl mx-auto space-y-3">
            {{-- FAQ 1 --}}
            <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40 reveal-on-scroll" open>
                <summary class="flex items-center justify-between font-display font-bold text-sm text-ink list-none">
                    <span>Apakah jadwal yang tertera di website benar-benar akurat?</span>
                    <span class="transition group-open:rotate-180 text-muted">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <p class="mt-3 text-xs text-muted leading-relaxed">
                    Ya, akurat 100%. Kalender VenYou terhubung langsung dengan sistem reservasi pengelola lapangan secara real-time. Begitu Anda melakukan pembayaran, jam tersebut langsung terkunci sehingga tidak bisa dibooking oleh orang lain.
                </p>
            </details>

            {{-- FAQ 2 --}}
            <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40 reveal-on-scroll" style="transition-delay: 100ms;">
                <summary class="flex items-center justify-between font-display font-bold text-sm text-ink list-none">
                    <span>Bagaimana jika lapangan outdoor terkena hujan lebat?</span>
                    <span class="transition group-open:rotate-180 text-muted">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <p class="mt-3 text-xs text-muted leading-relaxed">
                    Untuk venue outdoor (seperti mini soccer atau lapangan semen), mitra venue VenYou memiliki kebijakan reschedule (penjadwalan ulang) tanpa potongan biaya jika pertandingan tertunda akibat cuaca ekstrem.
                </p>
            </details>

            {{-- FAQ 3 --}}
            <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40 reveal-on-scroll" style="transition-delay: 200ms;">
                <summary class="flex items-center justify-between font-display font-bold text-sm text-ink list-none">
                    <span>Berapa menit sebelum waktu main saya harus tiba di venue?</span>
                    <span class="transition group-open:rotate-180 text-muted">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <p class="mt-3 text-xs text-muted leading-relaxed">
                    Kami menyarankan Anda dan tim tiba 15 menit sebelum kickoff untuk melakukan check-in e-tiket, ganti pakaian/sepatu, dan pemanasan agar waktu sewa lapangan Anda termanfaatkan penuh.
                </p>
            </details>

            {{-- FAQ 4 --}}
            <details class="group rounded-2xl bg-surface border border-line p-5 shadow-soft cursor-pointer transition-colors hover:border-brand/40 reveal-on-scroll" style="transition-delay: 300ms;">
                <summary class="flex items-center justify-between font-display font-bold text-sm text-ink list-none">
                    <span>Saya pemilik lapangan olahraga, bagaimana cara bergabung jadi mitra?</span>
                    <span class="transition group-open:rotate-180 text-muted">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </summary>
                <p class="mt-3 text-xs text-muted leading-relaxed">
                    Sangat mudah! Anda cukup menekan tombol "Daftar Jadi Mitra Venue" di bawah, atau langsung menghubungi tim kemitraan kami melalui WhatsApp untuk setup jadwal lapangan secara gratis.
                </p>
            </details>
        </div>
    </section>

    {{-- Section: Mitra Venue (Tone Profesional & Solutif) --}}
    <section id="gabung-mitra" class="mt-20 reveal-on-scroll reveal-scale">
        <div class="rounded-3xl bg-brand-950 border border-white/10 p-8 sm:p-12 text-white shadow-float relative overflow-hidden">
            <div class="relative z-10 max-w-2xl space-y-4">
                <h2 class="text-2xl sm:text-3xl font-display font-black leading-tight">
                    Punya Lapangan Futsal, Badminton, atau Mini Soccer?
                </h2>
                <p class="text-sm text-white/80 leading-relaxed max-w-xl">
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
