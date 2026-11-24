@props(['title', 'subtitle' => null, 'crumbs' => []])

{{--
    Header seragam di setiap halaman admin. Isi slot = tombol aksi di sisi kanan.
    Contoh: <x-admin.page-header title="Customer" subtitle="..." :crumbs="['Operasional']"> ...tombol... </x-admin.page-header>
--}}
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        <h2 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-1 max-w-2xl text-sm text-muted">{{ $subtitle }}</p>
        @endif
    </div>

    @if (! $slot->isEmpty())
        <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
