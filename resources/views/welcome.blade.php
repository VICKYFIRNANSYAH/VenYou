@extends('layouts.app')

@section('title', 'VenYou - Temukan & Booking Lapangan Terbaik')

@section('content')
    {{-- Hero Section --}}
    <section class="relative pt-2 pb-10">
        <div class="grid items-center gap-10 lg:grid-cols-12">
            {{-- Kiri: Copywriting & CTA --}}
            <div class="lg:col-span-5 space-y-5">
                <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-brand">
                    <span>Explore. Book. Play.</span>
                    <span class="h-px w-10 border-t border-dashed border-brand/60"></span>
                </div>

                <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.4rem] font-bold leading-[1.08] text-ink">
                    Lapangan terbaik
                    <span class="block italic font-semibold text-brand">untuk mainmu.</span>
                </h1>

                <p class="text-muted text-base leading-relaxed max-w-md">
                    Temukan venue futsal, badminton, hingga basket terdekat, cek jadwal kosong secara langsung, dan booking tanpa antre.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}"
                       class="inline-flex items-center gap-3 rounded-full bg-brand pl-6 pr-2.5 py-2.5 text-sm font-semibold text-brand-ink shadow-float hover:bg-brand-hover transition-colors">
                        <span>Mulai Booking</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-brand">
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

            {{-- Kanan: Organic Rounded Photo Showcase --}}
            <div class="lg:col-span-7 relative">
                <div class="relative h-72 sm:h-[25rem] w-full overflow-hidden rounded-[2rem] rounded-tl-[7rem] border border-line shadow-soft bg-slate-200">
                    <img src="{{ asset('images/hero-arena.jpg') }}"
                         alt="Kompleks Venue Olahraga VenYou"
                         class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-linear-to-t from-slate-900/35 via-transparent to-transparent"></div>
                </div>

                {{-- Floating Badge Kiri Bawah Hero --}}
                <a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}"
                   aria-label="Lihat Katalog Lapangan"
                   class="hidden sm:flex absolute bottom-10 -left-4 z-20 h-16 w-16 items-center justify-center rounded-full bg-surface shadow-float border border-line text-brand hover:scale-105 transition-transform">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z" />
                    </svg>
                </a>

                {{-- Floating Card Kanan Atas --}}
                <div class="hidden sm:block absolute top-6 right-6 z-20 rounded-2xl bg-surface/95 backdrop-blur p-4 shadow-soft border border-line w-44">
                    <div class="flex items-center justify-between">
                        <div class="flex -space-x-2">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-[10px] font-bold text-brand ring-2 ring-white">AR</span>
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700 ring-2 ring-white">DM</span>
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-amber-100 text-[10px] font-bold text-amber-700 ring-2 ring-white">FA</span>
                        </div>
                        <span class="rounded-full bg-brand px-2 py-0.5 text-[10px] font-bold text-brand-ink">2.4K+</span>
                    </div>
                    <p class="mt-2.5 text-xs font-semibold text-ink">Pemain Aktif</p>
                    <p class="text-[11px] text-muted">Booking bulan ini</p>
                </div>
            </div>
        </div>

        {{-- Floating Search Bar --}}
        <form action="{{ Route::has('venues.index') ? route('venues.index') : '#' }}" method="GET"
              class="relative z-20 mx-auto -mt-6 lg:-mt-10 max-w-5xl rounded-2xl lg:rounded-full bg-surface p-3 sm:px-6 sm:py-3.5 shadow-float border border-line">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-4 flex items-center gap-3 lg:border-r lg:border-line lg:pr-4">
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
                        <input type="date" name="date"
                               class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-medium text-ink focus:outline-none focus:ring-0">
                    </div>
                </div>

                <div class="lg:col-span-4 flex items-center gap-3">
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
    </section>

    {{-- Katalog Rekomendasi Venue Populer --}}
    <section id="katalog" class="mt-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6 reveal-on-scroll">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand">Venue Unggulan</span>
                <h2 class="text-2xl sm:text-3xl font-display font-extrabold text-ink tracking-tight">
                    Paling Sering Dibooking Minggu Ini
                </h2>
                <p class="text-xs sm:text-sm text-muted mt-1">Lapangan berkualitas dengan ulasan terbaik dari komunitas olahraga lokal.</p>
            </div>
            <a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-brand hover:text-brand-hover">
                <span>Lihat Semua Venue</span>
                <span>&rarr;</span>
            </a>
        </div>

        @php
            $venues = [
                [
                    'name' => 'Champion Futsal Arena',
                    'sport' => 'Futsal',
                    'type' => 'Rumput Sintetis Monofilament',
                    'location' => 'Kebon Jeruk, Jakarta Barat',
                    'price' => 'Rp 140.000',
                    'rating' => '4.9',
                    'reviews' => 142,
                    'badge' => 'Sisa 3 Slot Malam',
                    'badge_color' => 'text-success border-status-completed/30',
                    'facilities' => ['Parkir Luas', 'Kamar Mandi', 'Kantin'],
                    'image' => 'images/venue-futsal.jpg'
                ],
                [
                    'name' => 'Smash Point Badminton Hall',
                    'sport' => 'Badminton',
                    'type' => '6 Lapangan Karpet Vinyl BWF',
                    'location' => 'Mulyorejo, Surabaya',
                    'price' => 'Rp 55.000',
                    'rating' => '4.8',
                    'reviews' => 98,
                    'badge' => 'Tersedia Sore Ini',
                    'badge_color' => 'text-brand border-brand/25',
                    'facilities' => ['Sewa Raket', 'Sirkulasi Dingin', 'Musholla'],
                    'image' => 'images/venue-badminton.jpg'
                ],
                [
                    'name' => 'The Court Basket & Fitness',
                    'sport' => 'Basket',
                    'type' => 'Lantai Kayu Parquet Standar FIBA',
                    'location' => 'Antapani, Bandung',
                    'price' => 'Rp 160.000',
                    'rating' => '4.9',
                    'reviews' => 210,
                    'badge' => 'Sisa 1 Slot Jam 19:00',
                    'badge_color' => 'text-warning border-status-checked/30',
                    'facilities' => ['Lampu LED', 'Kamar Mandi', 'Akses Mobil'],
                    'image' => 'images/venue-basket.jpg'
                ],
                [
                    'name' => 'Galaxy Mini Soccer Park',
                    'sport' => 'Mini Soccer',
                    'type' => 'Rumput Standar FIFA + Kamera Tribun',
                    'location' => 'Lowokwaru, Malang',
                    'price' => 'Rp 280.000',
                    'rating' => '4.9',
                    'reviews' => 320,
                    'badge' => 'Favorit Komunitas',
                    'badge_color' => 'text-chart-4 border-chart-4/30',
                    'facilities' => ['Kamera Tribun', 'Kafe Tribun', 'Ruang Ganti'],
                    'image' => 'images/venue-minisoccer.jpg'
                ],
            ];
        @endphp

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($venues as $venue)
                <div class="group flex flex-col rounded-2xl bg-surface border border-line shadow-soft overflow-hidden hover:shadow-xl hover:border-brand/40 transition-all reveal-on-scroll"
                     style="transition-delay: {{ $loop->index * 100 + 100 }}ms;">
                    {{-- Foto Venue & Badge --}}
                    <div class="relative h-48 w-full overflow-hidden bg-brand-950">
                        <img src="{{ asset($venue['image']) }}"
                             alt="{{ $venue['name'] }}"
                             class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-linear-to-t from-brand-950/70 via-transparent to-transparent"></div>

                        <div class="absolute top-3 left-3 flex items-center gap-1.5">
                            <span class="rounded-lg bg-black/60 backdrop-blur px-2.5 py-1 text-[11px] font-bold text-white">
                                {{ $venue['sport'] }}
                            </span>
                        </div>

                        <div class="absolute top-3 right-3">
                            <span class="inline-flex items-center gap-1 rounded-lg bg-surface/95 backdrop-blur px-2 py-0.5 text-xs font-bold text-ink shadow-xs">
                                <span class="text-status-checked">&#9733;</span> {{ $venue['rating'] }}
                                <span class="text-[10px] text-muted font-normal">({{ $venue['reviews'] }})</span>
                            </span>
                        </div>

                        <div class="absolute bottom-3 left-3">
                            <span class="inline-block rounded-md border px-2 py-0.5 text-[10px] font-bold {{ $venue['badge_color'] }} bg-surface/95">
                                {{ $venue['badge'] }}
                            </span>
                        </div>
                    </div>

                    {{-- Informasi Venue --}}
                    <div class="flex-1 p-5 flex flex-col justify-between space-y-4">
                        <div>
                            <h3 class="font-display font-bold text-base text-ink group-hover:text-brand transition-colors line-clamp-1">
                                {{ $venue['name'] }}
                            </h3>
                            <p class="text-xs font-medium text-muted mt-0.5 line-clamp-1">{{ $venue['type'] }}</p>

                            <p class="mt-2 text-xs text-muted flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 shrink-0 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span class="truncate">{{ $venue['location'] }}</span>
                            </p>

                            {{-- Chips Fasilitas --}}
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($venue['facilities'] as $fac)
                                    <span class="text-[10px] bg-canvas text-muted px-2 py-0.5 rounded border border-line">
                                        {{ $fac }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Footer Kartu: Harga & Tombol --}}
                        <div class="pt-3 border-t border-line/70 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] text-muted font-medium">Mulai dari</p>
                                <p class="text-sm font-extrabold text-brand font-display">{{ $venue['price'] }}<span class="text-[11px] font-normal text-muted">/jam</span></p>
                            </div>
                            <a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}"
                               class="rounded-xl bg-brand px-3.5 py-2 text-xs font-bold text-white shadow-xs hover:bg-brand-hover transition-colors">
                                Cek Jadwal &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Section: Cara Booking Praktis (Tanpa Teori Berbelit) --}}
    <section id="cara-booking" class="mt-20 pt-6">
        <div class="text-center max-w-2xl mx-auto space-y-2 reveal-on-scroll">
            <span class="text-xs font-bold uppercase tracking-wider text-brand">Alur Pemesanan</span>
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
            <span class="text-xs font-bold uppercase tracking-wider text-brand">Pusat Informasi</span>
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
                <span class="inline-block rounded-lg bg-brand/20 border border-brand/40 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-brand-accent">
                    Kemitraan Pemilik Lapangan
                </span>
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
