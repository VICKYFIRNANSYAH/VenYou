@props(['type' => 'success', 'title', 'message' => null, 'button' => 'Oke, Mengerti', 'id' => 'notice-modal'])

{{--
    Pop-up pemberitahuan di tengah layar untuk momen penting saja (mis. pesan Kontak terkirim).
    Aksi rutin cukup memakai toast. Otomatis terbuka saat halaman dimuat.
    Pakai: <x-notice-modal type="success" title="Pesan terkirim" :message="session('success')" />
--}}
@php
    $variants = [
        'success' => ['icon' => 'check-circle', 'tone' => 'bg-success/15 text-success'],
        'error' => ['icon' => 'alert', 'tone' => 'bg-danger/15 text-danger'],
        'warning' => ['icon' => 'alert-triangle', 'tone' => 'bg-warning/15 text-warning'],
        'info' => ['icon' => 'info', 'tone' => 'bg-info/15 text-info'],
    ];
    $variant = $variants[$type] ?? $variants['info'];
@endphp

<dialog id="{{ $id }}" data-notice-modal aria-labelledby="{{ $id }}-title"
        class="w-full max-w-md rounded-2xl border border-line bg-surface p-0 shadow-pop">
    <form method="dialog" class="space-y-4 p-6 text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl {{ $variant['tone'] }}">
            <x-icon :name="$variant['icon']" class="h-7 w-7" />
        </span>
        <div class="space-y-1.5">
            <h3 id="{{ $id }}-title" class="font-display text-lg font-bold text-ink">{{ $title }}</h3>
            <p class="text-xs leading-relaxed text-muted sm:text-sm">{{ $message }}{{ $slot }}</p>
        </div>
        <button type="submit" class="btn btn-primary w-full rounded-xl py-2.5 text-xs font-semibold" autofocus>{{ $button }}</button>
    </form>
</dialog>
