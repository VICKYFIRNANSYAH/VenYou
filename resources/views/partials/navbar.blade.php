@php
    $links = [
        ['label' => 'Venue', 'href' => route('venues.index'), 'on' => request()->routeIs('venues.*')],
        ['label' => 'FAQ', 'href' => route('faq.index'), 'on' => request()->routeIs('faq.*')],
        ['label' => 'Kontak', 'href' => route('contact.index'), 'on' => request()->routeIs('contact.*')],
    ];
@endphp

<header @hasSection('hero') data-hero-nav @endif
        class="sticky top-0 z-30 border-b border-line/70 bg-surface/85 backdrop-blur-md @hasSection('hero') -mb-[4.5rem] @endif">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-[4.5rem] items-center justify-between">
            {{-- Logo / Home --}}
            <a href="{{ url('/') }}" class="flex items-center" aria-label="VenYou - Beranda">
                <x-brand-logo size="h-10 w-10" sub="Venue For You" />
            </a>

            {{-- Navigasi tengah --}}
            <nav class="hidden items-center gap-1 text-sm font-medium md:flex" aria-label="Menu utama">
                @foreach ($links as $link)
                    <a href="{{ $link['href'] }}"
                       class="rounded-lg px-3 py-1.5 transition-all duration-fast {{ $link['on'] ? 'bg-brand text-brand-ink font-semibold shadow-sm' : 'text-muted hover:text-ink hover:bg-ink/5 dark:hover:bg-white/5' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Aksi kanan: avatar dropdown --}}
            <div class="flex items-center gap-2">
                <x-theme-toggle />

                @auth
                    @php
                        $user = auth()->user();
                        $initials = collect(preg_split('/\s+/', trim($user->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                        $isAdmin = $user->role === 'admin';
                    @endphp

                    {{-- Avatar dropdown --}}
                    <details class="relative" data-dropdown>
                        <summary class="flex cursor-pointer list-none items-center gap-2.5 rounded-full py-1 pl-1 pr-2 transition-colors duration-fast hover:bg-canvas">
                            @if ($user->avatarUrl())
                                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-8 w-8 rounded-full object-cover ring-1 ring-line">
                            @else
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand text-xs font-bold text-brand-ink">{{ $initials ?: '?' }}</span>
                            @endif
                            <span class="hidden text-left leading-tight sm:block max-w-[120px] truncate">
                                <span class="block text-[13px] font-semibold text-ink">{{ $user->name }}</span>
                            </span>
                            <x-icon name="chevron-down" class="hidden h-4 w-4 text-subtle sm:block" />
                        </summary>
                        <div class="card absolute right-0 mt-2 w-56 animate-slide-down p-1.5 shadow-pop">
                            <a href="{{ route('profile.edit') }}" class="nav-link">
                                <x-icon name="user" class="h-4 w-4" /> Profil Saya
                            </a>
                            <a href="{{ route('bookings.index') }}" class="nav-link">
                                <x-icon name="history" class="h-4 w-4" /> Riwayat Booking
                            </a>
                            <a href="{{ route('dashboard') }}" class="nav-link">
                                <x-icon name="dashboard" class="h-4 w-4" /> Dashboard
                            </a>
                            <div class="my-1.5 h-px bg-line"></div>
                            @if ($isAdmin && Route::has('admin.dashboard'))
                                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                    <x-icon name="shield" class="h-4 w-4" /> Panel Admin
                                </a>
                            @endif
                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="nav-link w-full text-danger hover:!text-danger">
                                        <x-icon name="logout" class="h-4 w-4" /> Keluar
                                    </button>
                                </form>
                            @endif
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary rounded-full px-5">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</header>