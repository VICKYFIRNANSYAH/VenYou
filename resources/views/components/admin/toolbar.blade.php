@props(['target', 'placeholder' => 'Cari...', 'statuses' => []])

{{--
    Bilah pencarian + filter status untuk tabel (disaring di sisi-klien, lihat resources/js/modules/table-filter.js).
    Pakai: <x-admin.toolbar target="#tabel-customer" placeholder="Cari customer..." :statuses="['active' => 'Aktif']" />
    Tabel sasaran harus punya id yang sama, dan tiap <tr> di <tbody> punya data-status="...".
--}}
<div class="flex flex-col gap-3 border-b border-line px-5 py-4 sm:flex-row sm:items-center">
    <div class="relative flex-1 sm:max-w-sm">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-subtle" />
        <input type="search" data-table-search="{{ $target }}" placeholder="{{ $placeholder }}" class="input !py-2 !pl-9" aria-label="{{ $placeholder }}">
    </div>

    @if (count($statuses))
        <select data-table-status="{{ $target }}" class="input w-full sm:!w-auto !py-2" aria-label="Filter status">
            <option value="">Semua status</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    @endif

    <div class="flex items-center gap-2 sm:ml-auto">{{ $slot }}</div>
</div>
