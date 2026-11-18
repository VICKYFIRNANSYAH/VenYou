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
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/35 via-transparent to-transparent"></div>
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

    {{-- Lower Showcase: Promo + Stats & Venue Populer --}}
    <section id="katalog" class="mt-8 grid gap-6 lg:grid-cols-12">
        {{-- Kiri: Promo Card + Stats --}}
        <div class="lg:col-span-4 flex flex-col gap-5">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#1D63ED] via-[#1552CC] to-[#0E43B3] p-6 text-white shadow-soft flex flex-col justify-between min-h-[195px]">
                <img src="{{ asset('images/venue-futsal.jpg') }}"
                     alt="Lapangan Futsal"
                     class="absolute inset-y-0 right-0 h-full w-1/2 object-cover opacity-35 mix-blend-luminosity">
                <div class="absolute inset-0 bg-gradient-to-r from-[#1D63ED] via-[#1D63ED]/90 to-transparent"></div>

                <div class="relative z-10 max-w-[14rem]">
                    <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-[10px] font-bold uppercase tracking-wider">
                        Booking Tanpa Antre
                    </span>
                    <h2 class="mt-3 text-xl font-bold leading-snug">
                        Jadwal Langsung &amp; Tiket Otomatis
                    </h2>
                    <p class="mt-1 text-xs text-blue-100">
                        Pilih jam main, upload bukti bayar, dan tunjukkan kode booking saat tiba.
                    </p>
                </div>

                <div class="relative z-10 pt-4">
                    <a href="{{ Route::has('venues.index') ? route('venues.index') : '#' }}"
                       class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold text-brand hover:bg-blue-50 transition-colors">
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
                <h2 class="text-lg font-bold text-ink">Venue Populer</h2>
                <a href="{{ Route::has('venues.index') ? route('venues.index') : '#' }}"
                   class="text-xs font-semibold text-brand hover:text-brand-hover">
                    Lihat semua &gt;
                </a>
            </div>

            @php
                $sampleVenues = [
                    ['name' => 'Arena Futsal Pro', 'sport' => 'Futsal', 'price' => 'Rp 120rb/jam', 'rating' => '4.9', 'image' => 'images/venue-futsal.jpg'],
                    ['name' => 'GOR Badminton Jaya', 'sport' => 'Badminton', 'price' => 'Rp 65rb/jam', 'rating' => '4.8', 'image' => 'images/venue-badminton.jpg'],
                    ['name' => 'Hoops Court Hub', 'sport' => 'Basket', 'price' => 'Rp 150rb/jam', 'rating' => '4.9', 'image' => 'images/venue-basket.jpg'],
                    ['name' => 'Mini Soccer Park', 'sport' => 'Mini Soccer', 'price' => 'Rp 250rb/jam', 'rating' => '4.7', 'image' => 'images/venue-minisoccer.jpg'],
                ];
            @endphp

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($sampleVenues as $venue)
                    <a href="{{ Route::has('venues.index') ? route('venues.index') : '#' }}"
                       class="group relative h-60 overflow-hidden rounded-2xl shadow-soft flex flex-col justify-between p-4 text-white bg-slate-800">
                        <img src="{{ asset($venue['image']) }}"
                             alt="{{ $venue['name'] }}"
                             class="absolute inset-0 h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/20 to-slate-950/25"></div>

                        <div class="relative z-10 flex items-center justify-between">
                            <span class="rounded-full bg-black/35 backdrop-blur px-2.5 py-0.5 text-[10px] font-semibold">
                                {{ $venue['sport'] }}
                            </span>
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-ink shadow-sm">
                                <span class="text-amber-500">&#9733;</span> {{ $venue['rating'] }}
                            </span>
                        </div>

                        <div class="relative z-10">
                            <h3 class="font-bold text-sm leading-snug group-hover:underline">
                                {{ $venue['name'] }}
                            </h3>
                            <p class="mt-0.5 text-xs text-white/85">Mulai {{ $venue['price'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
