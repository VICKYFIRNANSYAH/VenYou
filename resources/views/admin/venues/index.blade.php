@extends('layouts.admin')

@section('title', 'Venue & Lapangan')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        .leaflet-container {
            z-index: 10 !important;
            font-family: inherit;
        }
        .custom-venue-pin {
            background: transparent !important;
            border: none !important;
        }
        .facility-chip input:checked + span {
            background-color: var(--color-brand);
            color: white;
            border-color: var(--color-brand);
        }
        .rule-chip input:checked + span {
            background-color: var(--color-ink);
            color: white;
            border-color: var(--color-ink);
        }
        .facility-chip input:checked + span button,
        .rule-chip input:checked + span button {
            color: rgba(255, 255, 255, 0.75);
        }
        .facility-chip input:checked + span button:hover,
        .rule-chip input:checked + span button:hover {
            color: white;
        }
    </style>
@endpush

@section('content')
    @php
        use App\Support\Format;

        $standardFacilities = [
            'Toilet Bersih',
            'Kamar Ganti & Shower',
            'Parkir Mobil & Motor',
            'Kantin & Kafetaria',
            'Musholla',
            'WiFi Gratis',
            'Tribun Penonton',
            'Sewa Rompi & Bola',
            'Loker Penyimpanan',
            'Ruang Tunggu Ber-AC',
        ];

        $standardRules = [
            'Wajib menggunakan sepatu olahraga yang sesuai',
            'Dilarang merokok / vape di area lapangan',
            'Dilarang membawa makanan ke dalam lapangan',
            'Hadir 15 menit sebelum jam reservasi',
            'Menjaga kebersihan dan ketertiban area venue',
        ];

        // Jenis Lantai yang spesifik dan realistis per cabang olahraga
        $surfaceGroups = [
            'Futsal' => [
                'Rumput Sintetis',
                'Interlock Polypropylene',
                'Vinyl / Taraflex',
                'Semen / Beton Halus',
            ],
            'Badminton' => [
                'Karpet Vinyl PBSI / BWF',
                'Karpet Karet (Rubber)',
                'Parquette Kayu (Parket)',
                'Semen Halus',
            ],
            'Basket' => [
                'Parquette Kayu Hardwood (Indoor)',
                'Semen / Hard Court Akrilik',
                'Interlock Modular Tiles',
                'Aspal / Flexi Pave',
            ],
            'Mini Soccer' => [
                'Rumput Sintetis Monofilament',
                'Rumput Sintetis Fibrillated',
                'Rumput Alami',
            ],
            'Tenis & Umum' => [
                'Hard Court Akrilik (ITF)',
                'Tanah Liat (Clay Court)',
                'Karpet Karet',
                'Vinyl Standar',
            ],
        ];

        $surfaces = collect($surfaceGroups)->flatten()->unique()->values()->all();
    @endphp

    <x-admin.page-header title="Venue & Lapangan" subtitle="Kelola lokasi, cabang olahraga, fasilitas, jam operasional, dan tarif lapangan.">
        <button type="button" onclick="openTambahVenueModal()" class="btn btn-primary">
            <x-icon name="plus" class="h-4 w-4" />Tambah Venue
        </button>
        <a href="{{ route('venues.index') }}" target="_blank" class="btn btn-secondary">
            <x-icon name="external" class="h-4 w-4" />
            <span>Buka Katalog Publik</span>
        </a>
    </x-admin.page-header>

    {{-- Card Filter BERADA DI ATAS Tabel --}}
    <div class="card animate-fade-up mb-6 p-5">
        <div class="flex items-center justify-between border-b border-line pb-3 mb-4">
            <div class="flex items-center gap-2">
                <x-icon name="filter" class="h-4 w-4 text-brand" />
                <h3 class="text-sm font-bold text-ink">Filter & Pencarian Venue</h3>
            </div>
            <button type="button" onclick="resetVenueFilters()" class="text-xs text-muted hover:text-brand font-medium">Reset Filter</button>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label class="label text-xs font-semibold" for="filter-venue-search">Pencarian</label>
                <div class="relative">
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-subtle" />
                    <input type="search" id="filter-venue-search" oninput="applyVenueFilters()" placeholder="Cari nama venue, area, alamat..." class="input !py-2 !pl-9 text-xs w-full">
                </div>
            </div>
            <div>
                <label class="label text-xs font-semibold" for="filter-venue-sport">Cabang Olahraga</label>
                <select id="filter-venue-sport" onchange="applyVenueFilters()" class="input !py-2 text-xs w-full">
                    <option value="">Semua Olahraga</option>
                    @foreach ($sports as $sportKey => $sportName)
                        <option value="{{ $sportKey }}">{{ $sportName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label text-xs font-semibold" for="filter-venue-city">Kota / Wilayah</label>
                <select id="filter-venue-city" onchange="applyVenueFilters()" class="input !py-2 text-xs w-full">
                    <option value="">Semua Kota</option>
                    @foreach ($cities as $cityItem)
                        <option value="{{ $cityItem }}">{{ $cityItem }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label text-xs font-semibold" for="filter-venue-status">Status Operasional</label>
                <select id="filter-venue-status" onchange="applyVenueFilters()" class="input !py-2 text-xs w-full">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="maintenance">Pemeliharaan / Nonaktif</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Floating / Sticky Batch Actions Bar --}}
    <div id="venue-bulk-bar" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-40 items-center gap-3 bg-surface border border-line shadow-2xl px-5 py-3 rounded-2xl animate-slide-up">
        <span class="text-xs font-bold text-ink whitespace-nowrap">
            <span id="venue-bulk-count" class="tabular text-brand">0</span> venue dipilih
        </span>
        <span class="h-4 w-px bg-line"></span>
        <form method="POST" action="{{ route('admin.venues.bulk') }}" id="form-bulk-action" class="inline-flex items-center gap-2">
            @csrf
            <div id="bulk-inputs-container"></div>
            <button type="submit" name="action" value="activate" class="btn btn-secondary !py-1 !px-2.5 text-xs text-success hover:bg-success/10">
                <x-icon name="check-circle" class="h-3.5 w-3.5" />Aktifkan
            </button>
            <button type="submit" name="action" value="deactivate" class="btn btn-secondary !py-1 !px-2.5 text-xs text-warning hover:bg-warning/10">
                <x-icon name="alert" class="h-3.5 w-3.5" />Nonaktifkan
            </button>
            <button type="submit" name="action" value="delete" data-confirm="Apakah Anda yakin ingin menghapus venue yang dipilih?" data-confirm-title="Hapus Venue Terpilih" class="btn btn-secondary !py-1 !px-2.5 text-xs text-danger hover:bg-danger/10">
                <x-icon name="trash" class="h-3.5 w-3.5" />Hapus
            </button>
        </form>
    </div>

    {{-- Tabel Venue --}}
    @if (count($venues))
        <div class="card animate-fade-up overflow-hidden">
            <div class="overflow-x-auto">
                <table id="tabel-venue" class="data-table data-table-actions">
                    <thead>
                        <tr>
                            <th class="w-10 text-center">
                                <input type="checkbox" id="check-all-venues" onchange="toggleSelectAllVenues(this.checked)" class="rounded border-line text-brand focus:ring-brand" title="Pilih Semua">
                            </th>
                            <th>VENUE</th>
                            <th>LOKASI</th>
                            <th>JAM OPERASIONAL</th>
                            <th class="hidden 2xl:table-cell">FASILITAS</th>
                            <th>LAPANGAN</th>
                            <th>STATUS</th>
                            <th class="w-40 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($venues as $v)
                            <tr class="venue-row" data-sport="{{ $v['sport'] ?? '' }}" data-city="{{ $v['city'] ?? '' }}" data-status="{{ $v['status'] ?? 'active' }}" data-search="{{ strtolower(($v['name'] ?? '') . ' ' . ($v['area'] ?? '') . ' ' . ($v['city'] ?? '') . ' ' . ($v['address'] ?? '')) }}">
                                <td class="text-center">
                                    @if (!empty($v['id']))
                                        <input type="checkbox" class="venue-select-checkbox rounded border-line text-brand focus:ring-brand" value="{{ $v['id'] }}" onchange="handleVenueSelectChange(this)">
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="relative h-12 w-16 shrink-0 overflow-hidden rounded-lg bg-line">
                                            <img src="{{ $v['thumb_url'] ?? $v['image_url'] ?? asset($v['image'] ?? 'images/hero-arena.jpg') }}" alt="{{ $v['name'] }}" loading="lazy" class="h-full w-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-ink whitespace-nowrap">{{ $v['name'] }}</p>
                                            <div class="flex items-center gap-1.5 mt-0.5">
                                                <span class="inline-block rounded bg-brand/10 px-2 py-0.5 text-[10px] font-semibold text-brand">
                                                    {{ $v['sport_label'] ?? ucfirst($v['sport'] ?? '') }}
                                                </span>
                                                <span class="inline-flex items-center gap-0.5 text-[11px] font-semibold text-ink">
                                                    <x-icon name="star" class="h-3 w-3 text-warning" />
                                                    <span>{{ number_format((float) ($v['rating'] ?? 0), 1) }}</span>
                                                    <span class="text-muted font-normal">({{ $v['reviews_count'] ?? 0 }})</span>
                                                </span>
                                                @if (!empty($v['slug']))
                                                    <a href="{{ route('venues.show', $v['slug']) }}" target="_blank" class="text-[11px] text-muted hover:text-brand inline-flex items-center gap-0.5" title="Lihat di publik">
                                                        <span>Katalog</span>
                                                        <x-icon name="external" class="h-2.5 w-2.5" />
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="font-semibold text-ink whitespace-nowrap flex items-center gap-1">
                                        <x-icon name="pin" class="h-3.5 w-3.5 text-muted shrink-0" />
                                        {{ $v['area'] ?? '-' }}, {{ $v['city'] ?? '-' }}
                                    </p>
                                    <p class="text-xs text-muted max-w-[200px] truncate" title="{{ $v['address'] ?? '' }}">{{ $v['address'] ?? '-' }}</p>
                                    @if (!empty($v['latitude']) && !empty($v['longitude']))
                                        <span class="inline-flex items-center gap-1 text-[10px] text-brand font-mono mt-0.5">
                                            <x-icon name="map" class="h-3 w-3" />{{ number_format($v['latitude'], 4) }}, {{ number_format($v['longitude'], 4) }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="inline-flex items-center gap-1.5 text-xs text-ink font-medium whitespace-nowrap">
                                        <x-icon name="clock" class="h-3.5 w-3.5 text-muted" />
                                        {{ $v['open_hours_label'] ?? sprintf('%02d:00 - %02d:00', $v['open_hour'] ?? 8, $v['close_hour'] ?? 22) }}
                                    </span>
                                </td>
                                <td class="hidden 2xl:table-cell">
                                    <div class="flex flex-wrap gap-1 max-w-[220px]">
                                        @forelse (array_slice($v['facilities'] ?? [], 0, 3) as $f)
                                            <span class="inline-block rounded bg-canvas px-1.5 py-0.5 text-[10px] text-muted border border-line">{{ $f }}</span>
                                        @empty
                                            <span class="text-xs text-subtle">-</span>
                                        @endforelse
                                        @if (count($v['facilities'] ?? []) > 3)
                                            <span class="inline-block rounded bg-canvas px-1.5 py-0.5 text-[10px] font-semibold text-brand">+{{ count($v['facilities']) - 3 }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="whitespace-nowrap">
                                        <span class="tabular font-bold text-ink">{{ $v['courts'] ?? 0 }} Lapangan</span>
                                        @if (($v['price'] ?? 0) > 0)
                                            <p class="text-[11px] text-muted">Mulai {{ Format::rupiahCompact($v['price']) }}/jam</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if (!empty($v['id']))
                                        <form method="POST" action="{{ route('admin.venues.status', $v['id']) }}" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_active" value="{{ ($v['is_active'] ?? false) ? '0' : '1' }}">
                                            <button type="submit" class="inline-flex items-center gap-1.5 rounded px-2.5 py-1 text-xs font-semibold transition-transform active:scale-95 {{ ($v['is_active'] ?? false) ? 'bg-success/15 text-success hover:bg-success/25' : 'bg-warning/15 text-warning hover:bg-warning/25' }}" title="Klik untuk mengubah status">
                                                <span class="h-1.5 w-1.5 rounded-full {{ ($v['is_active'] ?? false) ? 'bg-success' : 'bg-warning' }}"></span>
                                                <span>{{ ($v['is_active'] ?? false) ? 'Aktif' : 'Pemeliharaan' }}</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded px-2.5 py-1 text-xs font-semibold bg-success/15 text-success">
                                            <span class="h-1.5 w-1.5 rounded-full bg-success"></span>
                                            <span>Aktif</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="inline-flex items-center justify-center gap-1 whitespace-nowrap">
                                        {{-- Tombol Buka di Publik --}}
                                        @if (!empty($v['slug']))
                                            <a href="{{ route('venues.show', $v['slug']) }}" target="_blank" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Buka detail venue di katalog publik" aria-label="Buka Publik">
                                                <x-icon name="external" class="h-4 w-4" />
                                            </a>
                                        @endif

                                        {{-- Tombol Detail --}}
                                        <button type="button" onclick="document.getElementById('modal-detail-venue-{{ $v['id'] }}').showModal()" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Lihat detail lengkap venue" aria-label="Detail">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </button>

                                        {{-- Tombol Edit --}}
                                        @if (!empty($v['id']))
                                            <button type="button" onclick="openEditVenueModal({{ $v['id'] }}, {{ $v['latitude'] ?? -7.2575 }}, {{ $v['longitude'] ?? 112.7521 }})" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Edit pengaturan venue & peta" aria-label="Edit">
                                                <x-icon name="edit" class="h-4 w-4" />
                                            </button>

                                            {{-- Tombol Kelola Lapangan --}}
                                            <button type="button" onclick="document.getElementById('modal-courts-venue-{{ $v['id'] }}').showModal()" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Kelola lapangan & tarif" aria-label="Kelola Lapangan">
                                                <x-icon name="calendar-check" class="h-4 w-4" />
                                            </button>

                                            {{-- Tombol Galeri Foto --}}
                                            <button type="button" onclick="document.getElementById('modal-gallery-venue-{{ $v['id'] }}').showModal()" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Kelola galeri foto" aria-label="Galeri Foto">
                                                <x-icon name="image" class="h-4 w-4" />
                                            </button>

                                            {{-- Tombol Hapus --}}
                                            <form method="POST" action="{{ route('admin.venues.destroy', $v['id']) }}" class="inline-block" data-confirm="Apakah Anda yakin ingin menghapus venue {{ $v['name'] }} beserta seluruh lapangannya?" data-confirm-title="Hapus Venue">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-ghost btn-icon !h-8 !w-8 text-muted hover:text-danger" title="Hapus venue" aria-label="Hapus">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div id="venues-empty-filter" class="hidden p-8 text-center">
                <x-admin.empty-state icon="search" title="Tidak ada hasil filter" text="Tidak ada venue yang cocok dengan kriteria pencarian atau filter yang Anda pilih." />
            </div>
            <x-admin.pagination :paginator="$paginator ?? null" />
        </div>

        {{-- Modals untuk Setiap Venue --}}
        @foreach ($venues as $v)
            {{-- 1. Modal Detail Venue --}}
            <dialog id="modal-detail-venue-{{ $v['id'] }}" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-3xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
                <div class="p-6">
                    <div class="flex items-center justify-between border-b border-line pb-4">
                        <div>
                            <h3 class="text-base font-bold text-ink">{{ $v['name'] }}</h3>
                            <p class="text-xs text-muted">{{ $v['sport_label'] ?? ucfirst($v['sport'] ?? '') }} &middot; {{ $v['city'] ?? 'Surabaya' }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if (!empty($v['slug']))
                                <a href="{{ route('venues.show', $v['slug']) }}" target="_blank" class="btn btn-secondary btn-sm inline-flex items-center gap-1.5 text-xs" title="Buka Halaman Detail Publik">
                                    <span>Buka di Publik</span>
                                    <x-icon name="external" class="h-3.5 w-3.5" />
                                </a>
                            @endif
                            <button type="button" onclick="document.getElementById('modal-detail-venue-{{ $v['id'] }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                                <x-icon name="close" class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 space-y-5 max-h-[70vh] overflow-y-auto pr-1">
                        {{-- Cover Image & Quick Info --}}
                        <div class="relative h-48 w-full overflow-hidden rounded-xl bg-line">
                            <img src="{{ $v['image_url'] ?? asset($v['image'] ?? 'images/hero-arena.jpg') }}" alt="{{ $v['name'] }}" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <div class="absolute bottom-3 left-4 right-4 flex items-end justify-between text-white">
                                <div>
                                    <p class="text-sm font-bold">{{ $v['name'] }}</p>
                                    <p class="text-xs opacity-90">{{ $v['address'] ?? '-' }}</p>
                                </div>
                                @if (!empty($v['gmaps_url']))
                                    <a href="{{ $v['gmaps_url'] }}" target="_blank" class="btn btn-secondary btn-sm !bg-white/90 !text-ink !border-0 text-xs shadow">
                                        <x-icon name="external" class="h-3.5 w-3.5" />Buka Google Maps
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Ringkasan Operasional --}}
                        <div class="grid gap-3 sm:grid-cols-4">
                            <div class="rounded-xl border border-line bg-canvas/40 p-3">
                                <span class="text-[11px] text-muted block">Jam Operasional</span>
                                <span class="text-xs font-bold text-ink mt-0.5 block">{{ $v['open_hours_label'] ?? '08:00 - 22:00' }}</span>
                            </div>
                            <div class="rounded-xl border border-line bg-canvas/40 p-3">
                                <span class="text-[11px] text-muted block">Jumlah Lapangan</span>
                                <span class="text-xs font-bold text-ink mt-0.5 block">{{ count($v['courts_list'] ?? []) }} Lapangan</span>
                            </div>
                            <div class="rounded-xl border border-line bg-canvas/40 p-3">
                                <span class="text-[11px] text-muted block">Rating Venue</span>
                                <div class="flex items-center gap-1 mt-0.5">
                                    <x-icon name="star" class="h-3.5 w-3.5 text-warning shrink-0" />
                                    <span class="text-xs font-bold text-ink">{{ number_format((float) ($v['rating'] ?? 0), 1) }}</span>
                                    <span class="text-[11px] text-muted">({{ $v['reviews_count'] ?? 0 }} ulasan)</span>
                                </div>
                            </div>
                            <div class="rounded-xl border border-line bg-canvas/40 p-3">
                                <span class="text-[11px] text-muted block">Status Operasional</span>
                                <span class="text-xs font-bold mt-0.5 block {{ ($v['is_active'] ?? false) ? 'text-success' : 'text-warning' }}">
                                    {{ ($v['is_active'] ?? false) ? 'Aktif' : 'Pemeliharaan' }}
                                </span>
                            </div>
                        </div>

                        {{-- Fasilitas --}}
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-muted mb-2">Fasilitas Venue</h4>
                            <div class="flex flex-wrap gap-1.5">
                                @forelse ($v['facilities'] ?? [] as $fac)
                                    <span class="inline-flex items-center gap-1 rounded-lg border border-line bg-canvas px-2.5 py-1 text-xs text-ink font-medium">
                                        <x-icon name="check-circle" class="h-3 w-3 text-brand" />
                                        {{ $fac }}
                                    </span>
                                @empty
                                    <span class="text-xs text-muted">Belum ada fasilitas tercatat.</span>
                                @endforelse
                            </div>
                        </div>

                        {{-- Peraturan --}}
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-muted mb-2">Peraturan Venue</h4>
                            <ul class="space-y-1.5 text-xs text-ink">
                                @forelse ($v['rules'] ?? [] as $rule)
                                    <li class="flex items-start gap-2">
                                        <span class="text-brand font-bold">&bull;</span>
                                        <span>{{ $rule }}</span>
                                    </li>
                                @empty
                                    <li class="text-muted">Gunakan sepatu olahraga yang sesuai dan jaga ketertiban.</li>
                                @endforelse
                            </ul>
                        </div>

                        {{-- Daftar Lapangan --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-muted">Daftar Lapangan & Tarif</h4>
                                @if (!empty($v['id']))
                                    <button type="button" onclick="document.getElementById('modal-detail-venue-{{ $v['id'] }}').close(); document.getElementById('modal-courts-venue-{{ $v['id'] }}').showModal()" class="text-xs text-brand hover:underline font-medium">
                                        Kelola Lapangan &rarr;
                                    </button>
                                @endif
                            </div>
                            <div class="rounded-xl border border-line overflow-hidden">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-canvas border-b border-line text-muted font-semibold">
                                        <tr>
                                            <th class="p-2.5">Nama Lapangan</th>
                                            <th class="p-2.5">Lantai</th>
                                            <th class="p-2.5">Ukuran</th>
                                            <th class="p-2.5">Tarif / Jam</th>
                                            <th class="p-2.5">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-line">
                                        @forelse ($v['courts_list'] ?? [] as $c)
                                            <tr>
                                                <td class="p-2.5 font-bold text-ink">{{ $c->name ?? $c['name'] ?? 'Lapangan' }}</td>
                                                <td class="p-2.5 text-muted">{{ $c->surface ?? $c['surface'] ?? 'Vinyl' }}</td>
                                                <td class="p-2.5 text-muted">{{ $c->size ?? $c['size'] ?? 'Standar' }}</td>
                                                <td class="p-2.5 font-bold text-ink">{{ Format::rupiahCompact($c->price_per_hour ?? $c['price_per_hour'] ?? 100000) }}</td>
                                                <td class="p-2.5">
                                                    @if ($c->is_active ?? $c['is_active'] ?? true)
                                                        <span class="badge badge-success text-[10px]">Aktif</span>
                                                    @else
                                                        <span class="badge badge-neutral text-[10px]">Pemeliharaan</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="p-4 text-center text-muted">Belum ada lapangan yang terdaftar.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                        {{-- Ulasan Customer --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-muted">
                                    Ulasan Customer ({{ count($v['reviews_list'] ?? []) }})
                                </h4>
                                <div class="inline-flex items-center gap-1 text-xs font-bold text-ink">
                                    <x-icon name="star" class="h-3.5 w-3.5 text-warning" />
                                    <span>{{ number_format((float) ($v['rating'] ?? 0), 1) }} / 5.0</span>
                                </div>
                            </div>

                            <div class="space-y-2.5">
                                @forelse ($v['reviews_list'] ?? [] as $rev)
                                    <div class="rounded-xl border border-line bg-canvas/40 p-3 {{ !($rev['is_visible'] ?? true) ? 'opacity-60' : '' }}">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs font-bold text-ink">{{ $rev['reviewer_name'] ?? 'Customer' }}</span>
                                                    <span class="inline-flex items-center gap-0.5 text-xs font-semibold text-warning">
                                                        @for ($star = 1; $star <= 5; $star++)
                                                            <x-icon name="star" class="h-3 w-3 {{ $star <= ($rev['rating'] ?? 0) ? 'text-warning' : 'text-line' }}" />
                                                        @endfor
                                                    </span>
                                                    @if (!($rev['is_visible'] ?? true))
                                                        <span class="badge badge-neutral text-[10px]">Disembunyikan</span>
                                                    @endif
                                                </div>
                                                @if (!empty($rev['created_at']))
                                                    <span class="text-[10px] text-muted">{{ $rev['created_at'] }}</span>
                                                @endif
                                            </div>

                                            @if (!empty($rev['id']))
                                                <div class="flex items-center gap-1 shrink-0">
                                                    <form method="POST" action="{{ route('admin.reviews.visibility', $rev['id']) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-ghost btn-icon !h-7 !w-7 text-muted hover:text-brand" title="{{ ($rev['is_visible'] ?? true) ? 'Sembunyikan ulasan' : 'Tampilkan ulasan' }}">
                                                            <x-icon name="{{ ($rev['is_visible'] ?? true) ? 'eye-off' : 'eye' }}" class="h-3.5 w-3.5" />
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.reviews.destroy', $rev['id']) }}" data-confirm="Hapus ulasan dari {{ $rev['reviewer_name'] ?? 'customer' }}?" data-confirm-title="Hapus Ulasan">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-ghost btn-icon !h-7 !w-7 text-muted hover:text-danger" title="Hapus ulasan">
                                                            <x-icon name="trash" class="h-3.5 w-3.5" />
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>

                                        @if (!empty($rev['comment']))
                                            <p class="mt-1.5 text-xs text-ink leading-relaxed">{{ $rev['comment'] }}</p>
                                        @endif
                                    </div>
                                @empty
                                    <div class="rounded-xl border border-line bg-canvas/40 p-4 text-center text-xs text-muted">
                                        Belum ada ulasan customer untuk venue ini.
                                    </div>
                             @endforelse
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-line pt-4">
                        @if (!empty($v['slug']))
                            <a href="{{ route('venues.show', $v['slug']) }}" target="_blank" class="btn btn-primary btn-sm inline-flex items-center gap-1.5">
                                <x-icon name="external" class="h-3.5 w-3.5" />
                                <span>Buka Halaman Detail Publik</span>
                            </a>
                        @else
                            <span></span>
                        @endif
                        <button type="button" onclick="document.getElementById('modal-detail-venue-{{ $v['id'] }}').close()" class="btn btn-secondary">Tutup</button>
                    </div>
                </div>
            </dialog>

            {{-- 2. Modal Edit Venue --}}
            @if (!empty($v['id']))
                <dialog id="modal-edit-venue-{{ $v['id'] }}" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
                    <form method="POST" action="{{ route('admin.venues.update', $v['id']) }}" enctype="multipart/form-data" class="p-6">
                        @csrf
                        @method('PUT')
                        <div class="flex items-center justify-between border-b border-line pb-4">
                            <div>
                                <h3 class="text-base font-bold text-ink">Edit Venue: {{ $v['name'] }}</h3>
                                <p class="text-xs text-muted">Perbarui data, titik lokasi peta, jam operasional, dan fasilitas</p>
                            </div>
                            <button type="button" onclick="document.getElementById('modal-edit-venue-{{ $v['id'] }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                                <x-icon name="close" class="h-4 w-4" />
                            </button>
                        </div>

                        <div class="mt-4 space-y-4 max-h-[65vh] overflow-y-auto pr-1">
                            {{-- Foto Cover Venue --}}
                            <div>
                                <label class="label text-xs font-semibold text-ink">Foto Cover Venue</label>
                                <div class="flex items-center gap-4">
                                    <div class="h-16 w-24 rounded-lg overflow-hidden border border-line bg-canvas shrink-0">
                                        <img id="preview-venue-edit-{{ $v['id'] }}" src="{{ $v['image_url'] ?? asset($v['image'] ?? 'images/hero-arena.jpg') }}" alt="{{ $v['name'] }}" class="h-full w-full object-cover">
                                    </div>
                                    <div class="flex-1">
                                        <input type="file" name="image" accept="image/png,image/jpeg,image/webp" onchange="previewAndCompressVenueImage(event, 'preview-venue-edit-{{ $v['id'] }}', 'compression-info-venue-edit-{{ $v['id'] }}')" class="input w-full text-xs !py-1.5">
                                        <p class="text-[11px] text-muted mt-1">Kosongkan jika tidak diubah. Format JPG, PNG, atau WEBP. Maksimal 5MB (otomatis dikompres web-optimized).</p>
                                        <p id="compression-info-venue-edit-{{ $v['id'] }}" class="text-[11px] text-success font-semibold mt-0.5 hidden"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="label text-xs font-semibold text-ink" for="edit-v-name-{{ $v['id'] }}">Nama Venue</label>
                                    <input id="edit-v-name-{{ $v['id'] }}" name="name" type="text" value="{{ $v['name'] }}" required class="input w-full text-sm">
                                </div>
                                <div>
                                    <label class="label text-xs font-semibold text-ink" for="edit-v-sport-{{ $v['id'] }}">Cabang Olahraga</label>
                                    <select id="edit-v-sport-{{ $v['id'] }}" name="sport" required class="input w-full text-sm">
                                        @foreach ($sports as $sKey => $sVal)
                                            <option value="{{ $sKey }}" @selected(($v['sport'] ?? '') === $sKey)>{{ $sVal }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="label text-xs font-semibold text-ink" for="edit-v-city-{{ $v['id'] }}">Kota</label>
                                    <input id="edit-v-city-{{ $v['id'] }}" name="city" type="text" value="{{ $v['city'] ?? 'Surabaya' }}" required class="input w-full text-sm">
                                </div>
                                <div>
                                    <label class="label text-xs font-semibold text-ink" for="edit-v-area-{{ $v['id'] }}">Area / Kecamatan</label>
                                    <input id="edit-v-area-{{ $v['id'] }}" name="area" type="text" value="{{ $v['area'] ?? '' }}" required class="input w-full text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="label text-xs font-semibold text-ink" for="edit-v-address-{{ $v['id'] }}">Alamat Lengkap</label>
                                <textarea id="edit-v-address-{{ $v['id'] }}" name="address" rows="2" required class="input w-full text-sm">{{ $v['address'] ?? '' }}</textarea>
                            </div>

                            {{-- Titik Lokasi Peta & Integrasi Google Maps --}}
                            <div class="rounded-xl border border-line p-3.5 bg-canvas/30 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <x-icon name="pin" class="h-4 w-4 text-brand" />
                                        <span class="text-xs font-bold text-ink">Titik Lokasi & Peta Venue</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" onclick="getCurrentLocation('edit-{{ $v['id'] }}')" class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand hover:underline">
                                            <x-icon name="crosshair" class="h-3.5 w-3.5" />
                                            <span>GPS Saya</span>
                                        </button>
                                        <a id="gmaps-preview-btn-edit-{{ $v['id'] }}" href="https://www.google.com/maps?q={{ $v['latitude'] ?? -7.2575 }},{{ $v['longitude'] ?? 112.7521 }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand hover:underline">
                                            <x-icon name="external" class="h-3.5 w-3.5" />
                                            <span>Buka Google Maps</span>
                                        </a>
                                    </div>
                                </div>

                                {{-- Opsi Tempel Link Google Maps / Koordinat --}}
                                <div>
                                    <label class="text-[11px] font-semibold text-ink block mb-1">
                                        Tempel Link Google Maps / Koordinat:
                                    </label>
                                    <div class="flex gap-2">
                                        <div class="relative flex-1">
                                            <input type="text"
                                                id="gmaps-link-input-edit-{{ $v['id'] }}"
                                                placeholder="Paste link Google Maps atau koordinat (contoh: https://maps.google.com/.../@-7.25,112.75 atau -7.2575, 112.7521)"
                                                class="input w-full text-xs !py-1.5 pl-8"
                                                oninput="handleGmapsLinkInput('edit-{{ $v['id'] }}')"
                                                onpaste="setTimeout(() => handleGmapsLinkInput('edit-{{ $v['id'] }}'), 50)">
                                            <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-muted">
                                                <x-icon name="map" class="h-3.5 w-3.5" />
                                            </span>
                                        </div>
                                        <button type="button" onclick="handleGmapsLinkInput('edit-{{ $v['id'] }}', true)" class="btn btn-secondary !py-1.5 !px-3 text-xs shrink-0 font-semibold text-brand">
                                            Terapkan
                                        </button>
                                    </div>
                                    <p id="gmaps-feedback-edit-{{ $v['id'] }}" class="text-[11px] mt-1 hidden"></p>
                                    <p class="text-[10px] text-muted mt-0.5">
                                        Tip: Buka Google Maps &rarr; klik kanan lokasi &rarr; klik koordinat untuk copy &rarr; paste di sini. Atau klik & geser pin langsung pada peta.
                                    </p>
                                </div>

                                {{-- Peta Interaktif Leaflet dengan Pin Akurat & Layer Satelit --}}
                                <div class="relative">
                                    <div id="map-edit-{{ $v['id'] }}" class="h-52 w-full rounded-lg border border-line"></div>
                                    <div class="absolute top-2 right-2 z-[400] flex bg-white/90 dark:bg-card/90 backdrop-blur rounded-lg shadow-sm border border-line p-0.5 text-[10px] font-medium">
                                        <button type="button" onclick="switchMapLayer('edit-{{ $v['id'] }}', 'osm')" id="btn-osm-edit-{{ $v['id'] }}" class="px-2 py-0.5 rounded bg-brand text-white font-semibold shadow-xs">Peta</button>
                                        <button type="button" onclick="switchMapLayer('edit-{{ $v['id'] }}', 'satellite')" id="btn-sat-edit-{{ $v['id'] }}" class="px-2 py-0.5 rounded text-muted hover:text-ink">Satelit</button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="text-[10px] text-muted block mb-0.5 font-semibold">Latitude</label>
                                        <input type="number" step="0.0000001" id="lat-edit-{{ $v['id'] }}" name="latitude" value="{{ $v['latitude'] ?? -7.2575 }}" onchange="handleManualCoordChange('edit-{{ $v['id'] }}')" class="input w-full text-xs font-mono !py-1">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-muted block mb-0.5 font-semibold">Longitude</label>
                                        <input type="number" step="0.0000001" id="lng-edit-{{ $v['id'] }}" name="longitude" value="{{ $v['longitude'] ?? 112.7521 }}" onchange="handleManualCoordChange('edit-{{ $v['id'] }}')" class="input w-full text-xs font-mono !py-1">
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-3">
                                <div>
                                    <label class="label text-xs font-semibold text-ink" for="edit-v-open-{{ $v['id'] }}">Jam Buka (0 - 23)</label>
                                    <input id="edit-v-open-{{ $v['id'] }}" name="open_hour" type="number" min="0" max="23" value="{{ $v['open_hour'] ?? 8 }}" required class="input w-full text-sm">
                                </div>
                                <div>
                                    <label class="label text-xs font-semibold text-ink" for="edit-v-close-{{ $v['id'] }}">Jam Tutup (1 - 24)</label>
                                    <input id="edit-v-close-{{ $v['id'] }}" name="close_hour" type="number" min="1" max="24" value="{{ $v['close_hour'] ?? 22 }}" required class="input w-full text-sm">
                                </div>
                                <div>
                                    <label class="label text-xs font-semibold text-ink" for="edit-v-status-{{ $v['id'] }}">Status Operasional</label>
                                    <select id="edit-v-status-{{ $v['id'] }}" name="is_active" required class="input w-full text-sm">
                                        <option value="1" @selected($v['is_active'] ?? false)>Aktif</option>
                                        <option value="0" @selected(!($v['is_active'] ?? false))>Pemeliharaan / Nonaktif</option>
                                    </select>
                                </div>
                                <label class="flex items-center gap-2 text-xs text-ink">
                                    <input type="hidden" name="is_partner" value="0">
                                    <input type="checkbox" name="is_partner" value="1" @checked($v['is_partner'] ?? true)>
                                    Mitra VenYou (bisa dipesan dan dibayar)
                                </label>
                            </div>

                            <div>
                                <label class="label text-xs font-semibold text-ink" for="edit-v-desc-{{ $v['id'] }}">Deskripsi</label>
                                <textarea id="edit-v-desc-{{ $v['id'] }}" name="description" rows="2" class="input w-full text-sm">{{ $v['description'] ?? '' }}</textarea>
                            </div>

                            {{-- Fasilitas Terstruktur (Chips & Kustom) --}}
                            @php
                                $existingFacs = $v['facilities'] ?? [];
                                $customFacs = array_values(array_diff($existingFacs, $standardFacilities));
                                $existingRules = $v['rules'] ?? [];
                                $customRules = array_values(array_diff($existingRules, $standardRules));
                            @endphp
                            <div class="space-y-2">
                                <label class="label text-xs font-semibold text-ink !mb-0">Fasilitas Venue</label>
                                <p class="text-[11px] text-muted">Pilih fasilitas yang tersedia atau ketik fasilitas unik:</p>
                                <div id="facilities-container-edit-{{ $v['id'] }}" class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach ($standardFacilities as $facOption)
                                        @php
                                            $hasFac = in_array($facOption, $existingFacs, true);
                                        @endphp
                                        <label class="facility-chip inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="facilities[]" value="{{ $facOption }}" @checked($hasFac) class="hidden">
                                            <span class="rounded-lg border border-line bg-canvas px-2.5 py-1 text-xs text-ink transition-colors select-none font-medium">
                                                {{ $facOption }}
                                            </span>
                                        </label>
                                    @endforeach
                                    @foreach ($customFacs as $cFac)
                                        <label class="facility-chip inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="facilities[]" value="{{ $cFac }}" checked class="hidden">
                                            <span class="rounded-lg border border-brand bg-brand text-white px-2.5 py-1 text-xs select-none font-medium inline-flex items-center gap-1.5 shadow-xs">
                                                <span>{{ $cFac }}</span>
                                                <button type="button" onclick="event.preventDefault(); event.stopPropagation(); this.closest('.facility-chip').remove();" class="text-white/80 hover:text-white rounded p-0.5 transition-colors" title="Hapus fasilitas">
                                                    <x-icon name="close" class="h-3 w-3" />
                                                </button>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="flex items-center gap-2 pt-1">
                                    <input type="text" id="input-custom-fac-edit-{{ $v['id'] }}" placeholder="Tambah fasilitas unik (contoh: Kolam Renang, Sauna, Rooftop Cafe)..." class="input !py-1.5 text-xs flex-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); addCustomChip('edit-{{ $v['id'] }}', 'fac');}">
                                    <button type="button" onclick="addCustomChip('edit-{{ $v['id'] }}', 'fac')" class="btn btn-secondary !py-1.5 !px-3 text-xs shrink-0 inline-flex items-center gap-1 font-semibold text-brand">
                                        <x-icon name="plus" class="h-3.5 w-3.5" />
                                        <span>Tambah</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Peraturan Terstruktur (Chips & Kustom) --}}
                            <div class="space-y-2">
                                <label class="label text-xs font-semibold text-ink !mb-0">Peraturan Venue</label>
                                <p class="text-[11px] text-muted">Pilih aturan baku atau ketik aturan khusus:</p>
                                <div id="rules-container-edit-{{ $v['id'] }}" class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach ($standardRules as $ruleOption)
                                        @php
                                            $hasRule = in_array($ruleOption, $existingRules, true);
                                        @endphp
                                        <label class="rule-chip inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="rules[]" value="{{ $ruleOption }}" @checked($hasRule) class="hidden">
                                            <span class="rounded-lg border border-line bg-canvas px-2.5 py-1 text-xs text-ink transition-colors select-none">
                                                {{ $ruleOption }}
                                            </span>
                                        </label>
                                    @endforeach
                                    @foreach ($customRules as $cRule)
                                        <label class="rule-chip inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="rules[]" value="{{ $cRule }}" checked class="hidden">
                                            <span class="rounded-lg border border-ink bg-ink text-white px-2.5 py-1 text-xs select-none inline-flex items-center gap-1.5 shadow-xs">
                                                <span>{{ $cRule }}</span>
                                                <button type="button" onclick="event.preventDefault(); event.stopPropagation(); this.closest('.rule-chip').remove();" class="text-white/80 hover:text-white rounded p-0.5 transition-colors" title="Hapus peraturan">
                                                    <x-icon name="close" class="h-3 w-3" />
                                                </button>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="flex items-center gap-2 pt-1">
                                    <input type="text" id="input-custom-rule-edit-{{ $v['id'] }}" placeholder="Tambah aturan khusus baru (contoh: Dilarang membawa makanan luar)..." class="input !py-1.5 text-xs flex-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); addCustomChip('edit-{{ $v['id'] }}', 'rule');}">
                                    <button type="button" onclick="addCustomChip('edit-{{ $v['id'] }}', 'rule')" class="btn btn-secondary !py-1.5 !px-3 text-xs shrink-0 inline-flex items-center gap-1 font-semibold text-ink">
                                        <x-icon name="plus" class="h-3.5 w-3.5" />
                                        <span>Tambah</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                            <button type="button" onclick="document.getElementById('modal-edit-venue-{{ $v['id'] }}').close()" class="btn btn-secondary">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </dialog>

                {{-- 3a. Modal Galeri Foto --}}
                @include('admin.venues._gallery-modal')

                {{-- 3. Modal Kelola Lapangan (Courts Management) --}}
                <dialog id="modal-courts-venue-{{ $v['id'] }}" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-3xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
                    <div class="p-6">
                        <div class="flex items-center justify-between border-b border-line pb-4">
                            <div>
                                <h3 class="text-base font-bold text-ink">Kelola Lapangan: {{ $v['name'] }}</h3>
                                <p class="text-xs text-muted">Daftar lapangan, spesifikasi jenis lantai, dan tarif sewa per jam</p>
                            </div>
                            <div class="flex items-center gap-2">
                                @if (!empty($v['slug']))
                                    <a href="{{ route('venues.show', $v['slug']) }}#jadwal" target="_blank" class="btn btn-secondary btn-sm inline-flex items-center gap-1.5 text-xs" title="Lihat jadwal di halaman publik">
                                        <span>Lihat Jadwal Publik</span>
                                        <x-icon name="external" class="h-3.5 w-3.5" />
                                    </a>
                                @endif
                                <button type="button" onclick="document.getElementById('modal-courts-venue-{{ $v['id'] }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                                    <x-icon name="close" class="h-4 w-4" />
                                </button>
                            </div>
                        </div>

                        <div class="mt-4 space-y-6 max-h-[70vh] overflow-y-auto pr-1">
                            {{-- Daftar Lapangan yang Sudah Ada --}}
                            <div class="rounded-xl border border-line overflow-hidden">
                                <div class="bg-canvas/50 px-4 py-2.5 border-b border-line flex items-center justify-between">
                                    <span class="text-xs font-bold text-ink uppercase tracking-wider">Daftar Lapangan Tersedia</span>
                                    <span class="text-xs text-muted">{{ count($v['courts_list'] ?? []) }} Unit Lapangan</span>
                                </div>
                                <div class="divide-y divide-line">
                                    @forelse ($v['courts_list'] ?? [] as $court)
                                        <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-canvas/40 transition-colors">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="font-bold text-ink text-sm">{{ $court->name }}</span>
                                                    @if ($court->is_active)
                                                        <span class="badge badge-success text-[10px]">Aktif</span>
                                                    @else
                                                        <span class="badge badge-neutral text-[10px]">Pemeliharaan</span>
                                                    @endif
                                                </div>
                                                <div class="flex items-center gap-3 text-xs text-muted mt-1">
                                                    <span>Lantai: <strong class="text-ink">{{ $court->surface }}</strong></span>
                                                    <span>&bull;</span>
                                                    <span>Ukuran: <strong class="text-ink">{{ $court->size }}</strong></span>
                                                    <span>&bull;</span>
                                                    <span>Tarif: <strong class="text-brand">{{ Format::rupiah($court->price_per_hour) }}/jam</strong></span>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                {{-- Toggle Status Lapangan --}}
                                                <form method="POST" action="{{ route('admin.courts.status', $court->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="is_active" value="{{ $court->is_active ? '0' : '1' }}">
                                                    <button type="submit" class="btn btn-secondary !py-1 !px-2 text-xs" title="Ubah status lapangan">
                                                        {{ $court->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>

                                                {{-- Hapus Lapangan --}}
                                                <form method="POST" action="{{ route('admin.courts.destroy', $court->id) }}" data-confirm="Apakah Anda yakin ingin menghapus lapangan {{ $court->name }}?" data-confirm-title="Hapus Lapangan">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-ghost btn-icon !h-8 !w-8 text-muted hover:text-danger" title="Hapus lapangan">
                                                        <x-icon name="trash" class="h-4 w-4" />
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="p-6 text-center text-muted text-xs">
                                            Belum ada lapangan yang terdaftar di venue ini. Tambahkan lapangan baru di bawah.
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            {{-- Form Tambah Lapangan Baru --}}
                            <div class="rounded-xl border border-line bg-canvas/30 p-4">
                                <h4 class="text-xs font-bold text-ink uppercase tracking-wider mb-3 flex items-center gap-1.5">
                                    <x-icon name="plus" class="h-3.5 w-3.5 text-brand" />
                                    <span>Tambah Lapangan Baru di Venue Ini</span>
                                </h4>
                                <form method="POST" action="{{ route('admin.venues.courts.store', $v['id']) }}" class="space-y-3">
                                    @csrf
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div>
                                            <label class="label text-xs font-semibold text-ink">Nama Lapangan</label>
                                            <input name="name" type="text" placeholder="Contoh: Lapangan 2 - Vinyl" required class="input w-full text-xs">
                                        </div>
                                        <div>
                                            <label class="label text-xs font-semibold text-ink">Jenis Lantai</label>
                                            <select name="surface" required class="input w-full text-xs">
                                                @foreach ($surfaceGroups as $groupName => $groupSurfaces)
                                                    <optgroup label="Standar {{ $groupName }}">
                                                        @foreach ($groupSurfaces as $surf)
                                                            <option value="{{ $surf }}">{{ $surf }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="grid gap-3 sm:grid-cols-3">
                                        <div>
                                            <label class="label text-xs font-semibold text-ink">Ukuran</label>
                                            <input name="size" type="text" value="Standar" placeholder="Contoh: Standar (25 x 15 m)" class="input w-full text-xs">
                                        </div>
                                        <div>
                                            <label class="label text-xs font-semibold text-ink">Tarif Sewa / Jam (Rp)</label>
                                            <input name="price_per_hour" type="number" min="10000" step="5000" value="100000" required class="input w-full text-xs font-mono">
                                        </div>
                                        <div>
                                            <label class="label text-xs font-semibold text-ink">Status Awal</label>
                                            <select name="is_active" class="input w-full text-xs">
                                                <option value="1">Aktif Siap Pakai</option>
                                                <option value="0">Pemeliharaan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="flex justify-end pt-2">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <x-icon name="plus" class="h-3.5 w-3.5" />Simpan Lapangan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                            <button type="button" onclick="document.getElementById('modal-courts-venue-{{ $v['id'] }}').close()" class="btn btn-secondary">Tutup</button>
                        </div>
                    </div>
                </dialog>
            @endif
        @endforeach

        {{-- 4. Modal Tambah Venue Baru (Lengkap dengan Peta & Fasilitas) --}}
        <dialog id="modal-tambah-venue" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
            <form method="POST" action="{{ route('admin.venues.store') }}" enctype="multipart/form-data" class="p-6">
                @csrf
                <div class="flex items-center justify-between border-b border-line pb-4">
                    <div>
                        <h3 class="text-base font-bold text-ink">Tambah Venue Baru</h3>
                        <p class="text-xs text-muted">Daftarkan venue, titik lokasi peta, jam operasional, dan lapangan utamanya</p>
                    </div>
                    <button type="button" onclick="document.getElementById('modal-tambah-venue').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                <div class="mt-4 space-y-4 max-h-[65vh] overflow-y-auto pr-1">
                    {{-- Upload Foto Cover --}}
                    <div>
                        <label class="label text-xs font-semibold text-ink">Foto Cover Venue</label>
                        <div class="flex items-center gap-4">
                            <div class="h-16 w-24 rounded-lg overflow-hidden border border-line bg-canvas shrink-0">
                                <img id="preview-venue-new" src="{{ asset('images/hero-arena.jpg') }}" alt="Preview" class="h-full w-full object-cover">
                            </div>
                            <div class="flex-1">
                                <input type="file" name="image" accept="image/png,image/jpeg,image/webp" onchange="previewAndCompressVenueImage(event, 'preview-venue-new', 'compression-info-venue-new')" class="input w-full text-xs !py-1.5">
                                <p class="text-[11px] text-muted mt-1">Format JPG, PNG, atau WEBP. Maksimal 5MB (otomatis dikompres web-optimized).</p>
                                <p id="compression-info-venue-new" class="text-[11px] text-success font-semibold mt-0.5 hidden"></p>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="new-v-name">Nama Venue</label>
                            <input id="new-v-name" name="name" type="text" placeholder="Contoh: Arena Futsal Juara" required class="input w-full text-sm">
                        </div>
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="new-v-sport">Cabang Olahraga</label>
                            <select id="new-v-sport" name="sport" required class="input w-full text-sm">
                                @foreach ($sports as $sKey => $sVal)
                                    <option value="{{ $sKey }}">{{ $sVal }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="new-v-city">Kota</label>
                            <input id="new-v-city" name="city" type="text" value="Surabaya" placeholder="Surabaya" required class="input w-full text-sm">
                        </div>
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="new-v-area">Area / Kecamatan</label>
                            <input id="new-v-area" name="area" type="text" placeholder="Contoh: Rungkut" required class="input w-full text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="label text-xs font-semibold text-ink" for="new-v-address">Alamat Lengkap</label>
                        <textarea id="new-v-address" name="address" rows="2" placeholder="Jl. Raya Rungkut No. 10" required class="input w-full text-sm"></textarea>
                    </div>

                    {{-- Titik Lokasi Peta & Integrasi Google Maps --}}
                    <div class="rounded-xl border border-line p-3.5 bg-canvas/30 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <x-icon name="pin" class="h-4 w-4 text-brand" />
                                <span class="text-xs font-bold text-ink">Titik Lokasi & Peta Venue</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="getCurrentLocation('new')" class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand hover:underline">
                                    <x-icon name="crosshair" class="h-3.5 w-3.5" />
                                    <span>GPS Saya</span>
                                </button>
                                <a id="gmaps-preview-btn-new" href="https://www.google.com/maps?q=-7.2575000,112.7521000" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand hover:underline">
                                    <x-icon name="external" class="h-3.5 w-3.5" />
                                    <span>Buka Google Maps</span>
                                </a>
                            </div>
                        </div>

                        {{-- Opsi Tempel Link Google Maps / Koordinat --}}
                        <div>
                            <label class="text-[11px] font-semibold text-ink block mb-1">
                                Tempel Link Google Maps / Koordinat:
                            </label>
                            <div class="flex gap-2">
                                <div class="relative flex-1">
                                    <input type="text"
                                        id="gmaps-link-input-new"
                                        placeholder="Paste link Google Maps atau koordinat (contoh: https://maps.google.com/.../@-7.25,112.75 atau -7.2575, 112.7521)"
                                        class="input w-full text-xs !py-1.5 pl-8"
                                        oninput="handleGmapsLinkInput('new')"
                                        onpaste="setTimeout(() => handleGmapsLinkInput('new'), 50)">
                                    <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-muted">
                                        <x-icon name="map" class="h-3.5 w-3.5" />
                                    </span>
                                </div>
                                <button type="button" onclick="handleGmapsLinkInput('new', true)" class="btn btn-secondary !py-1.5 !px-3 text-xs shrink-0 font-semibold text-brand">
                                    Terapkan
                                </button>
                            </div>
                            <p id="gmaps-feedback-new" class="text-[11px] mt-1 hidden"></p>
                            <p class="text-[10px] text-muted mt-0.5">
                                Tip: Buka Google Maps &rarr; klik kanan lokasi &rarr; klik koordinat untuk copy &rarr; paste di sini. Atau klik & geser pin langsung pada peta.
                            </p>
                        </div>

                        {{-- Peta Interaktif Leaflet dengan Pin Akurat & Layer Satelit --}}
                        <div class="relative">
                            <div id="map-new" class="h-52 w-full rounded-lg border border-line"></div>
                            <div class="absolute top-2 right-2 z-[400] flex bg-white/90 dark:bg-card/90 backdrop-blur rounded-lg shadow-sm border border-line p-0.5 text-[10px] font-medium">
                                <button type="button" onclick="switchMapLayer('new', 'osm')" id="btn-osm-new" class="px-2 py-0.5 rounded bg-brand text-white font-semibold shadow-xs">Peta</button>
                                <button type="button" onclick="switchMapLayer('new', 'satellite')" id="btn-sat-new" class="px-2 py-0.5 rounded text-muted hover:text-ink">Satelit</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-[10px] text-muted block mb-0.5 font-semibold">Latitude</label>
                                <input type="number" step="0.0000001" id="lat-new" name="latitude" value="-7.2575000" onchange="handleManualCoordChange('new')" class="input w-full text-xs font-mono !py-1">
                            </div>
                            <div>
                                <label class="text-[10px] text-muted block mb-0.5 font-semibold">Longitude</label>
                                <input type="number" step="0.0000001" id="lng-new" name="longitude" value="112.7521000" onchange="handleManualCoordChange('new')" class="input w-full text-xs font-mono !py-1">
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="new-v-open">Jam Buka (0 - 23)</label>
                            <input id="new-v-open" name="open_hour" type="number" min="0" max="23" value="8" required class="input w-full text-sm">
                        </div>
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="new-v-close">Jam Tutup (1 - 24)</label>
                            <input id="new-v-close" name="close_hour" type="number" min="1" max="24" value="22" required class="input w-full text-sm">
                        </div>
                        <div>
                            <label class="label text-xs font-semibold text-ink" for="new-v-status">Status Operasional</label>
                            <select id="new-v-status" name="is_active" required class="input w-full text-sm">
                                <option value="1">Aktif</option>
                                <option value="0">Pemeliharaan / Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="label text-xs font-semibold text-ink" for="new-v-desc">Deskripsi Venue</label>
                        <textarea id="new-v-desc" name="description" rows="2" class="input w-full text-sm" placeholder="Keterangan singkat fasilitas dan keunggulan venue"></textarea>
                    </div>

                    {{-- Fasilitas Terstruktur (Chips & Kustom) --}}
                    <div class="space-y-2">
                        <label class="label text-xs font-semibold text-ink !mb-0">Fasilitas Venue</label>
                        <p class="text-[11px] text-muted">Pilih fasilitas yang tersedia atau ketik fasilitas unik:</p>
                        <div id="facilities-container-new" class="flex flex-wrap gap-1.5 pt-1">
                            @foreach ($standardFacilities as $facOption)
                                <label class="facility-chip inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="facilities[]" value="{{ $facOption }}" @checked(in_array($facOption, ['Toilet Bersih', 'Parkir Mobil & Motor', 'WiFi Gratis'])) class="hidden">
                                    <span class="rounded-lg border border-line bg-canvas px-2.5 py-1 text-xs text-ink transition-colors select-none font-medium">
                                        {{ $facOption }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            <input type="text" id="input-custom-fac-new" placeholder="Tambah fasilitas unik (contoh: Kolam Renang, Sauna, Rooftop Cafe)..." class="input !py-1.5 text-xs flex-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); addCustomChip('new', 'fac');}">
                            <button type="button" onclick="addCustomChip('new', 'fac')" class="btn btn-secondary !py-1.5 !px-3 text-xs shrink-0 inline-flex items-center gap-1 font-semibold text-brand">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                <span>Tambah</span>
                            </button>
                        </div>
                    </div>

                    {{-- Peraturan Terstruktur (Chips & Kustom) --}}
                    <div class="space-y-2">
                        <label class="label text-xs font-semibold text-ink !mb-0">Peraturan Venue</label>
                        <p class="text-[11px] text-muted">Pilih aturan bermain di venue atau ketik aturan khusus:</p>
                        <div id="rules-container-new" class="flex flex-wrap gap-1.5 pt-1">
                            @foreach ($standardRules as $ruleOption)
                                <label class="rule-chip inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="rules[]" value="{{ $ruleOption }}" @checked(in_array($ruleOption, ['Wajib menggunakan sepatu olahraga yang sesuai', 'Dilarang merokok / vape di area lapangan'])) class="hidden">
                                    <span class="rounded-lg border border-line bg-canvas px-2.5 py-1 text-xs text-ink transition-colors select-none">
                                        {{ $ruleOption }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            <input type="text" id="input-custom-rule-new" placeholder="Tambah aturan khusus baru (contoh: Dilarang membawa makanan luar)..." class="input !py-1.5 text-xs flex-1" onkeydown="if(event.key==='Enter'){event.preventDefault(); addCustomChip('new', 'rule');}">
                            <button type="button" onclick="addCustomChip('new', 'rule')" class="btn btn-secondary !py-1.5 !px-3 text-xs shrink-0 inline-flex items-center gap-1 font-semibold text-ink">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                <span>Tambah</span>
                            </button>
                        </div>
                    </div>

                    {{-- Lapangan Awal --}}
                    <div class="border-t border-line pt-3 space-y-2.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-muted">Informasi Lapangan Utama (Unit Pertama)</h4>
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label class="label text-xs font-semibold text-ink">Nama Lapangan</label>
                                <input name="initial_court_name" type="text" value="Lapangan 1" class="input w-full text-xs">
                            </div>
                            <div>
                                <label class="label text-xs font-semibold text-ink">Jenis Lantai</label>
                                <select name="initial_court_surface" class="input w-full text-xs">
                                    @foreach ($surfaceGroups as $groupName => $groupSurfaces)
                                        <optgroup label="Standar {{ $groupName }}">
                                            @foreach ($groupSurfaces as $surf)
                                                <option value="{{ $surf }}">{{ $surf }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label text-xs font-semibold text-ink">Tarif Sewa / Jam (Rp)</label>
                                <input name="initial_court_price" type="number" value="100000" min="10000" step="5000" class="input w-full text-xs font-mono">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                    <button type="button" onclick="document.getElementById('modal-tambah-venue').close()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Daftarkan Venue</button>
                </div>
            </form>
        </dialog>
    @else
        <div class="card animate-fade-up">
            <x-admin.empty-state icon="building" title="Belum ada venue"
                                 text="Venue dan lapangan yang ditambahkan akan tampil di sini beserta detail dan pengaturannya." />
        </div>
    @endif

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
            // Filter Venue Tabel
            function applyVenueFilters() {
                const search = (document.getElementById('filter-venue-search')?.value || '').toLowerCase().trim();
                const sport = (document.getElementById('filter-venue-sport')?.value || '').toLowerCase().trim();
                const city = (document.getElementById('filter-venue-city')?.value || '').toLowerCase().trim();
                const status = (document.getElementById('filter-venue-status')?.value || '').toLowerCase().trim();

                const rows = document.querySelectorAll('#tabel-venue tbody tr.venue-row');
                let visibleCount = 0;

                rows.forEach(row => {
                    const rSearch = row.getAttribute('data-search') || '';
                    const rSport = row.getAttribute('data-sport') || '';
                    const rCity = row.getAttribute('data-city') || '';
                    const rStatus = row.getAttribute('data-status') || '';

                    const matchSearch = !search || rSearch.includes(search);
                    const matchSport = !sport || rSport === sport;
                    const matchCity = !city || rCity.toLowerCase() === city;
                    const matchStatus = !status || rStatus === status;

                    if (matchSearch && matchSport && matchCity && matchStatus) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                const emptyState = document.getElementById('venues-empty-filter');
                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            }

            function resetVenueFilters() {
                const s = document.getElementById('filter-venue-search'); if (s) s.value = '';
                const sp = document.getElementById('filter-venue-sport'); if (sp) sp.value = '';
                const c = document.getElementById('filter-venue-city'); if (c) c.value = '';
                const st = document.getElementById('filter-venue-status'); if (st) st.value = '';
                applyVenueFilters();
            }

            // Multi-Select Checkboxes & Bulk Action Bar
            function handleVenueSelectChange(checkbox) {
                const row = checkbox.closest('tr');
                if (row) {
                    row.classList.toggle('row-selected', checkbox.checked);
                }
                updateBulkBar();
            }

            function toggleSelectAllVenues(checked) {
                const checkboxes = document.querySelectorAll('.venue-select-checkbox');
                checkboxes.forEach(cb => {
                    if (cb.closest('tr').style.display !== 'none') {
                        cb.checked = checked;
                        cb.closest('tr').classList.toggle('row-selected', checked);
                    }
                });
                updateBulkBar();
            }

            function updateBulkBar() {
                const checked = Array.from(document.querySelectorAll('.venue-select-checkbox:checked'));
                const bulkBar = document.getElementById('venue-bulk-bar');
                const countSpan = document.getElementById('venue-bulk-count');
                const container = document.getElementById('bulk-inputs-container');

                if (countSpan) countSpan.textContent = checked.length;

                if (container) {
                    container.innerHTML = '';
                    checked.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = cb.value;
                        container.appendChild(input);
                    });
                }

                if (bulkBar) {
                    if (checked.length > 0) {
                        bulkBar.classList.remove('hidden');
                        bulkBar.classList.add('flex');
                    } else {
                        bulkBar.classList.add('hidden');
                        bulkBar.classList.remove('flex');
                    }
                }
            }

            // Preview & Kompresi Foto di Sisi Klien (Maksimal 5MB, kompres otomatis sebelum dikirim)
            function previewAndCompressVenueImage(event, targetImgId, infoId) {
                const input = event.target;
                if (!input.files || !input.files[0]) return;
                const file = input.files[0];

                const maxSizeBytes = 5 * 1024 * 1024; // 5 MB
                if (file.size > maxSizeBytes) {
                    window.notify ? window.notify('error', 'Ukuran file foto maksimal adalah 5MB.') : alert('Ukuran file foto maksimal adalah 5MB.');
                    input.value = '';
                    const infoElem = infoId ? document.getElementById(infoId) : null;
                    if (infoElem) {
                        infoElem.classList.add('hidden');
                        infoElem.textContent = '';
                    }
                    return;
                }

                const initialSizeKB = (file.size / 1024).toFixed(0);
                const infoElem = infoId ? document.getElementById(infoId) : null;
                const previewImg = document.getElementById(targetImgId);

                // Render preview langsung
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (previewImg) previewImg.src = e.target.result;

                    // Buat gambar off-screen untuk kompresi via Canvas
                    const img = new Image();
                    img.onload = function() {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');

                        const maxWidth = 1600;
                        const maxHeight = 1200;
                        let width = img.width;
                        let height = img.height;

                        if (width > maxWidth || height > maxHeight) {
                            const ratio = Math.min(maxWidth / width, maxHeight / height);
                            width = Math.round(width * ratio);
                            height = Math.round(height * ratio);
                        }

                        canvas.width = width;
                        canvas.height = height;
                        ctx.drawImage(img, 0, 0, width, height);

                        // Kompresi ke WebP jika didukung browser
                        canvas.toBlob(function(blob) {
                            if (!blob) return;

                            if (blob.size < file.size) {
                                try {
                                    const newFile = new File([blob], file.name.replace(/\.[^/.]+$/, "") + ".webp", {
                                        type: 'image/webp',
                                        lastModified: Date.now()
                                    });
                                    const dataTransfer = new DataTransfer();
                                    dataTransfer.items.add(newFile);
                                    input.files = dataTransfer.files;

                                    const compressedKB = (blob.size / 1024).toFixed(0);
                                    const savedPercent = Math.round((1 - (blob.size / file.size)) * 100);
                                    if (infoElem) {
                                        infoElem.textContent = `✓ Teroptimasi: ${initialSizeKB} KB → ${compressedKB} KB (Hemat ${savedPercent}%)`;
                                        infoElem.classList.remove('hidden');
                                    }
                                } catch (err) {
                                    if (infoElem) {
                                        infoElem.textContent = `✓ Foto siap diupload (${initialSizeKB} KB)`;
                                        infoElem.classList.remove('hidden');
                                    }
                                }
                            } else {
                                if (infoElem) {
                                    infoElem.textContent = `✓ Foto siap diupload (${initialSizeKB} KB)`;
                                    infoElem.classList.remove('hidden');
                                }
                            }
                        }, 'image/webp', 0.82);
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }

            function previewVenueImage(event, targetImgId) {
                previewAndCompressVenueImage(event, targetImgId, null);
            }

            // Inisialisasi & Manajemen Peta Leaflet dengan Pin Custom & Integrasi Google Maps
            const venueMaps = {};

            const venuePinIcon = L.divIcon({
                className: 'custom-venue-pin',
                html: `
                    <div style="position: relative; width: 32px; height: 40px; margin-left: -16px; margin-top: -40px;">
                        <svg viewBox="0 0 24 24" width="32" height="40" fill="none" style="filter: drop-shadow(0 3px 6px rgba(0,0,0,0.45));">
                            <path d="M12 2C7.58 2 4 5.58 4 10c0 5.25 8 12 8 12s8-6.75 8-12c0-4.42-3.58-8-8-8z" fill="#16a34a" stroke="#ffffff" stroke-width="1.8"/>
                            <circle cx="12" cy="10" r="3.5" fill="#ffffff"/>
                        </svg>
                    </div>
                `,
                iconSize: [32, 40],
                iconAnchor: [16, 40],
                popupAnchor: [0, -36]
            });

            function initVenueMap(contextId, initialLat, initialLng) {
                const containerId = 'map-' + contextId;
                const container = document.getElementById(containerId);
                if (!container) return;

                if (venueMaps[contextId]) {
                    setTimeout(() => {
                        venueMaps[contextId].map.invalidateSize();
                        if (initialLat && initialLng) {
                            updateVenueLocation(contextId, initialLat, initialLng, false);
                        }
                    }, 150);
                    return;
                }

                const lat = parseFloat(initialLat) || -7.2575;
                const lng = parseFloat(initialLng) || 112.7521;

                const map = L.map(containerId, {
                    zoomControl: true,
                    scrollWheelZoom: true,
                }).setView([lat, lng], 15);

                const osmLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                const satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    attribution: '&copy; Esri World Imagery'
                });

                const marker = L.marker([lat, lng], {
                    draggable: true,
                    icon: venuePinIcon
                }).addTo(map);

                marker.on('dragend', function(e) {
                    const pos = e.target.getLatLng();
                    applyCoordinatesToInputs(contextId, pos.lat, pos.lng);
                });

                map.on('click', function(e) {
                    marker.setLatLng(e.latlng);
                    applyCoordinatesToInputs(contextId, e.latlng.lat, e.latlng.lng);
                });

                venueMaps[contextId] = {
                    map,
                    marker,
                    osmLayer,
                    satLayer,
                    currentLayer: 'osm'
                };

                setTimeout(() => {
                    map.invalidateSize();
                }, 200);
            }

            function applyCoordinatesToInputs(contextId, lat, lng) {
                const latInput = document.getElementById('lat-' + contextId);
                const lngInput = document.getElementById('lng-' + contextId);
                const gmapsBtn = document.getElementById('gmaps-preview-btn-' + contextId);

                const fixedLat = parseFloat(lat).toFixed(7);
                const fixedLng = parseFloat(lng).toFixed(7);

                if (latInput) latInput.value = fixedLat;
                if (lngInput) lngInput.value = fixedLng;

                if (gmapsBtn) {
                    gmapsBtn.href = `https://www.google.com/maps?q=${fixedLat},${fixedLng}`;
                }
            }

            function updateVenueLocation(contextId, lat, lng, zoomIn = true) {
                const latNum = parseFloat(lat);
                const lngNum = parseFloat(lng);
                if (isNaN(latNum) || isNaN(lngNum)) return;

                applyCoordinatesToInputs(contextId, latNum, lngNum);

                if (venueMaps[contextId]) {
                    const { map, marker } = venueMaps[contextId];
                    marker.setLatLng([latNum, lngNum]);
                    if (zoomIn) {
                        map.setView([latNum, lngNum], 16, { animate: true });
                    } else {
                        map.panTo([latNum, lngNum], { animate: true });
                    }
                    map.invalidateSize();
                }
            }

            function handleGmapsLinkInput(contextId, isManualClick = false) {
                const inputElem = document.getElementById('gmaps-link-input-' + contextId);
                const feedbackElem = document.getElementById('gmaps-feedback-' + contextId);
                if (!inputElem) return;

                const val = inputElem.value.trim();
                if (!val) {
                    if (feedbackElem) {
                        feedbackElem.className = 'text-[11px] mt-1 hidden';
                        feedbackElem.textContent = '';
                    }
                    return;
                }

                // 1. Ekstraksi langsung via regex di sisi browser (prioritaskan pin lokasi !3d!4d dan q/query/ll sebelum pusat kamera @lat,lng)
                const patterns = [
                    /^(-?\d{1,2}(?:\.\d+)?)[,\s]+(-?\d{1,3}(?:\.\d+)?)$/,
                    /!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/,
                    /[?&](?:q|query|ll)=(-?\d+\.\d+),(-?\d+\.\d+)/,
                    /@(-?\d+\.\d+),(-?\d+\.\d+)/,
                    /(-?\d{1,2}\.\d{3,})[,\s]+(-?\d{1,3}\.\d{3,})/,
                ];

                let lat = null;
                let lng = null;

                for (const pattern of patterns) {
                    const match = val.match(pattern);
                    if (match) {
                        lat = parseFloat(match[1]);
                        lng = parseFloat(match[2]);
                        break;
                    }
                }

                if (lat !== null && lng !== null) {
                    updateVenueLocation(contextId, lat, lng, true);
                    if (feedbackElem) {
                        feedbackElem.className = 'text-[11px] mt-1 text-success font-semibold flex items-center gap-1';
                        feedbackElem.innerHTML = `<span>✓ Lokasi berhasil disinkronkan (${lat.toFixed(5)}, ${lng.toFixed(5)})</span>`;
                    }
                    return;
                }

                // Jika input adalah URL (seperti shortlink maps.app.goo.gl) dan belum ketemu regex
                if (val.startsWith('http://') || val.startsWith('https://')) {
                    if (feedbackElem) {
                        feedbackElem.className = 'text-[11px] mt-1 text-muted flex items-center gap-1';
                        feedbackElem.innerHTML = `<span>Memproses resolusi link Google Maps...</span>`;
                    }

                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                    fetch('{{ route("admin.venues.resolve-location") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ url: val })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success && data.lat && data.lng) {
                            updateVenueLocation(contextId, data.lat, data.lng, true);
                            if (feedbackElem) {
                                feedbackElem.className = 'text-[11px] mt-1 text-success font-semibold flex items-center gap-1';
                                feedbackElem.innerHTML = `<span>✓ Lokasi berhasil disinkronkan (${data.lat.toFixed(5)}, ${data.lng.toFixed(5)})</span>`;
                            }
                        } else {
                            if (feedbackElem) {
                                feedbackElem.className = 'text-[11px] mt-1 text-amber-600 font-medium';
                                feedbackElem.textContent = data.message || 'Koordinat tidak ditemukan pada link ini. Coba klik kanan titik lokasi di Google Maps lalu salin koordinatnya.';
                            }
                        }
                    })
                    .catch(() => {
                        if (feedbackElem) {
                            feedbackElem.className = 'text-[11px] mt-1 text-amber-600 font-medium';
                            feedbackElem.textContent = 'Gagal memproses link secara otomatis. Silakan salin angka koordinat (misal: -7.2575, 112.7521) dari Google Maps.';
                        }
                    });
                    return;
                }

                if (isManualClick && feedbackElem) {
                    feedbackElem.className = 'text-[11px] mt-1 text-amber-600 font-medium';
                    feedbackElem.textContent = 'Format tidak dikenali. Masukkan link Google Maps atau format koordinat seperti -7.2575, 112.7521.';
                }
            }

            function switchMapLayer(contextId, layerType) {
                const item = venueMaps[contextId];
                if (!item) return;

                const btnOsm = document.getElementById('btn-osm-' + contextId);
                const btnSat = document.getElementById('btn-sat-' + contextId);

                if (layerType === 'satellite') {
                    if (item.map.hasLayer(item.osmLayer)) item.map.removeLayer(item.osmLayer);
                    item.satLayer.addTo(item.map);
                    item.currentLayer = 'satellite';
                    if (btnSat) {
                        btnSat.className = 'px-2 py-0.5 rounded bg-brand text-white font-semibold shadow-xs';
                    }
                    if (btnOsm) {
                        btnOsm.className = 'px-2 py-0.5 rounded text-muted hover:text-ink';
                    }
                } else {
                    if (item.map.hasLayer(item.satLayer)) item.map.removeLayer(item.satLayer);
                    item.osmLayer.addTo(item.map);
                    item.currentLayer = 'osm';
                    if (btnOsm) {
                        btnOsm.className = 'px-2 py-0.5 rounded bg-brand text-white font-semibold shadow-xs';
                    }
                    if (btnSat) {
                        btnSat.className = 'px-2 py-0.5 rounded text-muted hover:text-ink';
                    }
                }
            }

            function getCurrentLocation(contextId) {
                const feedbackElem = document.getElementById('gmaps-feedback-' + contextId);
                if (!navigator.geolocation) {
                    window.notify ? window.notify('warning', 'Fitur Geolocation tidak didukung oleh browser Anda.') : alert('Fitur Geolocation tidak didukung oleh browser Anda.');
                    return;
                }

                if (feedbackElem) {
                    feedbackElem.className = 'text-[11px] mt-1 text-muted flex items-center gap-1';
                    feedbackElem.textContent = 'Mendeteksi titik GPS perangkat Anda...';
                }

                navigator.geolocation.getCurrentPosition(
                    function(pos) {
                        const lat = pos.coords.latitude;
                        const lng = pos.coords.longitude;
                        updateVenueLocation(contextId, lat, lng, true);
                        if (feedbackElem) {
                            feedbackElem.className = 'text-[11px] mt-1 text-success font-semibold flex items-center gap-1';
                            feedbackElem.textContent = `✓ Titik GPS berhasil diperoleh (${lat.toFixed(5)}, ${lng.toFixed(5)})`;
                        }
                    },
                    function(err) {
                        if (feedbackElem) {
                            feedbackElem.className = 'text-[11px] mt-1 text-amber-600 font-medium';
                            feedbackElem.textContent = 'Gagal mengakses GPS: ' + (err.message || 'Izin ditolak atau sinyal lemah.');
                        }
                    },
                    { enableHighAccuracy: true, timeout: 8000 }
                );
            }

            function handleManualCoordChange(contextId) {
                const latInput = document.getElementById('lat-' + contextId);
                const lngInput = document.getElementById('lng-' + contextId);
                if (!latInput || !lngInput) return;

                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                if (!isNaN(lat) && !isNaN(lng)) {
                    updateVenueLocation(contextId, lat, lng, false);
                }
            }

            function openTambahVenueModal() {
                const modal = document.getElementById('modal-tambah-venue');
                if (!modal) return;
                modal.showModal();

                setTimeout(() => {
                    initVenueMap('new', -7.2575, 112.7521);
                }, 150);
            }

            @if (session('open_gallery'))
                document.addEventListener('DOMContentLoaded', () => {
                    document.getElementById('modal-gallery-venue-{{ (int) session('open_gallery') }}')?.showModal();
                });
            @endif

            function openEditVenueModal(venueId, lat, lng) {
                const modal = document.getElementById('modal-edit-venue-' + venueId);
                if (!modal) return;
                modal.showModal();

                setTimeout(() => {
                    initVenueMap('edit-' + venueId, lat || -7.2575, lng || 112.7521);
                }, 150);
            }

            // Tambah Chip Kustom untuk Fasilitas / Peraturan
            function addCustomChip(contextId, type) {
                const inputId = type === 'fac' ? 'input-custom-fac-' + contextId : 'input-custom-rule-' + contextId;
                const containerId = type === 'fac' ? 'facilities-container-' + contextId : 'rules-container-' + contextId;
                const inputName = type === 'fac' ? 'facilities[]' : 'rules[]';
                const chipClass = type === 'fac' ? 'facility-chip' : 'rule-chip';

                const input = document.getElementById(inputId);
                const container = document.getElementById(containerId);
                if (!input || !container) return;

                const val = input.value.trim();
                if (!val) return;

                // Cek apakah sudah ada chip dengan value yang sama di container
                const existingInput = container.querySelector(`input[name="${inputName}"][value="${val}"]`);
                if (existingInput) {
                    existingInput.checked = true;
                    input.value = '';
                    return;
                }

                // Buat chip baru
                const label = document.createElement('label');
                label.className = `${chipClass} inline-flex items-center cursor-pointer`;
                label.innerHTML = `
                    <input type="checkbox" name="${inputName}" value="${val.replace(/"/g, '&quot;')}" checked class="hidden">
                    <span class="rounded-lg border border-line bg-canvas px-2.5 py-1 text-xs text-ink transition-colors select-none font-medium inline-flex items-center gap-1.5 shadow-xs">
                        <span>${val}</span>
                        <button type="button" onclick="event.preventDefault(); event.stopPropagation(); this.closest('.${chipClass}').remove();" class="text-muted hover:text-danger rounded p-0.5 transition-colors" title="Hapus">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </span>
                `;

                container.appendChild(label);
                input.value = '';
                input.focus();
            }
        </script>
    @endpush
@endsection
