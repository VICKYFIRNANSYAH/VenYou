@extends('layouts.admin')

@section('title', 'Venue & Lapangan')

@section('content')
    @php use App\Support\Format; @endphp

    <x-admin.page-header title="Venue & Lapangan" subtitle="Kelola lokasi, cabang olahraga, fasilitas, jam operasional, dan tarif lapangan." :crumbs="['Operasional']">
        <button type="button" onclick="document.getElementById('modal-tambah-venue').showModal()" class="btn btn-primary">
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
                <label class="label" for="filter-venue-search">Pencarian</label>
                <div class="relative">
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-subtle" />
                    <input type="search" id="filter-venue-search" oninput="applyVenueFilters()" placeholder="Cari nama venue, area, alamat..." class="input !py-2 !pl-9 text-xs w-full">
                </div>
            </div>
            <div>
                <label class="label" for="filter-venue-sport">Cabang Olahraga</label>
                <select id="filter-venue-sport" onchange="applyVenueFilters()" class="input !py-2 text-xs w-full">
                    <option value="">Semua Olahraga</option>
                    @foreach ($sports as $sportKey => $sportName)
                        <option value="{{ $sportKey }}">{{ $sportName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label" for="filter-venue-city">Kota / Wilayah</label>
                <select id="filter-venue-city" onchange="applyVenueFilters()" class="input !py-2 text-xs w-full">
                    <option value="">Semua Kota</option>
                    @foreach ($cities as $cityItem)
                        <option value="{{ $cityItem }}">{{ $cityItem }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label" for="filter-venue-status">Status Operasional</label>
                <select id="filter-venue-status" onchange="applyVenueFilters()" class="input !py-2 text-xs w-full">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="maintenance">Pemeliharaan</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Tabel Venue --}}
    @if (count($venues))
        <div class="card animate-fade-up overflow-hidden">
            <div class="overflow-x-auto">
                <table id="tabel-venue" class="data-table">
                    <thead>
                        <tr>
                            <th>VENUE</th>
                            <th>LOKASI</th>
                            <th>JAM OPERASIONAL</th>
                            <th>FASILITAS</th>
                            <th>LAPANGAN</th>
                            <th>STATUS</th>
                            <th class="w-36 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($venues as $v)
                            <tr class="venue-row" data-sport="{{ $v['sport'] ?? '' }}" data-city="{{ $v['city'] ?? '' }}" data-status="{{ $v['status'] ?? 'active' }}" data-search="{{ strtolower(($v['name'] ?? '') . ' ' . ($v['area'] ?? '') . ' ' . ($v['city'] ?? '') . ' ' . ($v['address'] ?? '')) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="relative h-12 w-16 shrink-0 overflow-hidden rounded-lg bg-line">
                                            <img src="{{ asset($v['image']) }}" alt="{{ $v['name'] }}" loading="lazy" class="h-full w-full object-cover">
                                        </div>
                                        <div>
                                            <p class="font-bold text-ink whitespace-nowrap">{{ $v['name'] }}</p>
                                            <span class="inline-block mt-0.5 rounded-full bg-brand/10 px-2 py-0.5 text-[10px] font-semibold text-brand">
                                                {{ $v['sport_label'] ?? ucfirst($v['sport'] ?? '') }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="font-semibold text-ink whitespace-nowrap flex items-center gap-1">
                                        <x-icon name="pin" class="h-3.5 w-3.5 text-muted shrink-0" />
                                        {{ $v['area'] ?? '-' }}, {{ $v['city'] ?? '-' }}
                                    </p>
                                    <p class="text-[11px] text-muted max-w-xs truncate mt-0.5" title="{{ $v['address'] ?? '' }}">
                                        {{ $v['address'] ?? '-' }}
                                    </p>
                                </td>
                                <td class="whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-ink">
                                        <x-icon name="clock" class="h-3.5 w-3.5 text-muted" />
                                        {{ $v['open_hours_label'] ?? ((isset($v['open_hour']) ? $v['open_hour'] : 8) . ':00 - ' . (isset($v['close_hour']) ? $v['close_hour'] : 22) . ':00') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex flex-wrap gap-1 max-w-xs">
                                        @if (!empty($v['facilities']) && is_array($v['facilities']))
                                            @foreach (array_slice($v['facilities'], 0, 3) as $fac)
                                                <span class="rounded bg-canvas px-1.5 py-0.5 text-[10px] text-muted border border-line">{{ $fac }}</span>
                                            @endforeach
                                            @if (count($v['facilities']) > 3)
                                                <span class="text-[10px] text-subtle">+{{ count($v['facilities']) - 3 }}</span>
                                            @endif
                                        @else
                                            <span class="text-xs text-subtle">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <p class="font-bold text-ink whitespace-nowrap">{{ $v['courts'] ?? 0 }} Lapangan</p>
                                    <p class="tabular text-xs text-muted">Mulai {{ Format::rupiahCompact($v['price'] ?? 0) }}/jam</p>
                                </td>
                                <td>
                                    <x-admin.status :value="$v['status']" />
                                </td>
                                <td class="text-center">
                                    <div class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                                        @if (!empty($v['id']))
                                            {{-- Detail Modal Button --}}
                                            <button type="button" onclick="document.getElementById('modal-detail-venue-{{ $v['id'] }}').showModal()" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Lihat detail venue" aria-label="Detail">
                                                <x-icon name="eye" class="h-4 w-4" />
                                            </button>

                                            {{-- Edit Settings Modal Button --}}
                                            <button type="button" onclick="document.getElementById('modal-edit-venue-{{ $v['id'] }}').showModal()" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Edit pengaturan venue" aria-label="Edit">
                                                <x-icon name="edit" class="h-4 w-4" />
                                            </button>

                                            {{-- External Link to Public Catalog --}}
                                            @if (!empty($v['slug']))
                                                <a href="{{ route('venues.show', $v['slug']) }}" target="_blank" class="btn btn-ghost btn-icon !h-8 !w-8 text-ink hover:text-brand" title="Buka di Katalog Publik" aria-label="Lihat di Katalog">
                                                    <x-icon name="external" class="h-4 w-4" />
                                                </a>
                                            @endif

                                            {{-- Delete Button --}}
                                            <form method="POST" action="{{ route('admin.venues.destroy', $v['id']) }}" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus venue {{ $v['name'] }}?');">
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
            <div id="venue-empty-filter" class="flex flex-col items-center px-6 py-14 text-center hidden">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-soft text-brand">
                    <x-icon name="search" class="h-6 w-6" />
                </span>
                <p class="mt-4 text-sm font-semibold text-ink">Tidak ada venue yang cocok</p>
                <p class="mt-1 max-w-sm text-xs leading-relaxed text-muted">Coba ubah kata kunci pencarian atau reset filter di atas.</p>
            </div>
        </div>

        {{-- Modals Detail & Edit untuk Setiap Venue --}}
        @foreach ($venues as $v)
            @if (!empty($v['id']))
                {{-- Modal Detail Venue (Lengkap Sesuai Publik) --}}
                <dialog id="modal-detail-venue-{{ $v['id'] }}" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
                    <div class="p-6">
                        <div class="flex items-center justify-between border-b border-line pb-4">
                            <div>
                                <h3 class="text-base font-bold text-ink">Detail Venue & Lapangan</h3>
                                <p class="text-xs text-muted">{{ $v['name'] }} &bull; {{ $v['sport_label'] ?? ucfirst($v['sport'] ?? '') }}</p>
                            </div>
                            <button type="button" onclick="document.getElementById('modal-detail-venue-{{ $v['id'] }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                                <x-icon name="close" class="h-4 w-4" />
                            </button>
                        </div>

                        <div class="mt-5 space-y-5 max-h-[65vh] overflow-y-auto pr-1">
                            <div class="relative h-48 w-full overflow-hidden rounded-xl bg-line">
                                <img src="{{ asset($v['image']) }}" alt="{{ $v['name'] }}" class="h-full w-full object-cover">
                                <div class="absolute inset-0 bg-linear-to-t from-black/60 via-transparent to-transparent"></div>
                                <div class="absolute bottom-3 left-3 right-3 flex items-end justify-between text-white">
                                    <div>
                                        <h4 class="text-lg font-bold">{{ $v['name'] }}</h4>
                                        <p class="text-xs text-white/80 flex items-center gap-1"><x-icon name="pin" class="h-3 w-3" />{{ $v['address'] }}</p>
                                    </div>
                                    <span class="rounded-full bg-surface/90 px-2.5 py-1 text-xs font-semibold text-ink backdrop-blur">
                                        ⭐ {{ $v['rating'] ?? 5.0 }} ({{ $v['reviews_count'] ?? 0 }} ulasan)
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 rounded-xl border border-line bg-canvas p-3.5 text-xs">
                                <div>
                                    <span class="text-muted block">Olahraga</span>
                                    <span class="font-semibold text-ink mt-0.5 block">{{ $v['sport_label'] ?? ucfirst($v['sport']) }}</span>
                                </div>
                                <div>
                                    <span class="text-muted block">Jam Operasional</span>
                                    <span class="font-semibold text-ink mt-0.5 block">{{ $v['open_hours_label'] ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-muted block">Total Lapangan</span>
                                    <span class="font-semibold text-ink mt-0.5 block">{{ $v['courts'] ?? 0 }} Lapangan</span>
                                </div>
                                <div>
                                    <span class="text-muted block">Status Venue</span>
                                    <span class="font-semibold mt-0.5 block {{ ($v['status'] ?? '') === 'active' ? 'text-success' : 'text-warning' }}">
                                        {{ ($v['status'] ?? '') === 'active' ? 'Aktif' : 'Pemeliharaan' }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                <h5 class="text-xs font-bold uppercase tracking-wider text-muted mb-1.5">Deskripsi Venue</h5>
                                <p class="text-xs text-ink leading-relaxed">{{ $v['description'] ?? 'Belum ada deskripsi.' }}</p>
                            </div>

                            <div>
                                <h5 class="text-xs font-bold uppercase tracking-wider text-muted mb-2">Fasilitas</h5>
                                <div class="flex flex-wrap gap-1.5">
                                    @if (!empty($v['facilities']) && is_array($v['facilities']))
                                        @foreach ($v['facilities'] as $fac)
                                            <span class="rounded-lg border border-line bg-surface px-2.5 py-1 text-xs font-medium text-ink flex items-center gap-1.5">
                                                <x-icon name="check-circle" class="h-3.5 w-3.5 text-brand" />
                                                {{ $fac }}
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="text-xs text-muted">Tidak ada fasilitas terdaftar.</span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <h5 class="text-xs font-bold uppercase tracking-wider text-muted mb-2">Peraturan Venue (Rules)</h5>
                                @if (!empty($v['rules']) && is_array($v['rules']))
                                    <ul class="list-disc list-inside space-y-1 text-xs text-muted">
                                        @foreach ($v['rules'] as $rule)
                                            <li>{{ $rule }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-xs text-muted">Tidak ada peraturan khusus.</p>
                                @endif
                            </div>

                            {{-- Daftar Lapangan di Venue Ini --}}
                            <div>
                                <h5 class="text-xs font-bold uppercase tracking-wider text-muted mb-2">Daftar Lapangan (Courts)</h5>
                                @if (!empty($v['courts_list']) && count($v['courts_list']))
                                    <div class="overflow-x-auto rounded-xl border border-line">
                                        <table class="data-table !my-0 text-xs">
                                            <thead>
                                                <tr>
                                                    <th>Nama Lapangan</th>
                                                    <th>Lantai (Surface)</th>
                                                    <th>Ukuran</th>
                                                    <th class="text-right">Tarif per Jam</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($v['courts_list'] as $court)
                                                    <tr>
                                                        <td class="font-semibold text-ink">{{ $court->name }}</td>
                                                        <td>{{ $court->surface ?? 'Standar' }}</td>
                                                        <td>{{ $court->size ?? 'Standar' }}</td>
                                                        <td class="text-right font-bold text-ink">{{ Format::rupiah($court->price_per_hour) }}</td>
                                                        <td>
                                                            <span class="badge {{ $court->is_active ? 'badge-success' : 'badge-neutral' }}">
                                                                {{ $court->is_active ? 'Aktif' : 'Nonaktif' }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p class="text-xs text-muted">Belum ada lapangan terdaftar untuk venue ini.</p>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-line pt-4">
                            @if (!empty($v['slug']))
                                <a href="{{ route('venues.show', $v['slug']) }}" target="_blank" class="btn btn-secondary btn-sm">
                                    <x-icon name="external" class="h-3.5 w-3.5" />
                                    <span>Buka di Publik</span>
                                </a>
                            @else
                                <span></span>
                            @endif
                            <button type="button" onclick="document.getElementById('modal-detail-venue-{{ $v['id'] }}').close()" class="btn btn-secondary">Tutup</button>
                        </div>
                    </div>
                </dialog>

                {{-- Modal Edit Settingan Venue (Lengkap Sesuai Publik) --}}
                <dialog id="modal-edit-venue-{{ $v['id'] }}" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
                    <form method="POST" action="{{ route('admin.venues.update', $v['id']) }}" class="p-6">
                        @csrf
                        @method('PUT')
                        <div class="flex items-center justify-between border-b border-line pb-4">
                            <div>
                                <h3 class="text-base font-bold text-ink">Edit Pengaturan Venue</h3>
                                <p class="text-xs text-muted">Sesuaikan data venue yang tampil pada katalog publik</p>
                            </div>
                            <button type="button" onclick="document.getElementById('modal-edit-venue-{{ $v['id'] }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                                <x-icon name="close" class="h-4 w-4" />
                            </button>
                        </div>

                        <div class="mt-5 space-y-4 max-h-[65vh] overflow-y-auto pr-1">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="label" for="edit-v-name-{{ $v['id'] }}">Nama Venue</label>
                                    <input id="edit-v-name-{{ $v['id'] }}" name="name" type="text" value="{{ $v['name'] }}" required class="input w-full">
                                </div>
                                <div>
                                    <label class="label" for="edit-v-sport-{{ $v['id'] }}">Cabang Olahraga</label>
                                    <select id="edit-v-sport-{{ $v['id'] }}" name="sport" required class="input w-full">
                                        @foreach ($sports as $sKey => $sVal)
                                            <option value="{{ $sKey }}" @selected(($v['sport'] ?? '') === $sKey)>{{ $sVal }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="label" for="edit-v-city-{{ $v['id'] }}">Kota</label>
                                    <input id="edit-v-city-{{ $v['id'] }}" name="city" type="text" value="{{ $v['city'] }}" required class="input w-full">
                                </div>
                                <div>
                                    <label class="label" for="edit-v-area-{{ $v['id'] }}">Area / Kecamatan</label>
                                    <input id="edit-v-area-{{ $v['id'] }}" name="area" type="text" value="{{ $v['area'] }}" required class="input w-full">
                                </div>
                            </div>

                            <div>
                                <label class="label" for="edit-v-address-{{ $v['id'] }}">Alamat Lengkap</label>
                                <textarea id="edit-v-address-{{ $v['id'] }}" name="address" rows="2" required class="input w-full">{{ $v['address'] }}</textarea>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-3">
                                <div>
                                    <label class="label" for="edit-v-open-{{ $v['id'] }}">Jam Buka (0 - 23)</label>
                                    <input id="edit-v-open-{{ $v['id'] }}" name="open_hour" type="number" min="0" max="23" value="{{ $v['open_hour'] ?? 8 }}" required class="input w-full">
                                </div>
                                <div>
                                    <label class="label" for="edit-v-close-{{ $v['id'] }}">Jam Tutup (1 - 24)</label>
                                    <input id="edit-v-close-{{ $v['id'] }}" name="close_hour" type="number" min="1" max="24" value="{{ $v['close_hour'] ?? 22 }}" required class="input w-full">
                                </div>
                                <div>
                                    <label class="label" for="edit-v-status-{{ $v['id'] }}">Status Operasional</label>
                                    <select id="edit-v-status-{{ $v['id'] }}" name="is_active" required class="input w-full">
                                        <option value="1" @selected(!empty($v['is_active']))>Aktif</option>
                                        <option value="0" @selected(empty($v['is_active']))>Pemeliharaan (Tutup)</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="label" for="edit-v-desc-{{ $v['id'] }}">Deskripsi Venue</label>
                                <textarea id="edit-v-desc-{{ $v['id'] }}" name="description" rows="3" class="input w-full" placeholder="Keterangan singkat venue">{{ $v['description'] }}</textarea>
                            </div>

                            <div>
                                <label class="label" for="edit-v-facilities-{{ $v['id'] }}">Fasilitas (Pisahkan dengan koma)</label>
                                <input id="edit-v-facilities-{{ $v['id'] }}" name="facilities" type="text" value="{{ is_array($v['facilities']) ? implode(', ', $v['facilities']) : $v['facilities'] }}" class="input w-full" placeholder="Toilet, Parkir, Kantin, WiFi, Musholla">
                            </div>

                            <div>
                                <label class="label" for="edit-v-rules-{{ $v['id'] }}">Peraturan Venue (1 baris per aturan)</label>
                                <textarea id="edit-v-rules-{{ $v['id'] }}" name="rules" rows="3" class="input w-full" placeholder="Gunakan sepatu olahraga&#10;Dilarang merokok">{{ is_array($v['rules']) ? implode("\n", $v['rules']) : $v['rules'] }}</textarea>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                            <button type="button" onclick="document.getElementById('modal-edit-venue-{{ $v['id'] }}').close()" class="btn btn-secondary">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                        </div>
                    </form>
                </dialog>
            @endif
        @endforeach

        {{-- Modal Tambah Venue Baru --}}
        <dialog id="modal-tambah-venue" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-2xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
            <form method="POST" action="{{ route('admin.venues.store') }}" class="p-6">
                @csrf
                <div class="flex items-center justify-between border-b border-line pb-4">
                    <div>
                        <h3 class="text-base font-bold text-ink">Tambah Venue Baru</h3>
                        <p class="text-xs text-muted">Daftarkan venue dan lokasi baru ke dalam sistem</p>
                    </div>
                    <button type="button" onclick="document.getElementById('modal-tambah-venue').close()" class="btn btn-ghost btn-icon btn-sm text-muted">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                <div class="mt-5 space-y-4 max-h-[65vh] overflow-y-auto pr-1">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="new-v-name">Nama Venue</label>
                            <input id="new-v-name" name="name" type="text" placeholder="Contoh: GOR Futsal Prima" required class="input w-full">
                        </div>
                        <div>
                            <label class="label" for="new-v-sport">Cabang Olahraga</label>
                            <select id="new-v-sport" name="sport" required class="input w-full">
                                @foreach ($sports as $sKey => $sVal)
                                    <option value="{{ $sKey }}">{{ $sVal }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="new-v-city">Kota</label>
                            <input id="new-v-city" name="city" type="text" placeholder="Surabaya" required class="input w-full">
                        </div>
                        <div>
                            <label class="label" for="new-v-area">Area / Kecamatan</label>
                            <input id="new-v-area" name="area" type="text" placeholder="Rungkut" required class="input w-full">
                        </div>
                    </div>

                    <div>
                        <label class="label" for="new-v-address">Alamat Lengkap</label>
                        <textarea id="new-v-address" name="address" rows="2" placeholder="Jl. Raya Rungkut No. 10" required class="input w-full"></textarea>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="label" for="new-v-open">Jam Buka (0 - 23)</label>
                            <input id="new-v-open" name="open_hour" type="number" min="0" max="23" value="8" required class="input w-full">
                        </div>
                        <div>
                            <label class="label" for="new-v-close">Jam Tutup (1 - 24)</label>
                            <input id="new-v-close" name="close_hour" type="number" min="1" max="24" value="22" required class="input w-full">
                        </div>
                        <div>
                            <label class="label" for="new-v-status">Status Operasional</label>
                            <select id="new-v-status" name="is_active" required class="input w-full">
                                <option value="1">Aktif</option>
                                <option value="0">Pemeliharaan</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="label" for="new-v-desc">Deskripsi Venue</label>
                        <textarea id="new-v-desc" name="description" rows="3" class="input w-full" placeholder="Keterangan singkat mengenai fasilitas dan keunggulan venue"></textarea>
                    </div>

                    <div>
                        <label class="label" for="new-v-facilities">Fasilitas (Pisahkan dengan koma)</label>
                        <input id="new-v-facilities" name="facilities" type="text" value="Toilet, Parkir, Kantin, WiFi" class="input w-full">
                    </div>

                    <div>
                        <label class="label" for="new-v-rules">Peraturan Venue (1 baris per aturan)</label>
                        <textarea id="new-v-rules" name="rules" rows="2" class="input w-full" placeholder="Gunakan sepatu yang sesuai&#10;Dilarang merokok di dalam"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2 border-t border-line pt-4">
                    <button type="button" onclick="document.getElementById('modal-tambah-venue').close()" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Venue</button>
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
        <script>
            function applyVenueFilters() {
                const search = (document.getElementById('filter-venue-search')?.value || '').toLowerCase().trim();
                const sport = document.getElementById('filter-venue-sport')?.value || '';
                const city = document.getElementById('filter-venue-city')?.value || '';
                const status = document.getElementById('filter-venue-status')?.value || '';

                const rows = document.querySelectorAll('.venue-row');
                let visibleCount = 0;

                rows.forEach(row => {
                    const rSport = row.getAttribute('data-sport') || '';
                    const rCity = row.getAttribute('data-city') || '';
                    const rStatus = row.getAttribute('data-status') || '';
                    const rSearch = row.getAttribute('data-search') || '';

                    const matchSearch = !search || rSearch.includes(search);
                    const matchSport = !sport || rSport === sport;
                    const matchCity = !city || rCity === city;
                    const matchStatus = !status || rStatus === status;

                    if (matchSearch && matchSport && matchCity && matchStatus) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                const emptyState = document.getElementById('venue-empty-filter');
                if (emptyState) {
                    emptyState.style.display = (visibleCount === 0) ? 'flex' : 'none';
                }
            }

            function resetVenueFilters() {
                const s = document.getElementById('filter-venue-search');
                const sp = document.getElementById('filter-venue-sport');
                const c = document.getElementById('filter-venue-city');
                const st = document.getElementById('filter-venue-status');

                if (s) s.value = '';
                if (sp) sp.value = '';
                if (c) c.value = '';
                if (st) st.value = '';

                applyVenueFilters();
            }
        </script>
    @endpush
@endsection
