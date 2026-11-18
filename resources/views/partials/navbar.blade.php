<header class="bg-surface/95 backdrop-blur-md border-b border-line/50 sticky top-0 z-30 transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            {{-- Brand Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-brand text-brand-ink shadow-sm group-hover:scale-105 transition-transform">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" />
                    </svg>
                </span>
                <div class="leading-none">
                    <span class="block text-base font-bold text-ink tracking-tight">VenYou</span>
                    <span class="block text-[10px] font-medium text-muted mt-0.5">Book &amp; Play</span>
                </div>
            </a>

            {{-- Menu Tengah Desktop (Compact & Minimalist) --}}
            <nav class="hidden md:flex items-center gap-1.5 text-xs sm:text-sm font-medium text-muted">
                <a href="{{ url('/') }}"
                   class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->is('/') ? 'bg-brand-soft text-brand font-semibold' : 'hover:text-ink hover:bg-canvas' }}">
                    Beranda
                </a>

                <a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}"
                   class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->routeIs('venues.*') ? 'bg-brand-soft text-brand font-semibold' : 'hover:text-ink hover:bg-canvas' }}">
                    Katalog Venue
                </a>

                <a href="{{ url('/#cara-booking') }}"
                   class="px-3.5 py-1.5 rounded-full transition-colors hover:text-ink hover:bg-canvas">
                    Cara Booking
                </a>

                @auth
                    <a href="{{ Route::has('bookings.index') ? route('bookings.index') : '#' }}"
                       class="px-3.5 py-1.5 rounded-full transition-colors {{ request()->routeIs('bookings.*') ? 'bg-brand-soft text-brand font-semibold' : 'hover:text-ink hover:bg-canvas' }}">
                        Riwayat Booking
                    </a>
                @endauth
            </nav>

            {{-- Area Auth Desktop & Tombol Mobile --}}
            <div class="flex items-center gap-2.5">
                <div class="hidden sm:flex items-center gap-2 text-xs sm:text-sm">
                    @auth
                        @if (auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
                            <a href="{{ route('admin.dashboard') }}"
                               class="rounded-full border border-line bg-brand-soft px-3.5 py-1.5 font-semibold text-brand hover:bg-brand hover:text-brand-ink transition-colors">
                                Panel Admin
                            </a>
                        @endif

                        <a href="{{ Route::has('profile.edit') ? route('profile.edit') : '#' }}"
                           class="px-2.5 py-1.5 font-medium text-ink hover:text-brand transition-colors">
                            {{ auth()->user()->name }}
                        </a>

                        @if (Route::has('logout'))
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="rounded-full border border-line bg-surface px-3.5 py-1.5 font-medium text-ink hover:bg-canvas transition-colors">
                                    Keluar
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ Route::has('login') ? route('login') : '#' }}"
                           class="px-3 py-1.5 font-semibold text-muted hover:text-ink transition-colors">
                            Masuk
                        </a>
                        <a href="{{ Route::has('register') ? route('register') : '#' }}"
                           class="rounded-full bg-brand px-4 py-1.5 font-semibold text-brand-ink shadow-sm hover:bg-brand-hover transition-colors">
                            Daftar
                        </a>
                    @endauth
                </div>

                {{-- Hamburger Button Mobile --}}
                <button type="button" id="mobile-menu-btn"
                        class="md:hidden inline-flex items-center justify-center p-1.5 rounded-lg text-ink hover:bg-canvas border border-line/60 focus:outline-none transition-colors"
                        aria-label="Buka Menu">
                    <svg id="hamburger-icon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="close-icon" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Drawer (Compact) --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-line/50 py-3 pb-5 space-y-3">
            <nav class="flex flex-col space-y-1 text-sm font-medium">
                <a href="{{ url('/') }}"
                   class="px-3 py-2 rounded-lg {{ request()->is('/') ? 'bg-brand-soft text-brand font-semibold' : 'text-ink hover:bg-canvas' }}">
                    Beranda
                </a>
                <a href="{{ Route::has('venues.index') ? route('venues.index') : '#katalog' }}"
                   class="px-3 py-2 rounded-lg {{ request()->routeIs('venues.*') ? 'bg-brand-soft text-brand font-semibold' : 'text-ink hover:bg-canvas' }}">
                    Katalog Venue
                </a>
                <a href="{{ url('/#cara-booking') }}"
                   class="px-3 py-2 rounded-lg text-ink hover:bg-canvas">
                    Cara Booking
                </a>
                @auth
                    <a href="{{ Route::has('bookings.index') ? route('bookings.index') : '#' }}"
                       class="px-3 py-2 rounded-lg {{ request()->routeIs('bookings.*') ? 'bg-brand-soft text-brand font-semibold' : 'text-ink hover:bg-canvas' }}">
                        Riwayat Booking
                    </a>
                @endauth
            </nav>

            <div class="pt-2.5 border-t border-line/50 flex flex-col gap-2">
                @auth
                    <div class="px-3 text-xs text-muted">Akun: <span class="font-semibold text-ink">{{ auth()->user()->name }}</span></div>
                    @if (auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}"
                           class="w-full text-center rounded-xl bg-brand-soft py-2 text-xs font-semibold text-brand">
                            Panel Admin
                        </a>
                    @endif
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-center rounded-xl border border-line py-2 text-xs font-semibold text-ink hover:bg-canvas">
                                Keluar
                            </button>
                        </form>
                    @endif
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ Route::has('login') ? route('login') : '#' }}"
                           class="text-center rounded-xl border border-line py-2 text-xs font-semibold text-ink hover:bg-canvas">
                            Masuk
                        </a>
                        <a href="{{ Route::has('register') ? route('register') : '#' }}"
                           class="text-center rounded-xl bg-brand py-2 text-xs font-semibold text-brand-ink shadow-sm hover:bg-brand-hover">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');

        if (btn && menu) {
            btn.addEventListener('click', () => {
                const isExpanded = !menu.classList.contains('hidden');
                menu.classList.toggle('hidden');
                hamburgerIcon.classList.toggle('hidden', !isExpanded);
                closeIcon.classList.toggle('hidden', isExpanded);
            });
        }
    });
</script>
