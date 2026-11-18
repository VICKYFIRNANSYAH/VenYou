@extends('layouts.app')

@section('title', 'VenYou - Sewa Lapangan Futsal, Badminton & Basket Online')

@section('content')
    {{-- Hero Section --}}
    <section class="relative pt-2 pb-8">
        <div class="grid items-center gap-10 lg:grid-cols-12">
            {{-- Kiri: Copywriting & CTA Nyata --}}
            <div class="lg:col-span-6 space-y-5 reveal-on-scroll">
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 border border-emerald-200/60 px-3.5 py-1 text-xs font-semibold text-emerald-800">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Jadwal Lapangan Live &amp; Terverifikasi</span>
                </div>

                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.25rem] font-black leading-[1.12] text-ink tracking-tight">
                    Sewa lapangan olahraga,
                    <span class="block text-brand">gak pake ribet chat admin.</span>
                </h1>

                <p class="text-muted text-base leading-relaxed max-w-lg">
                    Cek slot kosong secara real-time di venue terdekat kotamu, kunci jam main tanpa takut dobel booking, dan bayar instan via QRIS.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="#katalog"
                       class="inline-flex items-center gap-2.5 rounded-xl bg-brand px-6 py-3.5 text-sm font-bold text-brand-ink shadow-float hover:bg-brand-hover hover:-translate-y-0.5 transition-all">
                        <span>Cari Jadwal Lapangan</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>

                    <a href="#faq"
                       class="inline-flex items-center gap-2 rounded-xl border border-line bg-surface px-5 py-3.5 text-sm font-semibold text-ink hover:bg-canvas transition-colors">
                        <span>Cara Booking &amp; FAQ</span>
                    </a>
                </div>

                {{-- Micro Trust Indicators --}}
                <div class="pt-3 flex flex-wrap items-center gap-6 text-xs text-muted">
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>Jadwal Anti Dobel</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>Tiket Digital Instan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>QRIS Semua Bank &amp; E-Wallet</span>
                    </div>
                </div>
            </div>

            {{-- Kanan: Foto Arena Realistis --}}
            <div class="lg:col-span-6 relative reveal-on-scroll reveal-right" style="transition-delay: 150ms;">
                <div class="relative h-72 sm:h-[26rem] w-full overflow-hidden rounded-3xl border border-line shadow-soft bg-slate-200">
                    <img src="{{ asset('images/hero-arena.jpg') }}"
                         alt="Kompleks Lapangan Olahraga VenYou"
                         class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/50 via-transparent to-transparent"></div>
                </div>

                {{-- Floating Pill Kiri Bawah --}}
                <div class="hidden sm:flex absolute bottom-6 left-6 z-20 items-center gap-3 rounded-2xl bg-surface/95 backdrop-blur p-3.5 shadow-float border border-line">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                    <div class="leading-tight text-left pr-2">
                        <p class="text-xs font-bold text-ink">Buka Setiap Hari</p>
                        <p class="text-[11px] text-muted">06:00 &mdash; 24:00 WIB</p>
                    </div>
                </div>

                {{-- Floating Card Kanan Atas --}}
                <div class="hidden sm:block absolute top-6 right-6 z-20 rounded-2xl bg-surface/95 backdrop-blur p-3.5 shadow-soft border border-line w-44">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-ink">Metode Bayar</span>
                        <span class="rounded bg-emerald-100 px-1.5 py-0.5 text-[9px] font-bold text-emerald-800">Instan</span>
                    </div>
                    <p class="mt-1.5 text-[11px] text-muted leading-snug">QRIS, BCA, Mandiri, GoPay, OVO, ShopeePay</p>
                </div>
            </div>
        </div>

        {{-- Search Bar Fungsional --}}
        <form action="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}" method="GET"
              class="relative z-20 mx-auto mt-6 max-w-5xl rounded-2xl bg-surface p-3 sm:px-6 sm:py-4 shadow-float border border-line reveal-on-scroll"
              style="transition-delay: 200ms;">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-12 lg:items-center">
                {{-- Input Kota / Lokasi --}}
                <div class="lg:col-span-4 flex items-center gap-3 lg:border-r lg:border-line lg:pr-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-brand">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-muted">Kota / Daerah</label>
                        <input type="text" name="q" placeholder="Contoh: Surabaya, Tebet, Malang..."
                               class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-semibold text-ink placeholder:text-muted/60 focus:outline-none focus:ring-0">
                    </div>
                </div>

                {{-- Input Tanggal --}}
                <div class="lg:col-span-3 flex items-center gap-3 lg:border-r lg:border-line lg:pr-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-brand">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-muted">Tanggal Main</label>
                        <input type="date" name="date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                               class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-semibold text-ink focus:outline-none focus:ring-0">
                    </div>
                </div>

                {{-- Input Cabang Olahraga --}}
                <div class="lg:col-span-3 flex items-center gap-3 lg:border-r lg:border-line lg:pr-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-brand">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-muted">Cabang Olahraga</label>
                        <select name="sport"
                                class="mt-0.5 w-full border-0 bg-transparent p-0 text-sm font-semibold text-ink focus:outline-none focus:ring-0 cursor-pointer">
                            <option value="">Semua Lapangan</option>
                            <option value="futsal">Futsal (Sintetis &amp; Vinyl)</option>
                            <option value="badminton">Badminton (Karpet Vinyl)</option>
                            <option value="basket">Basket (Kayu &amp; Semen)</option>
                            <option value="mini-soccer">Mini Soccer (Rumput FIFA)</option>
                        </select>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <div class="lg:col-span-2 flex justify-end">
                    <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand px-5 py-3 text-sm font-bold text-brand-ink hover:bg-brand-hover hover:scale-[1.02] transition-all shadow-sm">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                        </svg>
                        <span>Cari Slot</span>
                    </button>
                </div>
            </div>
        </form>

        {{-- Quick Filter Chips --}}
        <div class="mt-5 flex flex-wrap items-center justify-center gap-2 reveal-on-scroll" style="transition-delay: 260ms;">
            <span class="text-xs font-semibold text-muted mr-1">Filter Cepat:</span>
            <a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}"
               class="rounded-lg bg-ink text-white px-3.5 py-1.5 text-xs font-semibold shadow-sm transition-all hover:bg-slate-800">
                Semua Lapangan
            </a>
            <a href="{{ Route::has('venues.index') ? route('venues.index', ['sport' => 'futsal']) : '#katalog' }}"
               class="rounded-lg bg-surface border border-line px-3.5 py-1.5 text-xs font-medium text-ink transition-all hover:border-brand hover:text-brand hover:bg-brand-soft">
                Futsal
            </a>
            <a href="{{ Route::has('venues.index') ? route('venues.index', ['sport' => 'badminton']) : '#katalog' }}"
               class="rounded-lg bg-surface border border-line px-3.5 py-1.5 text-xs font-medium text-ink transition-all hover:border-brand hover:text-brand hover:bg-brand-soft">
                Badminton
            </a>
            <a href="{{ Route::has('venues.index') ? route('venues.index', ['sport' => 'basket']) : '#katalog' }}"
               class="rounded-lg bg-surface border border-line px-3.5 py-1.5 text-xs font-medium text-ink transition-all hover:border-brand hover:text-brand hover:bg-brand-soft">
                Basket
            </a>
            <a href="{{ Route::has('venues.index') ? route('venues.index', ['sport' => 'mini-soccer']) : '#katalog' }}"
               class="rounded-lg bg-surface border border-line px-3.5 py-1.5 text-xs font-medium text-ink transition-all hover:border-brand hover:text-brand hover:bg-brand-soft">
                Mini Soccer
            </a>
        </div>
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
                    'badge_color' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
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
                    'badge_color' => 'bg-blue-50 text-blue-700 border-blue-200',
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
                    'badge_color' => 'bg-amber-50 text-amber-700 border-amber-200',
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
                    'badge_color' => 'bg-purple-50 text-purple-700 border-purple-200',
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
                    <div class="relative h-48 w-full overflow-hidden bg-slate-800">
                        <img src="{{ asset($venue['image']) }}"
                             alt="{{ $venue['name'] }}"
                             class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>

                        <div class="absolute top-3 left-3 flex items-center gap-1.5">
                            <span class="rounded-lg bg-black/60 backdrop-blur px-2.5 py-1 text-[11px] font-bold text-white">
                                {{ $venue['sport'] }}
                            </span>
                        </div>

                        <div class="absolute top-3 right-3">
                            <span class="inline-flex items-center gap-1 rounded-lg bg-white/95 backdrop-blur px-2 py-0.5 text-xs font-bold text-ink shadow-sm">
                                <span class="text-amber-500">&#9733;</span> {{ $venue['rating'] }}
                                <span class="text-[10px] text-muted font-normal">({{ $venue['reviews'] }})</span>
                            </span>
                        </div>

                        <div class="absolute bottom-3 left-3">
                            <span class="inline-block rounded-md border px-2 py-0.5 text-[10px] font-bold {{ $venue['badge_color'] }} bg-white/95">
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
                            <p class="text-xs font-medium text-slate-500 mt-0.5 line-clamp-1">{{ $venue['type'] }}</p>

                            <p class="mt-2 text-xs text-muted flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span class="truncate">{{ $venue['location'] }}</span>
                            </p>

                            {{-- Chips Fasilitas --}}
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($venue['facilities'] as $fac)
                                    <span class="text-[10px] bg-canvas text-slate-600 px-2 py-0.5 rounded border border-line">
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
                               class="rounded-xl bg-brand px-3.5 py-2 text-xs font-bold text-white shadow-sm hover:bg-brand-hover transition-colors">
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
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-700 font-display font-extrabold text-base">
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
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 font-display font-extrabold text-base">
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
        <div class="rounded-3xl bg-slate-900 border border-slate-800 p-8 sm:p-12 text-white shadow-float relative overflow-hidden">
            <div class="relative z-10 max-w-2xl space-y-4">
                <span class="inline-block rounded-lg bg-brand/20 border border-brand/40 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-blue-300">
                    Kemitraan Pemilik Lapangan
                </span>
                <h2 class="text-2xl sm:text-3xl font-display font-black leading-tight">
                    Punya Lapangan Futsal, Badminton, atau Mini Soccer?
                </h2>
                <p class="text-sm text-slate-300 leading-relaxed max-w-xl">
                    Tinggalkan pencatatan manual di buku tulis yang rawan dobel booking. Hubungkan venue Anda ke sistem reservasi otomatis VenYou dan jangkau ribuan pemain aktif di kotamu.
                </p>
                <div class="pt-3 flex flex-wrap items-center gap-4">
                    <a href="https://wa.me/" target="_blank"
                       class="inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-3.5 text-xs sm:text-sm font-bold text-white shadow-soft hover:bg-brand-hover transition-colors">
                        <span>Konsultasi Kemitraan via WhatsApp</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="#katalog"
                       class="rounded-xl border border-slate-700 bg-slate-800/60 px-5 py-3.5 text-xs sm:text-sm font-semibold text-slate-200 hover:bg-slate-800 transition-colors">
                        Lihat Contoh Tampilan Venue
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
