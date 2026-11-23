@php
    $links = [
        ['label' => 'Beranda', 'href' => url('/'), 'on' => request()->is('/')],
        ['label' => 'Venue', 'href' => Route::has('venues.index') ? route('venues.index') : '#', 'on' => request()->routeIs('venues.*')],
        ['label' => 'FAQ', 'href' => Route::has('faq.index') ? route('faq.index') : url('/faq'), 'on' => request()->routeIs('faq.*')],
        ['label' => 'Kontak', 'href' => Route::has('contact.index') ? route('contact.index') : url('/kontak'), 'on' => request()->routeIs('contact.*')],
    ];
    if (auth()->check()) {
        $links[] = ['label' => 'Dashboard', 'href' => Route::has('dashboard') ? route('dashboard') : '#', 'on' => request()->routeIs('dashboard')];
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

            <nav class="hidden items-center gap-1 text-sm font-medium md:flex" aria-label="Menu utama">
                @foreach ($links as $link)
                    <a href="{{ $link['href'] }}"
                       class="rounded-full px-4 py-1.5 transition-all duration-fast {{ $link['on'] ? 'bg-brand text-brand-ink font-semibold shadow-sm' : 'text-muted hover:text-ink hover:bg-ink/5 dark:hover:bg-white/5' }}">
                        {{ $link['label'] }}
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
