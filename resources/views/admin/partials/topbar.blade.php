@php
    $user = auth()->user();
    $userName = $user?->name ?? 'Administrator';
    $userRole = $user?->role ?? 'admin';
    $initials = collect(preg_split('/\s+/', trim($userName)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');

    $notificationService = app(\App\Services\Admin\AdminNotificationService::class);
    $notifData = $notificationService->getNotifications();
    $unreadCount = $notifData['unread_count'];
    $notifications = $notifData['items'];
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
        <x-theme-toggle />

        {{-- Notifikasi Interaktif Real-time --}}
        <details class="relative" data-dropdown>
            <summary class="btn btn-ghost btn-icon relative list-none" aria-label="Notifikasi ({{ $unreadCount }} perlu tindakan)">
                <x-icon name="bell" class="h-[18px] w-[18px]" />
                @if ($unreadCount > 0)
                    <span class="absolute right-1.5 top-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-danger px-1 text-[9px] font-bold text-white ring-2 ring-surface animate-pulse">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                @endif
            </summary>
            <div class="card absolute right-0 mt-2 w-[calc(100vw-2rem)] max-w-xs sm:max-w-sm sm:w-96 animate-slide-down shadow-pop overflow-hidden">
                <div class="card-header !py-3 flex items-center justify-between border-b border-line">
                    <div class="flex items-center gap-2">
                        <p class="card-title text-sm font-bold text-ink">Notifikasi</p>
                        @if ($unreadCount > 0)
                            <span class="badge badge-warning text-[10px]">{{ $unreadCount }} Perlu Tindakan</span>
                        @else
                            <span class="badge badge-neutral text-[10px]">Terbaru</span>
                        @endif
                    </div>
                    <a href="{{ route('admin.activity-logs.index') }}" class="text-[11px] font-semibold text-brand hover:underline">
                        Activity Log &rarr;
                    </a>
                </div>
                <div class="max-h-96 overflow-y-auto divide-y divide-line text-sm">
                    @forelse ($notifications as $n)
                        @php
                            $toneClass = match ($n['tone']) {
                                'warning' => 'bg-warning/10 text-warning',
                                'success' => 'bg-success/10 text-success',
                                'danger' => 'bg-danger/10 text-danger',
                                'brand' => 'bg-brand/10 text-brand',
                                default => 'bg-muted/10 text-muted',
                            };
                        @endphp
                        <a href="{{ $n['url'] }}" class="flex items-start gap-3 p-3.5 transition-colors duration-fast hover:bg-canvas {{ !empty($n['unread']) ? 'bg-brand/5' : '' }}">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $toneClass }}">
                                <x-icon :name="$n['icon']" class="h-4 w-4" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center justify-between gap-1">
                                    <span class="block truncate font-bold text-xs text-ink">{{ $n['title'] }}</span>
                                    <span class="tabular shrink-0 text-[10px] text-subtle">{{ $n['time'] }}</span>
                                </span>
                                <span class="block truncate text-xs font-semibold text-ink mt-0.5">{{ $n['subtitle'] }}</span>
                                <span class="block truncate text-[11px] text-muted">{{ $n['detail'] }}</span>
                            </span>
                        </a>
                    @empty
                        <div class="p-6 text-center text-xs text-muted">
                            <x-icon name="check-circle" class="mx-auto h-7 w-7 text-success mb-2" />
                            <p class="font-bold text-ink">Tidak ada notifikasi baru</p>
                            <p class="mt-0.5 text-muted">Semua pesanan dan aktivitas operasional telah terkelola.</p>
                        </div>
                    @endforelse
                </div>
                @if ($notifications->isNotEmpty())
                    <div class="border-t border-line bg-canvas/50 p-2 text-center">
                        <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-brand hover:underline">
                            Buka Daftar Reservasi Lengkap &rarr;
                        </a>
                    </div>
                @endif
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
