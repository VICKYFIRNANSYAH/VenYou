@php
    $adminMenus = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard'],
        ['label' => 'Kelola Venue', 'route' => 'admin.venues.index', 'pattern' => 'admin.venues.*'],
        ['label' => 'Kelola Lapangan', 'route' => 'admin.courts.index', 'pattern' => 'admin.courts.*'],
        ['label' => 'Kelola Booking', 'route' => 'admin.bookings.index', 'pattern' => 'admin.bookings.*'],
        ['label' => 'Verifikasi Pembayaran', 'route' => 'admin.payments.index', 'pattern' => 'admin.payments.*'],
        ['label' => 'Laporan Transaksi', 'route' => 'admin.reports.index', 'pattern' => 'admin.reports.*'],
    ];
@endphp

<aside id="admin-sidebar"
       class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full bg-surface border-r border-line transition-transform duration-200 lg:static lg:translate-x-0 flex flex-col">
    <div class="flex h-16 items-center justify-between px-6 border-b border-line">
        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/') }}"
           class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-ink">
            <span class="inline-block h-2.5 w-2.5 rounded-sm bg-brand"></span>
            <span>VenYou</span>
            <span class="text-xs font-normal text-muted">Admin</span>
        </a>
        <button type="button" id="close-sidebar" class="lg:hidden text-muted hover:text-ink">
            ✕
        </button>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
        @foreach ($adminMenus as $menu)
            @php
                $href = Route::has($menu['route']) ? route($menu['route']) : '#';
                $active = request()->routeIs($menu['pattern']);
            @endphp
            <a href="{{ $href }}"
               class="flex items-center gap-2.5 rounded-md px-3 py-2 font-medium transition-colors {{ $active ? 'bg-raised border border-line text-ink' : 'text-muted hover:bg-raised hover:text-ink border border-transparent' }}">
                <span class="status-dot {{ $active ? 'bg-brand' : 'bg-line' }}"></span>
                <span>{{ $menu['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-line text-sm">
        <a href="{{ url('/') }}" class="block rounded-md px-3 py-2 text-muted hover:bg-raised hover:text-ink transition-colors">
            &larr; Kembali ke Beranda
        </a>
    </div>
</aside>
