@php
    $links = [
        ['label' => 'Beranda', 'href' => url('/'), 'on' => request()->is('/')],
        ['label' => 'Katalog Venue', 'href' => Route::has('venues.index') ? route('venues.index') : '#', 'on' => request()->routeIs('venues.*')],
        ['label' => 'Cara Booking', 'href' => url('/#cara-booking'), 'on' => false],
    ];
    if (auth()->check()) {
        $links[] = ['label' => 'Riwayat Booking', 'href' => Route::has('bookings.index') ? route('bookings.index') : '#', 'on' => request()->routeIs('bookings.*')];
    }
@endphp

<header @hasSection('hero') data-hero-nav @endif
        class="sticky top-0 z-30 border-b border-line/70 bg-surface/85 backdrop-blur-md @hasSection('hero') -mb-[4.5rem] @endif">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-[4.5rem] items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center">
                <x-brand-logo size="h-10 w-10" sub="Venue For You" />
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-muted md:flex" aria-label="Menu utama">
                @foreach ($links as $link)
                    <a href="{{ $link['href'] }}"
                       class="relative py-1 transition-colors duration-fast {{ $link['on'] ? 'font-semibold text-ink' : 'hover:text-ink' }}">
                        {{ $link['label'] }}
                        @if ($link['on'])
                            <span class="absolute -bottom-1.5 left-1/2 h-1.5 w-1.5 -translate-x-1/2 rounded-full bg-brand"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="nav-actions flex items-center gap-2 text-sm">
                <x-theme-toggle />

                @auth
                    @if (auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm bg-brand/10 text-brand hover:bg-brand hover:text-brand-ink">Panel Admin</a>
                    @endif

                    <a href="{{ Route::has('profile.edit') ? route('profile.edit') : '#' }}"
                       class="hidden px-2 font-medium text-ink transition-colors hover:text-brand sm:inline-block">
                        {{ auth()->user()->name }}
                    </a>

                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                        </form>
                    @endif
                @else
                    <a href="{{ Route::has('login') ? route('login') : '#' }}" class="btn btn-ghost">Masuk</a>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn btn-primary rounded-full px-5">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</header>
