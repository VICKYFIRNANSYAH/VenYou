@php
    $menu = config('admin_menu', []);
    $isActive = fn ($pattern) => request()->routeIs(...(array) $pattern);
@endphp

<aside id="admin-sidebar"
       class="admin-sidebar fixed inset-y-0 left-0 z-40 flex -translate-x-full flex-col border-r border-line bg-surface lg:translate-x-0"
       aria-label="Navigasi admin">

    {{-- Tombol ciutkan: menempel di tepi sidebar, sejajar logo (hanya desktop) --}}
    <button type="button" data-sidebar-collapse
            class="absolute -right-3 top-[1.15rem] z-50 hidden h-6 w-6 items-center justify-center rounded-full border border-line bg-surface text-muted shadow-soft transition-colors duration-fast hover:border-brand hover:text-brand lg:flex"
            aria-label="Ciutkan atau perluas sidebar" title="Ciutkan / perluas sidebar">
        <x-icon name="chevrons-left" class="h-3.5 w-3.5 transition-transform duration-base [[data-sidebar=collapsed]_&]:rotate-180" />
    </button>

    {{-- Brand --}}
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-line px-4">
        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/') }}" class="sidebar-brand flex items-center">
            <x-brand-logo sub="Venue For You" />
        </a>
        <button type="button" data-sidebar-close class="btn btn-ghost btn-icon lg:hidden" aria-label="Tutup menu">
            <x-icon name="x" class="h-5 w-5" />
        </button>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 overflow-y-auto px-3 pb-4 pt-1" aria-label="Menu utama">
        @foreach ($menu as $group)
            <p class="nav-section">{{ $group['section'] }}</p>

            <div class="space-y-0.5">
                @foreach ($group['items'] as $item)
                    @php $groupActive = $isActive($item['active']); @endphp

                    @if (! empty($item['children']))
                        <details class="nav-group" @if ($groupActive) open @endif>
                            <summary class="nav-link" @if ($groupActive) data-group-active @endif>
                                <x-icon :name="$item['icon']" class="h-[18px] w-[18px] shrink-0" />
                                <span class="sidebar-label flex-1">{{ $item['label'] }}</span>
                                <x-icon name="chevron-down" class="nav-chevron sidebar-hide h-4 w-4 text-subtle transition-transform duration-base" />
                            </summary>
                            <div class="sidebar-hide ml-[1.65rem] mt-0.5 space-y-0.5 border-l border-line pl-3">
                                @foreach ($item['children'] as $child)
                                    @php
                                        $ready = Route::has($child['route']);
                                        $on = $ready && $isActive($child['active']);
                                    @endphp
                                    <a href="{{ $ready ? route($child['route']) : '#' }}"
                                       @if ($on) aria-current="page" @endif
                                       class="nav-link !py-1.5 text-[13px] {{ $ready ? '' : 'pointer-events-none opacity-50' }}">
                                        <span class="sidebar-label">{{ $child['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </details>
                    @else
                        @php $ready = Route::has($item['route']); @endphp
                        <a href="{{ $ready ? route($item['route']) : '#' }}"
                           @if ($groupActive) aria-current="page" @endif
                           title="{{ $item['label'] }}"
                           class="nav-link {{ $ready ? '' : 'pointer-events-none opacity-50' }}">
                            <x-icon :name="$item['icon']" class="h-[18px] w-[18px] shrink-0" />
                            <span class="sidebar-label flex-1">{{ $item['label'] }}</span>
                            @unless ($ready)
                                <span class="sidebar-hide badge badge-neutral !px-1.5 !py-0 text-[10px]">Segera</span>
                            @endunless
                        </a>
                    @endif
                @endforeach
            </div>
        @endforeach
    </nav>

    {{-- Footer sidebar --}}
    <div class="shrink-0 space-y-1 border-t border-line p-3">
        <a href="{{ route('venues.index') }}" target="_blank" class="nav-link text-ink hover:text-brand" title="Buka Katalog Publik VenYou">
            <x-icon name="layers" class="h-[18px] w-[18px] shrink-0 text-brand" />
            <span class="sidebar-label font-medium">Katalog Publik</span>
            <x-icon name="external" class="sidebar-hide ml-auto h-3.5 w-3.5 text-muted" />
        </a>
        <a href="{{ url('/') }}" target="_blank" class="nav-link text-muted hover:text-ink" title="Lihat Beranda Situs">
            <x-icon name="home" class="h-[18px] w-[18px] shrink-0" />
            <span class="sidebar-label">Beranda Situs</span>
            <x-icon name="external" class="sidebar-hide ml-auto h-3.5 w-3.5 text-muted" />
        </a>
    </div>
</aside>
