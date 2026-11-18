{{-- Tab navigasi halaman Pengaturan (Profil · Pengguna · Peran & Akses) --}}
@php
    $tabs = [
        ['Profil', 'admin.settings.profile', 'user'],
        ['Pengguna', 'admin.settings.users', 'users'],
        ['Peran & Akses', 'admin.settings.roles', 'shield'],
    ];
@endphp

<nav class="-mt-2 mb-6 flex gap-6 overflow-x-auto border-b border-line" aria-label="Pengaturan">
    @foreach ($tabs as [$label, $route, $icon])
        <a href="{{ route($route) }}" class="tab" @if (request()->routeIs($route)) aria-current="page" @endif>
            <x-icon :name="$icon" class="h-4 w-4" />{{ $label }}
        </a>
    @endforeach
</nav>
