@extends('layouts.admin')

@section('title', 'Reservasi & Tiket')

@section('content')
    @php
        use App\Support\Format;
    @endphp

    <x-admin.page-header title="Reservasi & Tiket" subtitle="Pantau seluruh jadwal main, status kehadiran pemain via QR Code, dan verifikasi tiket masuk.">
        <button type="button" onclick="openQrScannerModal()" class="btn btn-primary inline-flex items-center gap-2 shadow-xs">
            <x-icon name="qr" class="h-4 w-4" />
            <span>Scan QR Reservasi</span>
        </button>
    </x-admin.page-header>

    {{-- Ringkasan Metrik Reservasi --}}
    <div id="booking-stats-wrapper" class="grid grid-cols-2 gap-3 sm:grid-cols-4 mb-6">
        <div class="card p-4 flex items-center gap-3.5 border-line">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand/10 text-brand">
                <x-icon name="calendar-check" class="h-5 w-5" />
            </div>
            <div>
                <p class="text-xs text-muted font-medium">Total Pesanan</p>
                <p class="text-xl font-bold text-ink tabular">{{ number_format($stats['total'] ?? 0) }}</p>
            </div>
        </div>

        <div class="card p-4 flex items-center gap-3.5 border-line">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-success/10 text-success">
                <x-icon name="check-circle" class="h-5 w-5" />
            </div>
            <div>
                <p class="text-xs text-muted font-medium">Terkonfirmasi (Lunas)</p>
                <p class="text-xl font-bold text-ink tabular">{{ number_format($stats['confirmed'] ?? 0) }}</p>
            </div>
        </div>

        <div class="card p-4 flex items-center gap-3.5 border-line">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand/10 text-brand">
                <x-icon name="user" class="h-5 w-5" />
            </div>
            <div>
                <p class="text-xs text-muted font-medium">Sudah Check-in</p>
                <p class="text-xl font-bold text-ink tabular">{{ number_format($stats['checked'] ?? 0) }}</p>
            </div>
        </div>

        <div class="card p-4 flex items-center gap-3.5 border-line">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600">
                <x-icon name="clock" class="h-5 w-5" />
            </div>
            <div>
                <p class="text-xs text-muted font-medium">Jadwal Hari Ini</p>
                <p class="text-xl font-bold text-ink tabular">{{ number_format($stats['today'] ?? 0) }}</p>
            </div>
        </div>
    </div>

    {{-- Filter & Parameter Pencarian --}}
    <div class="card p-4 mb-4">
        <form id="booking-filter-form" method="GET" action="{{ route('admin.bookings.index') }}" onsubmit="event.preventDefault(); applyBookingFilter();" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <input type="hidden" name="status" value="{{ $filters['status'] ?? 'all' }}">

            {{-- Cari teks --}}
            <div class="lg:col-span-2">
                <label class="text-[11px] font-semibold text-muted block mb-1">Cari Pemesan / Kode</label>
                <div class="relative">
                    <input type="text" id="booking-search-input" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari kode booking, nama, email, nomor HP..." class="input w-full text-xs !py-1.5 pl-8" autocomplete="off">
                    <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-muted">
                        <x-icon name="search" class="h-3.5 w-3.5" />
                    </span>
                </div>
            </div>

            {{-- Filter Venue --}}
            <div>
                <label class="text-[11px] font-semibold text-muted block mb-1">Lokasi Venue</label>
                <select name="venue_id" class="input w-full text-xs !py-1.5" onchange="applyBookingFilter()">
                    <option value="">Semua Venue</option>
                    @foreach ($venues as $v)
                        <option value="{{ $v->id }}" @selected(($filters['venue_id'] ?? '') == $v->id)>{{ $v->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Tanggal & Tombol --}}
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="text-[11px] font-semibold text-muted block mb-1">Waktu Main</label>
                    <select name="date" class="input w-full text-xs !py-1.5" onchange="applyBookingFilter()">
                        <option value="" @selected(empty($filters['date']))>Semua Jadwal</option>
                        <option value="today" @selected(($filters['date'] ?? '') === 'today')>Hari Ini</option>
                        <option value="tomorrow" @selected(($filters['date'] ?? '') === 'tomorrow')>Besok</option>
                        <option value="this_week" @selected(($filters['date'] ?? '') === 'this_week')>Minggu Ini</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary !py-1.5 !px-3 text-xs inline-flex items-center gap-1.5" title="Terapkan filter">
                    <span id="booking-filter-spinner" class="hidden animate-spin h-3 w-3 border-2 border-brand border-t-transparent rounded-full"></span>
                    <span>Filter</span>
                </button>
                @php
                    $hasActiveFilters = !empty($filters['search']) || (!empty($filters['status']) && $filters['status'] !== 'all') || !empty($filters['venue_id']) || !empty($filters['date']);
                @endphp
                <a href="{{ route('admin.bookings.index') }}" id="booking-filter-reset-btn" onclick="event.preventDefault(); resetBookingFilter();" class="btn btn-ghost !py-1.5 !px-2.5 text-xs text-danger {{ $hasActiveFilters ? '' : 'hidden' }}" title="Reset filter">
                    <x-icon name="x" class="h-3.5 w-3.5" />
                </a>
            </div>
        </form>
    </div>

    {{-- Tab Navigasi Status (Gaya Portal Rebate di Bawah Filter) --}}
    <div id="booking-tabs-wrapper" class="flex items-center gap-1.5 border-b border-line mb-4 overflow-x-auto text-xs font-semibold scrollbar-none">
        @php
            $currentStatus = $filters['status'] ?? 'all';
            $tabs = [
                'all' => ['label' => 'Semua', 'count' => $stats['total'] ?? 0],
                'checked' => ['label' => 'Sedang Bermain', 'count' => $stats['checked'] ?? 0],
                'confirmed' => ['label' => 'Pembayaran Lunas', 'count' => $stats['confirmed'] ?? 0],
                'pending' => ['label' => 'Menunggu Bayar', 'count' => $stats['pending'] ?? 0],
                'completed' => ['label' => 'Selesai', 'count' => $stats['completed'] ?? 0],
                'cancelled' => ['label' => 'Dibatalkan', 'count' => $stats['cancelled'] ?? 0],
            ];
        @endphp
        @foreach ($tabs as $key => $tab)
            @php
                $isActive = ($currentStatus === $key) || ($key === 'all' && (empty($currentStatus) || $currentStatus === 'all'));
                $queryParams = array_filter(array_merge(request()->query(), [
                    'status' => $key === 'all' ? null : $key,
                    'page' => null,
                ]));
                $url = route('admin.bookings.index', $queryParams);
            @endphp
            <a href="{{ $url }}"
               onclick="event.preventDefault(); switchBookingTab('{{ $key }}', '{{ $url }}');"
               class="px-3.5 py-2 -mb-px inline-flex items-center gap-2 transition-all duration-fast border-b-2 {{ $isActive ? 'border-brand text-brand font-bold bg-brand/5 rounded-t-md' : 'border-transparent text-muted hover:text-ink hover:border-line' }}">
                <span>{{ $tab['label'] }}</span>
                @if (($tab['count'] ?? 0) > 0)
                    <span class="rounded px-1.5 py-0.2 text-[10px] {{ $isActive ? 'bg-brand text-white font-bold' : 'bg-canvas text-muted border border-line' }}">{{ $tab['count'] }}</span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- Floating Bar Aksi Massal (Bulk Action) --}}
    <div id="booking-bulk-bar" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-40 hidden items-center gap-3 rounded-2xl bg-ink/90 text-white px-5 py-3 shadow-2xl backdrop-blur-md animate-slide-up border border-white/10">
        <span class="text-xs font-semibold">
            <span id="booking-bulk-count" class="text-brand font-bold mr-1">0</span> pesanan dipilih
        </span>
        <div class="h-4 w-px bg-white/20"></div>

        <form method="POST" action="{{ route('admin.bookings.bulk') }}" class="flex items-center gap-2" data-confirm="Apakah Anda yakin ingin memproses aksi massal pada pesanan yang dipilih?" data-confirm-title="Konfirmasi Aksi Massal">
            @csrf
            <div id="bulk-inputs-container"></div>
            <select name="action" required class="input text-xs !py-1 !bg-surface !text-ink border-0 rounded-lg">
                <option value="cancel">✕ Batalkan Pesanan</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm !py-1 text-xs">
                Terapkan
            </button>
        </form>
        <button type="button" onclick="toggleSelectAllBookings(false)" class="text-white/60 hover:text-white text-xs ml-1" title="Batal pilih">
            ✕
        </button>
    </div>

    {{-- Tabel Reservasi --}}
    <div id="booking-table-wrapper" class="transition-opacity duration-150">
        @if (count($rows))
            <div class="card animate-fade-up overflow-hidden">
                <div class="overflow-x-auto">
                    <table id="tabel-reservasi" class="data-table data-table-actions w-full">
                        <thead>
                            <tr>
                                <th class="w-8 text-center !px-3">
                                    <input type="checkbox" id="select-all-bookings" onchange="toggleSelectAllBookings(this.checked)" class="rounded border-line text-brand focus:ring-brand cursor-pointer" title="Pilih semua baris">
                                </th>
                                <th class="whitespace-nowrap">Kode Booking</th>
                                <th class="whitespace-nowrap">Customer</th>
                                <th>Venue & Lapangan</th>
                                <th class="whitespace-nowrap">Tanggal Main</th>
                                <th class="whitespace-nowrap">Jam Main</th>
                                <th class="text-right whitespace-nowrap">Total Biaya</th>
                                <th class="whitespace-nowrap">Status Tiket</th>
                                <th class="text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $b)
                                @php
                                    $bId = $b['id'] ?? $loop->iteration;
                                    $hasRealId = !empty($b['id']);
                                @endphp
                                <tr class="booking-row hover:bg-canvas/60 transition-colors" data-status="{{ $b['status'] }}">
                                    {{-- Checkbox --}}
                                    <td class="text-center !px-3">
                                        <input type="checkbox" value="{{ $bId }}" onchange="handleBookingSelectChange(this)" class="booking-select-checkbox rounded border-line text-brand focus:ring-brand cursor-pointer">
                                    </td>

                                    {{-- Kode Booking --}}
                                    <td class="whitespace-nowrap">
                                        <button type="button" onclick="openBookingDetailModal('{{ $bId }}')" class="font-mono text-xs font-bold text-ink hover:text-brand transition-colors whitespace-nowrap inline-flex items-center gap-1.5" title="Klik untuk lihat rincian">
                                            <span class="tracking-wide">{{ $b['code'] }}</span>
                                        </button>
                                    </td>

                                    {{-- Customer Info (Hanya Nama Saja) --}}
                                    <td class="whitespace-nowrap">
                                        <span class="font-semibold text-xs text-ink">{{ $b['customer'] }}</span>
                                    </td>

                                    {{-- Venue & Court --}}
                                    <td>
                                        <div class="font-medium text-xs text-ink whitespace-nowrap">{{ $b['venue'] }}</div>
                                        <div class="text-[11px] text-muted mt-0.5 whitespace-nowrap">
                                            {{ $b['court'] }}
                                        </div>
                                    </td>

                                    {{-- Tanggal Main --}}
                                    <td class="whitespace-nowrap">
                                        <span class="font-medium text-xs text-ink">{{ $b['date'] }}</span>
                                    </td>

                                    {{-- Jam Main --}}
                                    <td class="whitespace-nowrap">
                                        <span class="text-xs text-muted font-mono">{{ $b['time'] }}</span>
                                        <span class="block text-[11px] text-subtle font-mono 2xl:inline">({{ $b['duration'] ?? 1 }} jam)</span>
                                    </td>

                                    {{-- Total Biaya (Tanpa Lunas Gateway) --}}
                                    <td class="text-right whitespace-nowrap">
                                        <span class="tabular font-bold text-xs text-ink">{{ Format::rupiah($b['total']) }}</span>
                                    </td>

                                    {{-- Status Tiket --}}
                                    <td class="whitespace-nowrap">
                                        <x-admin.status :value="$b['status']" />
                                        @if (!empty($b['checked_in_at']))
                                            <p class="text-[10px] text-muted mt-0.5">Check-in: {{ $b['checked_in_at'] }}</p>
                                        @endif
                                    </td>

                                    {{-- Aksi Cepat (Tombol Langsung, Tanpa Titik Tiga) --}}
                                    <td class="text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5 justify-end">
                                            <button type="button" onclick="openBookingDetailModal('{{ $bId }}')" class="btn btn-ghost btn-xs text-ink hover:text-brand inline-flex items-center gap-1 !px-2.5 !py-1 rounded border border-line hover:border-brand/40 bg-surface shadow-2xs" title="Lihat rincian pemesanan">
                                                <x-icon name="eye" class="h-3.5 w-3.5 text-muted" />
                                                <span class="text-xs font-semibold">Rincian</span>
                                            </button>

                                            @if (in_array($b['status'], ['pending', 'confirmed']) && $hasRealId)
                                                <form method="POST" action="{{ route('admin.bookings.status', $bId) }}" class="inline-block" data-confirm="Apakah Anda yakin ingin membatalkan pesanan {{ $b['code'] }}? Slot lapangan akan dibuka kembali." data-confirm-title="Batalkan Pesanan">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="btn btn-ghost btn-xs text-danger hover:bg-danger/10 inline-flex items-center gap-1 !px-2.5 !py-1 rounded border border-line hover:border-danger/40 bg-surface shadow-2xs" title="Batalkan pesanan">
                                                        <x-icon name="x" class="h-3.5 w-3.5" />
                                                        <span class="text-xs font-semibold">Batal</span>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                {{-- Modal Detail & E-Tiket QR Code untuk Baris Ini --}}
                                <dialog id="modal-detail-booking-{{ $bId }}" class="modal">
                                    <div class="modal-box max-w-md p-0 overflow-hidden bg-surface rounded-2xl border border-line shadow-2xl">
                                        <div class="bg-brand p-5 text-white flex items-center justify-between">
                                            <div>
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-white/80">E-Tiket Reservasi</span>
                                                <h3 class="text-xl font-extrabold font-mono mt-0.5">{{ $b['code'] }}</h3>
                                            </div>
                                            <button type="button" onclick="document.getElementById('modal-detail-booking-{{ $bId }}').close()" class="text-white/80 hover:text-white text-sm p-1">
                                                ✕
                                            </button>
                                        </div>

                                        <div class="p-6 space-y-5">
                                            {{-- QR Code Display --}}
                                            <div class="bg-white p-4 rounded-xl border border-line flex flex-col items-center justify-center shadow-xs">
                                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($b['code']) }}" 
                                                     alt="QR Code {{ $b['code'] }}" 
                                                     class="h-44 w-44 object-contain"
                                                     loading="lazy">
                                                <p class="text-xs font-mono font-bold text-ink mt-2">{{ $b['code'] }}</p>
                                                <p class="text-[11px] text-muted text-center mt-0.5">Pindai QR ini melalui scanner kamera admin untuk check-in instan.</p>
                                            </div>

                                            {{-- Informasi Pemesanan --}}
                                            <div class="space-y-2.5 text-xs divide-y divide-line">
                                                <div class="flex justify-between pt-1">
                                                    <span class="text-muted">Nama Pemesan</span>
                                                    <span class="font-semibold text-ink">{{ $b['customer'] }}</span>
                                                </div>
                                                <div class="flex justify-between pt-2">
                                                    <span class="text-muted">Kontak WhatsApp</span>
                                                    <span class="font-mono text-ink">{{ $b['customer_phone'] ?? '-' }}</span>
                                                </div>
                                                <div class="flex justify-between pt-2">
                                                    <span class="text-muted">Venue & Lapangan</span>
                                                    <span class="font-semibold text-ink text-right">{{ $b['venue'] }} <br><span class="text-muted font-normal">{{ $b['court'] }}</span></span>
                                                </div>
                                                <div class="flex justify-between pt-2">
                                                    <span class="text-muted">Tanggal & Jam Main</span>
                                                    <span class="font-semibold text-ink text-right">{{ $b['date'] }} <br><span class="font-mono text-muted">{{ $b['time'] }} ({{ $b['duration'] ?? 1 }} jam)</span></span>
                                                </div>
                                                <div class="flex justify-between pt-2">
                                                    <span class="text-muted">Total Pembayaran</span>
                                                    <span class="font-bold text-brand text-sm">{{ Format::rupiah($b['total']) }}</span>
                                                </div>
                                                <div class="flex justify-between items-center pt-2">
                                                    <span class="text-muted">Status Reservasi</span>
                                                    <x-admin.status :value="$b['status']" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="bg-canvas px-6 py-3.5 border-t border-line flex items-center justify-between">
                                            <button type="button" onclick="window.print()" class="btn btn-secondary !py-1.5 text-xs inline-flex items-center gap-1.5">
                                                <x-icon name="download" class="h-3.5 w-3.5" />
                                                <span>Cetak Tiket</span>
                                            </button>
                                            <button type="button" onclick="document.getElementById('modal-detail-booking-{{ $bId }}').close()" class="btn btn-primary !py-1.5 text-xs">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </dialog>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <x-admin.pagination :paginator="$paginator ?? null" />
            </div>
        @else
            <div class="card animate-fade-up">
                <x-admin.empty-state icon="calendar-check" title="Tidak ada data reservasi"
                                     text="Belum ada reservasi yang sesuai dengan parameter filter atau pencarian Anda." />
            </div>
        @endif
    </div>

    {{-- MODAL SCAN QR RESERVASI --}}
    <dialog id="modal-scan-qr" class="modal">
        <div class="modal-box max-w-lg p-0 overflow-hidden bg-surface rounded-2xl border border-line shadow-2xl">
            <div class="bg-surface px-6 py-4 border-b border-line flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="p-2 rounded-xl bg-brand/10 text-brand">
                        <x-icon name="qr" class="h-5 w-5" />
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-ink">Pindai QR E-Tiket Pelanggan</h3>
                        <p class="text-xs text-muted">Arahkan kamera ke QR tiket pelanggan atau masukkan kode booking</p>
                    </div>
                </div>
                <button type="button" onclick="closeQrScannerModal()" class="text-muted hover:text-ink p-1 rounded-lg">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="p-6 space-y-4">
                {{-- Input Cepat Kode Booking / Barcode Scanner Device / Pencarian Nama Tamu --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-ink block">
                        Input Manual / Gunakan Barcode Scanner Fisik:
                    </label>
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <input type="text" 
                                   id="manual-booking-code" 
                                   placeholder="Ketik nama pemesan, nomor HP, atau scan kode VY-..." 
                                   class="input w-full text-xs pl-8 !py-2"
                                   autocomplete="off"
                                   onkeydown="if(event.key==='Enter'){event.preventDefault(); submitManualCode();}">
                            <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-muted">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                        </div>
                        <button type="button" onclick="submitManualCode()" class="btn btn-primary !py-2 !px-4 text-xs font-semibold shrink-0">
                            Cek Tiket
                        </button>
                    </div>
                    <p class="text-[11px] text-muted">
                        Bisa langsung ketik <strong>nama pemesan</strong> (khususnya customer tanpa login/tamu), nomor telepon, atau scan barcode tiket.
                    </p>
                </div>

                {{-- Kontainer Hasil Pencarian Nama Banyak / Jadwal Tamu --}}
                <div id="scanner-matches-container" class="hidden space-y-2.5 pt-2 border-t border-line">
                    <div class="flex items-center justify-between">
                        <p id="scanner-matches-title" class="text-xs font-bold text-ink">Hasil Pencarian:</p>
                        <button type="button" onclick="clearScannerMatches()" class="text-[11px] text-muted hover:text-ink font-semibold">
                            Tutup Hasil &times;
                        </button>
                    </div>
                    <div id="scanner-matches-list" class="space-y-2 max-h-56 overflow-y-auto pr-1">
                        {{-- Diisi secara dinamis jika nama memiliki lebih dari 1 reservasi --}}
                    </div>
                </div>

                {{-- Area Kamera Scanner --}}
                <div class="rounded-xl border border-line bg-canvas/40 p-4 space-y-3">
                    {{-- Viewport Scanner --}}
                    <div id="qr-reader-container" class="relative overflow-hidden rounded-xl bg-canvas border border-line aspect-video flex items-center justify-center">
                        <div id="qr-reader" class="w-full h-full"></div>
                        <div id="qr-camera-placeholder" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center pointer-events-none">
                            <x-icon name="qr" class="h-10 w-10 text-muted mx-auto mb-2 opacity-40" />
                            <p class="text-xs text-muted">Klik "Scan" untuk mengaktifkan pemindaian video</p>
                        </div>
                    </div>

                    {{-- Tombol Scan di Bawah Bingkai --}}
                    <div class="flex justify-center pt-0.5">
                        <button type="button" id="btn-toggle-camera" onclick="toggleCameraScanner()" class="btn btn-primary !py-2 !px-6 text-xs font-semibold inline-flex items-center gap-1.5 shadow-sm">
                            <x-icon name="qr" class="h-4 w-4" />
                            <span>Scan</span>
                        </button>
                    </div>
                </div>

                <div id="scanner-loading-notice" class="hidden rounded-lg bg-brand-soft border border-brand/20 p-2.5 text-center text-xs text-brand font-medium">
                    <span class="animate-spin inline-block mr-1.5">⏳</span> Sedang memvalidasi kode tiket...
                </div>
            </div>

            <div class="bg-canvas px-6 py-3 border-t border-line flex justify-end">
                <button type="button" onclick="closeQrScannerModal()" class="btn btn-secondary text-xs">
                    Tutup
                </button>
            </div>
        </div>
    </dialog>

    {{-- MODAL POP-UP VERIFIKASI TIKET & MULAI MAIN --}}
    <dialog id="modal-scan-verification" class="modal">
        <div class="modal-box max-w-md p-0 overflow-hidden bg-surface rounded-2xl border border-line shadow-2xl animate-fade-in">
            <div class="bg-surface px-6 py-4 border-b border-line flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="p-2 rounded-xl bg-success/10 text-success">
                        <x-icon name="check-circle" class="h-5 w-5" />
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-ink">Verifikasi Tiket Pelanggan</h3>
                        <p class="text-xs text-muted">Tiket valid. Periksa data sebelum mengizinkan pemain masuk.</p>
                    </div>
                </div>
                <button type="button" onclick="closeVerificationModal()" class="text-muted hover:text-ink p-1 rounded-lg">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="p-6 space-y-4">
                {{-- Status Gateway & Code Banner --}}
                <div class="rounded-xl border border-success/30 bg-success/10 p-4 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-semibold text-muted uppercase tracking-wider block">Kode Reservasi</span>
                        <span id="popup-verify-code" class="font-mono text-base font-extrabold text-ink"></span>
                    </div>
                    <span class="badge badge-success text-xs font-semibold inline-flex items-center gap-1">
                        <x-icon name="check-circle" class="h-3.5 w-3.5" /> Pembayaran Lunas
                    </span>
                </div>

                {{-- Detail Informasi Tiket --}}
                <div class="space-y-3 text-xs divide-y divide-line rounded-xl border border-line bg-canvas/40 p-4">
                    <div class="flex justify-between items-center pt-1">
                        <span class="text-muted">Nama Pemesan</span>
                        <span id="popup-verify-customer" class="font-bold text-ink text-sm"></span>
                    </div>
                    <div class="flex justify-between items-center pt-2.5">
                        <span class="text-muted">Nomor WhatsApp</span>
                        <span id="popup-verify-phone" class="font-mono text-ink"></span>
                    </div>
                    <div class="flex justify-between items-start pt-2.5">
                        <span class="text-muted">Venue & Lapangan</span>
                        <div class="text-right">
                            <span id="popup-verify-venue" class="font-semibold text-ink block"></span>
                            <span id="popup-verify-court" class="text-muted font-normal"></span>
                        </div>
                    </div>
                    <div class="flex justify-between items-start pt-2.5">
                        <span class="text-muted">Jadwal Main</span>
                        <div class="text-right">
                            <span id="popup-verify-date" class="font-semibold text-ink block"></span>
                            <span id="popup-verify-time" class="font-mono text-muted"></span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center pt-2.5">
                        <span class="text-muted">Total Pembayaran</span>
                        <span id="popup-verify-total" class="font-bold text-brand text-sm"></span>
                    </div>
                </div>

                <div class="p-3 rounded-lg bg-brand-soft border border-brand/20 text-[11px] text-ink leading-relaxed">
                    Klik <strong>Verifikasi</strong> di bawah untuk mencatat kehadiran pemain di venue dan memulai sesi permainan di lapangan.
                </div>
            </div>

            <div class="bg-canvas px-6 py-3.5 border-t border-line flex items-center justify-between gap-3">
                <button type="button" onclick="closeVerificationModal()" class="btn btn-secondary !py-2 text-xs flex-1">
                    Batal
                </button>
                <button type="button" id="btn-do-verify" onclick="executeVerification()" class="btn btn-primary !py-2 text-xs font-bold flex-1 inline-flex items-center justify-center gap-1.5 shadow-sm">
                    <x-icon name="check-circle" class="h-4 w-4" />
                    <span>Verifikasi</span>
                </button>
            </div>
        </div>
    </dialog>

    @push('scripts')
        {{-- Library HTML5 QR Code Scanner Ringan & Mandiri --}}
        <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
        <script>
            // ==========================================
            // AJAX Seamless Filter & Tab Navigation
            // ==========================================
            let filterDebounceTimer = null;
            let filterAbortCtrl = null;

            function applyBookingFilter(customUrl = null, updateHistory = true) {
                const form = document.getElementById('booking-filter-form');
                if (!form) return;

                let targetUrl = customUrl;
                if (!targetUrl) {
                    const formData = new FormData(form);
                    const params = new URLSearchParams();
                    for (const [k, v] of formData.entries()) {
                        const trimmed = typeof v === 'string' ? v.trim() : v;
                        if (trimmed !== '' && !(k === 'status' && trimmed === 'all')) {
                            params.append(k, trimmed);
                        }
                    }
                    targetUrl = form.action + (params.toString() ? '?' + params.toString() : '');
                }

                const tableWrapper = document.getElementById('booking-table-wrapper');
                const tabsWrapper = document.getElementById('booking-tabs-wrapper');
                const statsWrapper = document.getElementById('booking-stats-wrapper');
                const spinner = document.getElementById('booking-filter-spinner');
                const resetBtn = document.getElementById('booking-filter-reset-btn');

                if (tableWrapper) {
                    tableWrapper.classList.add('opacity-40', 'pointer-events-none');
                }
                if (spinner) spinner.classList.remove('hidden');

                if (filterAbortCtrl) {
                    filterAbortCtrl.abort();
                }
                filterAbortCtrl = new AbortController();

                fetch(targetUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: filterAbortCtrl.signal
                })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    // Swap Table Content
                    const newTable = doc.getElementById('booking-table-wrapper');
                    if (newTable && tableWrapper) {
                        tableWrapper.innerHTML = newTable.innerHTML;
                    }

                    // Swap Tabs Content
                    const newTabs = doc.getElementById('booking-tabs-wrapper');
                    if (newTabs && tabsWrapper) {
                        tabsWrapper.innerHTML = newTabs.innerHTML;
                    }

                    // Swap Stats Content
                    const newStats = doc.getElementById('booking-stats-wrapper');
                    if (newStats && statsWrapper) {
                        statsWrapper.innerHTML = newStats.innerHTML;
                    }

                    // Toggle Reset Button
                    const urlObj = new URL(targetUrl, window.location.origin);
                    const hasFilters = urlObj.searchParams.has('search') ||
                        (urlObj.searchParams.has('status') && urlObj.searchParams.get('status') !== 'all') ||
                        urlObj.searchParams.has('venue_id') ||
                        urlObj.searchParams.has('date');

                    if (resetBtn) {
                        resetBtn.classList.toggle('hidden', !hasFilters);
                    }

                    // Sync Form Inputs if URL was external/link
                    const statusVal = urlObj.searchParams.get('status') || 'all';
                    const searchVal = urlObj.searchParams.get('search') || '';
                    const venueVal = urlObj.searchParams.get('venue_id') || '';
                    const dateVal = urlObj.searchParams.get('date') || '';

                    const statusInput = form.querySelector('input[name="status"]');
                    if (statusInput) statusInput.value = statusVal;

                    const searchInput = form.querySelector('input[name="search"]');
                    if (searchInput && document.activeElement !== searchInput) {
                        searchInput.value = searchVal;
                    }

                    const venueSelect = form.querySelector('select[name="venue_id"]');
                    if (venueSelect) venueSelect.value = venueVal;

                    const dateSelect = form.querySelector('select[name="date"]');
                    if (dateSelect) dateSelect.value = dateVal;

                    // Update Browser URL (pushState)
                    if (updateHistory && window.location.href !== targetUrl) {
                        window.history.pushState({ path: targetUrl }, '', targetUrl);
                    }

                    // Reset Bulk Bar Selection
                    if (typeof toggleSelectAllBookings === 'function') {
                        toggleSelectAllBookings(false);
                    }

                    // Re-bind Table Header Sorting
                    if (typeof window.initTableSorting === 'function') {
                        window.initTableSorting();
                    }
                })
                .catch(err => {
                    if (err.name !== 'AbortError') {
                        console.error('AJAX Filter failed:', err);
                    }
                })
                .finally(() => {
                    if (tableWrapper) {
                        tableWrapper.classList.remove('opacity-40', 'pointer-events-none');
                    }
                    if (spinner) spinner.classList.add('hidden');
                });
            }

            function switchBookingTab(status, url) {
                const form = document.getElementById('booking-filter-form');
                if (form) {
                    const statusInput = form.querySelector('input[name="status"]');
                    if (statusInput) statusInput.value = status;
                }
                applyBookingFilter(url);
            }

            function resetBookingFilter() {
                const form = document.getElementById('booking-filter-form');
                if (form) {
                    form.reset();
                    const statusInput = form.querySelector('input[name="status"]');
                    if (statusInput) statusInput.value = 'all';
                }
                applyBookingFilter('{{ route("admin.bookings.index") }}');
            }

            document.addEventListener('DOMContentLoaded', () => {
                const searchInput = document.getElementById('booking-search-input');
                if (searchInput) {
                    searchInput.addEventListener('input', () => {
                        clearTimeout(filterDebounceTimer);
                        filterDebounceTimer = setTimeout(() => {
                            applyBookingFilter();
                        }, 300);
                    });
                }

                // Delegasi pagination link
                document.addEventListener('click', (e) => {
                    const pagLink = e.target.closest('#booking-table-wrapper nav a, #booking-table-wrapper .pagination a');
                    if (pagLink && pagLink.href) {
                        e.preventDefault();
                        applyBookingFilter(pagLink.href);
                    }
                });

                // Browser back / forward buttons
                window.addEventListener('popstate', () => {
                    applyBookingFilter(window.location.href, false);
                });
            });

            // Multi-Select Checkboxes & Bulk Action Bar
            function handleBookingSelectChange(checkbox) {
                const row = checkbox.closest('tr');
                if (row) {
                    row.classList.toggle('row-selected', checkbox.checked);
                }
                updateBookingBulkBar();
            }

            function toggleSelectAllBookings(checked) {
                const checkboxes = document.querySelectorAll('.booking-select-checkbox');
                checkboxes.forEach(cb => {
                    cb.checked = checked;
                    const row = cb.closest('tr');
                    if (row) row.classList.toggle('row-selected', checked);
                });
                const master = document.getElementById('select-all-bookings');
                if (master) master.checked = checked;
                updateBookingBulkBar();
            }

            function updateBookingBulkBar() {
                const checked = Array.from(document.querySelectorAll('.booking-select-checkbox:checked'));
                const bulkBar = document.getElementById('booking-bulk-bar');
                const countSpan = document.getElementById('booking-bulk-count');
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

            function openBookingDetailModal(id) {
                const m = document.getElementById('modal-detail-booking-' + id);
                if (m) m.showModal();
            }

            // QR Code Scanner Logic
            let html5QrScanner = null;
            let currentScannedBooking = null;

            function openQrScannerModal() {
                const modal = document.getElementById('modal-scan-qr');
                if (!modal) return;
                modal.showModal();

                const manualInput = document.getElementById('manual-booking-code');
                if (manualInput) {
                    manualInput.value = '';
                    setTimeout(() => manualInput.focus(), 200);
                }
            }

            function closeQrScannerModal() {
                stopCameraScanner();
                clearScannerMatches();
                const modal = document.getElementById('modal-scan-qr');
                if (modal) modal.close();
            }

            function toggleCameraScanner() {
                if (html5QrScanner) {
                    stopCameraScanner();
                } else {
                    startCameraScanner();
                }
            }

            function startCameraScanner() {
                const placeholder = document.getElementById('qr-camera-placeholder');
                const btnToggle = document.getElementById('btn-toggle-camera');

                html5QrScanner = new Html5Qrcode("qr-reader");

                const config = { fps: 10, qrbox: { width: 220, height: 220 } };

                html5QrScanner.start(
                    { facingMode: "environment" },
                    config,
                    (decodedText) => {
                        // Scan berhasil
                        playBeepSound();
                        stopCameraScanner();
                        processScannedCode(decodedText);
                    },
                    (errorMessage) => {
                        // Frame scanning (abaikan log biasa)
                    }
                ).then(() => {
                    if (placeholder) placeholder.classList.add('hidden');
                    if (btnToggle) {
                        btnToggle.innerHTML = '<span class="inline-flex items-center gap-1.5"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg><span>Hentikan Scan</span></span>';
                        btnToggle.classList.remove('btn-primary');
                        btnToggle.classList.add('btn-secondary');
                    }
                }).catch(err => {
                    window.notify ? window.notify('error', 'Tidak dapat mengakses kamera: ' + (err.message || 'Izin kamera ditolak.')) : alert('Tidak dapat mengakses kamera: ' + (err.message || 'Izin kamera ditolak.'));
                    stopCameraScanner();
                });
            }

            function stopCameraScanner() {
                const placeholder = document.getElementById('qr-camera-placeholder');
                const btnToggle = document.getElementById('btn-toggle-camera');

                const resetBtn = () => {
                    if (btnToggle) {
                        btnToggle.innerHTML = '<span class="inline-flex items-center gap-1.5"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></svg><span>Scan</span></span>';
                        btnToggle.classList.remove('btn-secondary');
                        btnToggle.classList.add('btn-primary');
                    }
                };

                if (html5QrScanner) {
                    html5QrScanner.stop().then(() => {
                        html5QrScanner.clear();
                        html5QrScanner = null;
                        if (placeholder) placeholder.classList.remove('hidden');
                        resetBtn();
                    }).catch(() => {
                        html5QrScanner = null;
                        if (placeholder) placeholder.classList.remove('hidden');
                        resetBtn();
                    });
                } else {
                    resetBtn();
                }
            }

            function submitManualCode() {
                const input = document.getElementById('manual-booking-code');
                if (!input) return;
                const val = input.value.trim();
                if (!val) {
                    window.notify ? window.notify('warning', 'Silakan masukkan nama pemesan, nomor telepon, atau kode booking.') : alert('Silakan masukkan nama pemesan, nomor telepon, atau kode booking.');
                    input.focus();
                    return;
                }
                processScannedCode(val);
            }

            function processScannedCode(code, bookingId = null) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                const notice = document.getElementById('scanner-loading-notice');
                if (notice) notice.classList.remove('hidden');

                const payload = {
                    code: code,
                    auto_checkin: false
                };
                if (bookingId) {
                    payload.booking_id = bookingId;
                }

                fetch('{{ route("admin.bookings.scan") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => res.json().then(data => ({ status: res.status, ok: res.ok, body: data })))
                .then(({ status, ok, body }) => {
                    if (notice) notice.classList.add('hidden');

                    if (!ok || !body.success) {
                        window.notify ? window.notify('error', body.message || 'Tiket tidak ditemukan atau status tiket tidak valid.') : alert(body.message || 'Tiket tidak ditemukan atau status tiket tidak valid.');
                        return;
                    }

                    // Jika ditemukan banyak jadwal untuk nama yang sama
                    if (body.multiple_matches && body.matches && body.matches.length > 0) {
                        renderScannerMatches(body.matches, body.message);
                        return;
                    }

                    if (body.status === 'already_checked') {
                        window.notify ? window.notify('info', body.message || 'Pemain dengan tiket ini sudah diverifikasi dan saat ini sedang bermain di lapangan.') : alert(body.message || 'Pemain dengan tiket ini sudah diverifikasi dan saat ini sedang bermain di lapangan.');
                        return;
                    }

                    // Scan valid & terkonfirmasi -> Buka pop up modal verifikasi
                    closeQrScannerModal();
                    openVerificationModal(body.booking);
                })
                .catch(() => {
                    if (notice) notice.classList.add('hidden');
                    window.notify ? window.notify('error', 'Terjadi kendala jaringan saat memverifikasi tiket.') : alert('Terjadi kendala jaringan saat memverifikasi tiket.');
                });
            }

            function renderScannerMatches(matches, title) {
                const container = document.getElementById('scanner-matches-container');
                const list = document.getElementById('scanner-matches-list');
                const titleEl = document.getElementById('scanner-matches-title');
                if (!container || !list) return;

                if (titleEl && title) titleEl.textContent = title;
                list.innerHTML = '';

                matches.forEach(item => {
                    const card = document.createElement('div');
                    card.className = 'rounded-xl border border-line bg-surface p-3 space-y-1.5 shadow-xs hover:border-brand/40 transition-colors text-left';

                    const todayBadge = item.is_today 
                        ? '<span class="badge bg-emerald-500/15 text-emerald-600 font-bold text-[10px] px-2 py-0.5 rounded">HARI INI</span>' 
                        : '';

                    card.innerHTML = `
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="font-bold text-xs text-ink truncate">${escapeHtml(item.customer_name)}</span>
                                ${todayBadge}
                            </div>
                            <span class="font-mono text-[11px] text-muted font-bold">${item.code}</span>
                        </div>
                        <div class="text-[11px] text-muted flex flex-wrap items-center gap-x-2 gap-y-0.5">
                            <span>${escapeHtml(item.venue_name)} &bull; ${escapeHtml(item.court_name)}</span>
                            <span>&bull;</span>
                            <span class="font-semibold text-ink">${item.date_formatted} (${item.time_range})</span>
                        </div>
                        <div class="flex items-center justify-between pt-1 border-t border-line/60 text-xs">
                            <span class="font-bold text-brand">${item.total_formatted}</span>
                            <button type="button" 
                                    onclick="processScannedCode('${item.code}', ${item.id})" 
                                    class="btn btn-primary !py-1 !px-3 text-xs font-semibold rounded-lg shadow-xs">
                                Pilih &amp; Verifikasi &rarr;
                            </button>
                        </div>
                    `;
                    list.appendChild(card);
                });

                container.classList.remove('hidden');
            }

            function clearScannerMatches() {
                const container = document.getElementById('scanner-matches-container');
                if (container) container.classList.add('hidden');
            }

            function escapeHtml(str) {
                if (!str) return '';
                const div = document.createElement('div');
                div.textContent = str;
                return div.innerHTML;
            }

            function openVerificationModal(booking) {
                currentScannedBooking = booking;

                document.getElementById('popup-verify-code').textContent = booking.code;
                document.getElementById('popup-verify-customer').textContent = booking.customer_name;
                document.getElementById('popup-verify-phone').textContent = booking.customer_phone || '-';
                document.getElementById('popup-verify-venue').textContent = booking.venue_name;
                document.getElementById('popup-verify-court').textContent = booking.court_name;
                document.getElementById('popup-verify-date').textContent = booking.date_formatted;
                document.getElementById('popup-verify-time').textContent = `${booking.time_range} (${booking.duration_hours} jam)`;
                document.getElementById('popup-verify-total').textContent = booking.total_formatted;

                const btnVerify = document.getElementById('btn-do-verify');
                if (btnVerify) {
                    btnVerify.disabled = false;
                    btnVerify.innerHTML = `<span class="inline-flex items-center gap-1.5"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><span>Verifikasi</span></span>`;
                }

                const modal = document.getElementById('modal-scan-verification');
                if (modal) modal.showModal();
            }

            function closeVerificationModal() {
                const modal = document.getElementById('modal-scan-verification');
                if (modal) modal.close();
                currentScannedBooking = null;
            }

            function executeVerification() {
                if (!currentScannedBooking || !currentScannedBooking.id) return;
                const btnVerify = document.getElementById('btn-do-verify');
                if (btnVerify) {
                    btnVerify.disabled = true;
                    btnVerify.innerHTML = `<span class="inline-flex items-center gap-1.5"><span class="animate-spin text-sm">⏳</span><span>Memverifikasi...</span></span>`;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                fetch(`/admin/reservasi/${currentScannedBooking.id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: 'checked' })
                })
                .then(res => res.json())
                .then(data => {
                    window.notify ? window.notify('success', 'Pemain resmi masuk lapangan dan status menjadi Sedang Bermain.', 'Verifikasi Berhasil!') : alert('✓ Verifikasi Berhasil! Pemain resmi masuk lapangan dan status menjadi Sedang Bermain.');
                    closeVerificationModal();
                    applyBookingFilter();
                })
                .catch(() => {
                    window.notify ? window.notify('error', 'Gagal melakukan verifikasi tiket. Silakan coba kembali.') : alert('Gagal melakukan verifikasi tiket. Silakan coba kembali.');
                    if (btnVerify) {
                        btnVerify.disabled = false;
                        btnVerify.innerHTML = `<span>Verifikasi</span>`;
                    }
                });
            }

            function playBeepSound() {
                try {
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.type = "sine";
                    osc.frequency.value = 880; // Nada A5
                    gain.gain.value = 0.1;
                    osc.start();
                    setTimeout(() => {
                        osc.stop();
                        ctx.close();
                    }, 150);
                } catch(e) {}
            }
        </script>
    @endpush
@endsection
