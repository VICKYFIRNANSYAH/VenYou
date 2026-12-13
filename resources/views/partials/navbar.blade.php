@php
    $links = [
        ['label' => 'Beranda', 'href' => url('/'), 'on' => request()->is('/')],
        ['label' => 'Venue', 'href' => Route::has('venues.index') ? route('venues.index') : '#', 'on' => request()->routeIs('venues.*')],
        ['label' => 'FAQ', 'href' => Route::has('faq.index') ? route('faq.index') : url('/faq'), 'on' => request()->routeIs('faq.*')],
        ['label' => 'Kontak', 'href' => Route::has('contact.index') ? route('contact.index') : url('/kontak'), 'on' => request()->routeIs('contact.*')],
    ];

    $user = auth()->user();
    $userName = $user?->name ?? '';
    $userRole = $user?->role ?? 'customer';
    $userEmail = $user?->email ?? '';
    $isAdmin = $userRole === 'admin';
    $initials = $userName
        ? collect(preg_split('/\s+/', trim($userName)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('')
        : 'U';
@endphp

{{-- Navbar polos & sama di semua halaman publik: logo + menu di kiri, tombol aksi di kanan --}}
<header class="sticky top-0 z-30 border-b border-line bg-surface">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex min-w-0 items-center gap-8">
                <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-2" aria-label="VenYou - Beranda">
                    <img src="{{ asset('images/venyou-mark.png') }}" width="64" height="64" alt="" class="h-8 w-8 rounded">
                    <span class="font-display text-lg font-extrabold uppercase tracking-tight text-ink">
                        Ven<span class="ml-0.5 rounded-sm bg-brand px-1 text-brand-ink">You</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-6 text-sm font-medium md:flex" aria-label="Menu utama">
                    @foreach ($links as $link)
                        <a href="{{ $link['href'] }}" @if ($link['on']) aria-current="page" @endif
                           class="py-1 transition-colors duration-fast {{ $link['on'] ? 'font-semibold text-brand' : 'text-ink/80 hover:text-brand' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="nav-actions flex shrink-0 items-center gap-1 text-sm sm:gap-2">
                <x-theme-toggle class="rounded" />

                @auth
                    {{-- Profil Kapsul Ringkas dengan Dropdown Hover & Touch (pada HP hanya ikon avatar, nama tampil di tablet/desktop) --}}
                    <details class="relative group" data-dropdown data-hover>
                        <summary class="flex cursor-pointer list-none items-center p-0.5 sm:gap-2 sm:py-1 sm:pl-1.5 sm:pr-2.5 rounded border border-line/70 bg-surface/80 shadow-xs transition-all duration-fast hover:border-brand/40 hover:bg-surface focus:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 select-none"
                                 aria-label="Menu akun {{ $userName }}">
                            @if ($user?->avatarUrl())
                                <img src="{{ $user->avatarUrl() }}" alt="{{ $userName }}" class="h-8 w-8 shrink-0 rounded object-cover ring-1 ring-line">
                            @else
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded bg-brand text-xs font-bold text-brand-ink ring-1 ring-line">
                                    {{ $initials ?: 'U' }}
                                </span>
                            @endif

                            {{-- Nama pengguna tampil mulai layar sm ke atas agar tidak tumpang tindih dengan logo di HP --}}
                            <span class="hidden sm:block max-w-[120px] md:max-w-[160px] truncate text-xs font-semibold text-ink sm:text-sm group-hover:text-brand transition-colors"
                                  title="{{ $userName }}">
                                {{ $userName }}
                            </span>

                            <x-icon name="chevron-down" class="hidden sm:block h-4 w-4 shrink-0 text-subtle transition-transform duration-fast group-open:rotate-180" />
                        </summary>

                        <div class="card absolute right-0 mt-2 w-64 animate-slide-down p-1.5 shadow-pop z-50">
                            {{-- Header Info Akun --}}
                            <div class="px-3 py-2.5 border-b border-line">
                                <p class="text-[11px] font-medium text-muted">Masuk sebagai</p>
                                <p class="text-sm font-bold text-ink truncate mt-0.5" title="{{ $userName }}">{{ $userName }}</p>
                                <div class="mt-1 flex items-center gap-1.5">
                                    <span class="badge {{ $isAdmin ? 'badge-brand' : 'badge-neutral' }} !text-[10px] !py-0 !px-2">
                                        {{ $isAdmin ? 'Admin' : 'Customer' }}
                                    </span>
                                    @if ($userEmail)
                                        <span class="text-[11px] text-muted truncate max-w-[140px]" title="{{ $userEmail }}">{{ $userEmail }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="py-1">
                                {{-- Pilihan Profil --}}
                                @if (Route::has('profile.edit'))
                                    <a href="{{ route('profile.edit') }}" class="nav-link">
                                        <x-icon name="user" class="h-4 w-4" />
                                        <span>Profil Saya</span>
                                    </a>
                                @elseif ($isAdmin && Route::has('admin.settings.profile'))
                                    <a href="{{ route('admin.settings.profile') }}" class="nav-link">
                                        <x-icon name="user" class="h-4 w-4" />
                                        <span>Profil Pengelola</span>
                                    </a>
                                @endif

                                @if ($isAdmin && Route::has('admin.dashboard'))
                                    <div class="my-1.5 h-px bg-line"></div>
                                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                        <x-icon name="shield" class="h-4 w-4" />
                                        <span>Panel Admin</span>
                                    </a>
                                @endif
                            </div>

                            <div class="my-1 h-px bg-line"></div>

                            {{-- Pilihan Keluar --}}
                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="nav-link w-full text-danger hover:!text-danger hover:bg-danger/10">
                                        <x-icon name="logout" class="h-4 w-4" />
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </details>
                @else
                    {{-- Di HP hanya "Masuk" yang tampil supaya logo tidak tertutup; "Daftar" ada di drawer menu. --}}
                    <a href="{{ Route::has('login') ? route('login') : '#' }}" class="btn btn-secondary rounded !border-ink !px-3 sm:!px-4">Masuk</a>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn btn-primary hidden rounded px-5 sm:inline-flex">Daftar</a>
                @endauth

                {{-- Tombol Hamburger untuk Layar Mobile --}}
                <button type="button" id="mobile-menu-btn"
                        class="md:hidden inline-flex items-center justify-center p-2 rounded text-ink hover:bg-canvas border border-line/60 focus:outline-none transition-colors ml-1"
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

        {{-- Drawer Menu Mobile --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-line/60 py-3 pb-4 space-y-3">
            <nav class="flex flex-col space-y-1 text-sm font-medium">
                @foreach ($links as $link)
                    <a href="{{ $link['href'] }}"
                       class="px-3.5 py-2 rounded transition-colors {{ $link['on'] ? 'bg-brand text-brand-ink font-semibold' : 'text-ink hover:bg-canvas' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            @guest
                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-line/60">
                    <a href="{{ Route::has('login') ? route('login') : '#' }}"
                       class="text-center rounded border border-line py-2 text-xs font-semibold text-ink hover:bg-canvas">
                        Masuk
                    </a>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}"
                       class="text-center rounded bg-brand py-2 text-xs font-semibold text-brand-ink shadow-xs hover:bg-brand-hover">
                        Daftar
                    </a>
                </div>
            @endguest

            @auth
                <div class="pt-2 border-t border-line/60 space-y-1">
                    <div class="px-3.5 py-1.5 flex items-center justify-between">
                        <span class="text-xs font-bold text-ink truncate">{{ $userName }}</span>
                        <span class="badge {{ $isAdmin ? 'badge-brand' : 'badge-neutral' }} !text-[10px] !py-0 !px-2">
                            {{ $isAdmin ? 'Admin' : 'Customer' }}
                        </span>
                    </div>

                    @if (Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3.5 py-2 text-sm text-ink hover:bg-canvas rounded">
                            <x-icon name="user" class="h-4 w-4 text-muted" />
                            <span>Profil Saya</span>
                        </a>
                        <a href="{{ route('profile.edit', ['tab' => 'pesanan']) }}" class="flex items-center gap-2 px-3.5 py-2 text-sm text-ink hover:bg-canvas rounded">
                            <x-icon name="history" class="h-4 w-4 text-muted" />
                            <span>Riwayat Booking</span>
                        </a>
                    @endif

                    @if ($isAdmin && Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3.5 py-2 text-sm text-brand font-semibold hover:bg-canvas rounded">
                            <x-icon name="shield" class="h-4 w-4" />
                            <span>Panel Admin</span>
                        </a>
                    @endif

                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="pt-1">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-3.5 py-2 text-sm text-danger hover:bg-danger/10 rounded">
                                <x-icon name="logout" class="h-4 w-4" />
                                <span>Keluar</span>
                            </button>
                        </form>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</header>
