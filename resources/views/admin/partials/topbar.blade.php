@php
    $user = auth()->user();
    $userName = $user?->name ?? 'Administrator';
    $userRole = $user?->role ?? 'admin';
    $initials = collect(preg_split('/\s+/', trim($userName)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
@endphp

<header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-line bg-surface/85 px-4 backdrop-blur-md sm:px-6">
    <button type="button" data-sidebar-open class="btn btn-ghost btn-icon lg:hidden" aria-label="Buka menu">
        <x-icon name="menu" class="h-5 w-5" />
    </button>

    {{-- Pencarian global --}}
    <form role="search" class="relative hidden max-w-md flex-1 sm:block" onsubmit="return false">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-subtle" />
        <input id="global-search" type="search" placeholder="Cari reservasi, customer, venue..."
               class="input !rounded-full !bg-canvas !py-2 !pl-9 !pr-10" aria-label="Pencarian">
        <span class="kbd pointer-events-none absolute right-3 top-1/2 -translate-y-1/2">/</span>
    </form>

    <div class="ml-auto flex items-center gap-1.5">
        <a href="{{ route('venues.index') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 rounded-lg border border-line bg-canvas px-3 py-1.5 text-xs font-semibold text-ink hover:border-brand hover:text-brand transition-colors" title="Buka Katalog Publik VenYou di Tab Baru">
            <x-icon name="layers" class="h-3.5 w-3.5 text-brand" />
            <span>Katalog Publik</span>
            <x-icon name="external" class="h-3 w-3 text-muted" />
        </a>

        <x-theme-toggle />

        {{-- Notifikasi --}}
        <details class="relative" data-dropdown>
            <summary class="btn btn-ghost btn-icon relative list-none" aria-label="Notifikasi">
                <x-icon name="bell" class="h-[18px] w-[18px]" />
                <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-danger ring-2 ring-surface"></span>
            </summary>
            <div class="card absolute right-0 mt-2 w-80 animate-slide-down shadow-pop">
                <div class="card-header !py-3">
                    <p class="card-title">Notifikasi</p>
                    <span class="badge badge-brand">Baru</span>
                </div>
                <div class="divide-y divide-line text-sm">
                    <a href="{{ Route::has('admin.payments.index') ? route('admin.payments.index') : '#' }}" class="flex gap-3 px-4 py-3 hover:bg-canvas">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-warning/10 text-warning"><x-icon name="credit-card" class="h-4 w-4" /></span>
                        <span>
                            <span class="block font-semibold text-ink">Bukti pembayaran menunggu</span>
                            <span class="block text-xs text-muted">Tinjau dan verifikasi pembayaran masuk.</span>
                        </span>
                    </a>
                    <a href="{{ Route::has('admin.bookings.index') ? route('admin.bookings.index') : '#' }}" class="flex gap-3 px-4 py-3 hover:bg-canvas">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand/10 text-brand"><x-icon name="calendar-check" class="h-4 w-4" /></span>
                        <span>
                            <span class="block font-semibold text-ink">Reservasi baru masuk</span>
                            <span class="block text-xs text-muted">Periksa jadwal agar tidak bentrok.</span>
                        </span>
                    </a>
                </div>
            </div>
        </details>

        <span class="mx-1 hidden h-6 w-px bg-line sm:block"></span>

        {{-- Menu akun --}}
        <details class="relative" data-dropdown>
            <summary class="flex cursor-pointer list-none items-center gap-2.5 rounded-full py-1 pl-1 pr-2 transition-colors duration-fast hover:bg-canvas">
                @if ($user?->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $userName }}" class="h-8 w-8 rounded-full object-cover ring-1 ring-line">
                @else
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand text-xs font-bold text-brand-ink">{{ $initials ?: 'A' }}</span>
                @endif
                <span class="hidden text-left leading-tight sm:block">
                    <span class="block text-[13px] font-semibold text-ink">{{ $userName }}</span>
                    <span class="block text-[11px] capitalize text-muted">{{ $userRole }}</span>
                </span>
                <x-icon name="chevron-down" class="hidden h-4 w-4 text-subtle sm:block" />
            </summary>
            <div class="card absolute right-0 mt-2 w-56 animate-slide-down p-1.5 shadow-pop">
                <a href="{{ Route::has('admin.settings.profile') ? route('admin.settings.profile') : '#' }}" class="nav-link"><x-icon name="user" class="h-4 w-4" /> Profil saya</a>
                <a href="{{ Route::has('admin.settings.roles') ? route('admin.settings.roles') : '#' }}" class="nav-link"><x-icon name="shield" class="h-4 w-4" /> Peran &amp; akses</a>
                <div class="my-1.5 h-px bg-line"></div>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link w-full text-danger hover:!text-danger"><x-icon name="logout" class="h-4 w-4" /> Keluar</button>
                    </form>
                @else
                    <span class="nav-link pointer-events-none opacity-50"><x-icon name="logout" class="h-4 w-4" /> Keluar (segera)</span>
                @endif
            </div>
        </details>
    </div>
</header>
