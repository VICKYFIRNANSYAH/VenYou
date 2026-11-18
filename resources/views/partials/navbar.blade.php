<header class="bg-surface/90 backdrop-blur-md border-b border-line/70 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between">
            {{-- Brand --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand text-brand-ink shadow-soft">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" />
                    </svg>
                </span>
                <div class="leading-tight">
                    <span class="block text-lg font-bold text-ink tracking-tight">VenYou</span>
                    <span class="block text-[11px] font-medium text-muted">Book &amp; Play</span>
                </div>
            </a>

            {{-- Menu Tengah --}}
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-muted">
                <a href="{{ url('/') }}"
                   class="relative py-1 {{ request()->is('/') ? 'text-ink font-semibold' : 'hover:text-ink transition-colors' }}">
                    Beranda
                    @if (request()->is('/'))
                        <span class="absolute left-1/2 -bottom-1.5 h-1.5 w-1.5 -translate-x-1/2 rounded-full bg-brand"></span>
                    @endif
                </a>

                <a href="{{ Route::has('venues.index') ? route('venues.index') : '#' }}"
                   class="relative py-1 {{ request()->routeIs('venues.*') ? 'text-ink font-semibold' : 'hover:text-ink transition-colors' }}">
                    Katalog Venue
                    @if (request()->routeIs('venues.*'))
                        <span class="absolute left-1/2 -bottom-1.5 h-1.5 w-1.5 -translate-x-1/2 rounded-full bg-brand"></span>
                    @endif
                </a>

                @auth
                    <a href="{{ Route::has('bookings.index') ? route('bookings.index') : '#' }}"
                       class="relative py-1 {{ request()->routeIs('bookings.*') ? 'text-ink font-semibold' : 'hover:text-ink transition-colors' }}">
                        Riwayat Booking
                        @if (request()->routeIs('bookings.*'))
                            <span class="absolute left-1/2 -bottom-1.5 h-1.5 w-1.5 -translate-x-1/2 rounded-full bg-brand"></span>
                        @endif
                    </a>
                @endauth
            </nav>

            {{-- Area Auth / User --}}
            <div class="flex items-center gap-3 text-sm">
                @auth
                    @if (auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}"
                           class="rounded-full border border-line bg-brand-soft px-4 py-2 font-semibold text-brand hover:bg-brand hover:text-brand-ink transition-colors">
                            Panel Admin
                        </a>
                    @endif

                    <a href="{{ Route::has('profile.edit') ? route('profile.edit') : '#' }}"
                       class="hidden sm:inline-block font-medium text-ink hover:text-brand transition-colors">
                        {{ auth()->user()->name }}
                    </a>

                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="rounded-full border border-line bg-surface px-4 py-2 font-medium text-ink hover:bg-canvas transition-colors">
                                Keluar
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ Route::has('login') ? route('login') : '#' }}"
                       class="px-4 py-2 font-semibold text-ink hover:text-brand transition-colors">
                        Masuk
                    </a>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}"
                       class="rounded-full bg-brand px-5 py-2.5 font-semibold text-brand-ink shadow-soft hover:bg-brand-hover transition-colors">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>
