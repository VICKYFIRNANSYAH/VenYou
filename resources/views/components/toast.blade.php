@props(['type' => 'info', 'title' => null, 'message' => null])

{{--
    Satu template notifikasi untuk seluruh aplikasi: success | error | warning | info.
    Dirender dari pesan flash (partials/alerts) dan dikloning oleh window.notify() di resources/js/modules/notify.js.
--}}
@php
    $variants = [
        'success' => ['icon' => 'check-circle', 'tone' => 'bg-success/15 text-success', 'bar' => 'bg-success', 'title' => 'Berhasil'],
        'error' => ['icon' => 'alert', 'tone' => 'bg-danger/15 text-danger', 'bar' => 'bg-danger', 'title' => 'Gagal'],
        'warning' => ['icon' => 'alert-triangle', 'tone' => 'bg-warning/15 text-warning', 'bar' => 'bg-warning', 'title' => 'Perhatian'],
        'info' => ['icon' => 'info', 'tone' => 'bg-info/15 text-info', 'bar' => 'bg-info', 'title' => 'Info'],
    ];
    $variant = $variants[$type] ?? $variants['info'];
@endphp

<div data-toast data-toast-type="{{ array_key_exists($type, $variants) ? $type : 'info' }}"
     role="{{ $type === 'error' ? 'alert' : 'status' }}"
     class="toast relative flex w-full items-start gap-3 overflow-hidden rounded-xl border border-line bg-surface py-3.5 pl-3.5 pr-10 shadow-float">
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $variant['tone'] }}">
        <x-icon :name="$variant['icon']" class="h-4 w-4" />
    </span>

    <div class="min-w-0 flex-1 pt-0.5">
        <p data-toast-title class="text-sm font-semibold leading-tight text-ink">{{ $title ?? $variant['title'] }}</p>
        <div data-toast-message class="mt-1 text-xs leading-relaxed text-muted sm:text-[13px]">{{ $message }}{{ $slot }}</div>
    </div>

    <button type="button" data-toast-close
            class="absolute right-2 top-2 rounded-md p-1 text-subtle transition-colors duration-fast hover:bg-canvas hover:text-ink"
            aria-label="Tutup notifikasi">
        <x-icon name="x" class="h-4 w-4" />
    </button>

    <span data-toast-bar class="absolute bottom-0 left-0 h-0.5 w-full origin-left {{ $variant['bar'] }} opacity-70"></span>
</div>
