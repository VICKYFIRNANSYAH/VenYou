@extends('layouts.admin')

@section('title', 'Reservasi & Tiket')

@section('content')
    @php
        use App\Support\Format;
    @endphp

    <x-admin.page-header title="Reservasi & Tiket" subtitle="Pantau seluruh jadwal main, status kehadiran pemain via QR Code, dan verifikasi otomatis Payment Gateway.">
        <button type="button" onclick="openQrScannerModal()" class="btn btn-primary inline-flex items-center gap-2 shadow-xs">
            <x-icon name="qr" class="h-4 w-4" />
            <span>Scan QR Reservasi</span>
        </button>
    </x-admin.page-header>

    {{-- Ringkasan Metrik Reservasi --}}
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 mb-6">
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
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/10 text-blue-600">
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
    <div class="card p-4 mb-6">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            {{-- Cari teks --}}
            <div class="lg:col-span-2">
                <label class="text-[11px] font-semibold text-muted block mb-1">Cari Pemesan / Kode</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari kode booking, nama, email, nomor HP..." class="input w-full text-xs !py-1.5 pl-8">
                    <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-muted">
                        <x-icon name="search" class="h-3.5 w-3.5" />
                    </span>
                </div>
            </div>

            {{-- Filter Status --}}
            <div>
                <label class="text-[11px] font-semibold text-muted block mb-1">Status Reservasi</label>
                <select name="status" class="input w-full text-xs !py-1.5" onchange="this.form.submit()">
                    <option value="all" @selected(($filters['status'] ?? '') === 'all' || empty($filters['status']))>Semua Status</option>
                    <option value="confirmed" @selected(($filters['status'] ?? '') === 'confirmed')>Terkonfirmasi (Lunas)</option>
                    <option value="checked" @selected(($filters['status'] ?? '') === 'checked')>Sudah Check-in</option>
                    <option value="completed" @selected(($filters['status'] ?? '') === 'completed')>Selesai Bermain</option>
                    <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu Bayar</option>
                    <option value="cancelled" @selected(($filters['status'] ?? '') === 'cancelled')>Dibatalkan</option>
                </select>
            </div>

            {{-- Filter Venue --}}
            <div>
                <label class="text-[11px] font-semibold text-muted block mb-1">Lokasi Venue</label>
                <select name="venue_id" class="input w-full text-xs !py-1.5" onchange="this.form.submit()">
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
                    <select name="date" class="input w-full text-xs !py-1.5" onchange="this.form.submit()">
                        <option value="" @selected(empty($filters['date']))>Semua Jadwal</option>
                        <option value="today" @selected(($filters['date'] ?? '') === 'today')>Hari Ini</option>
                        <option value="tomorrow" @selected(($filters['date'] ?? '') === 'tomorrow')>Besok</option>
                        <option value="this_week" @selected(($filters['date'] ?? '') === 'this_week')>Minggu Ini</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-secondary !py-1.5 !px-3 text-xs" title="Terapkan filter">
                    <span>Filter</span>
                </button>
                @if (!empty($filters['search']) || !empty($filters['status']) || !empty($filters['venue_id']) || !empty($filters['date']))
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost !py-1.5 !px-2.5 text-xs text-danger" title="Reset filter">
                        <x-icon name="x" class="h-3.5 w-3.5" />
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Floating Bar Aksi Massal (Bulk Action) --}}
    <div id="booking-bulk-bar" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-40 hidden items-center gap-3 rounded-2xl bg-ink/90 text-white px-5 py-3 shadow-2xl backdrop-blur-md animate-slide-up border border-white/10">
        <span class="text-xs font-semibold">
            <span id="booking-bulk-count" class="text-brand font-bold mr-1">0</span> pesanan dipilih
        </span>
        <div class="h-4 w-px bg-white/20"></div>

        <form method="POST" action="{{ route('admin.bookings.bulk') }}" class="flex items-center gap-2" onsubmit="return confirm('Apakah Anda yakin ingin memproses aksi massal pada pesanan yang dipilih?');">
            @csrf
            <div id="bulk-inputs-container"></div>
            <select name="action" required class="input text-xs !py-1 !bg-surface !text-ink border-0 rounded-lg">
                <option value="checkin">✓ Check-in Massal</option>
                <option value="complete">✓ Tandai Selesai</option>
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
    @if (count($rows))
        <div class="card animate-fade-up overflow-hidden">
            <div class="overflow-x-auto">
                <table id="tabel-reservasi" class="data-table w-full">
                    <thead>
                        <tr>
                            <th class="w-8 text-center !px-3">
                                <input type="checkbox" id="select-all-bookings" onchange="toggleSelectAllBookings(this.checked)" class="rounded border-line text-brand focus:ring-brand cursor-pointer" title="Pilih semua baris">
                            </th>
                            <th>Kode Booking</th>
                            <th>Customer</th>
                            <th>Venue & Lapangan</th>
                            <th>Jadwal Main</th>
                            <th class="text-right">Total Biaya</th>
                            <th>Status Tiket</th>
                            <th class="text-right w-36">Aksi</th>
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

                                {{-- Kode Booking & QR Link --}}
                                <td>
                                    <button type="button" onclick="openBookingDetailModal('{{ $bId }}')" class="group flex items-center gap-1.5 text-left font-mono text-xs font-bold text-ink hover:text-brand transition-colors">
                                        <span class="p-1 rounded bg-canvas border border-line group-hover:border-brand/40">
                                            <x-icon name="qr" class="h-3.5 w-3.5 text-brand" />
                                        </span>
                                        <span>{{ $b['code'] }}</span>
                                    </button>
                                </td>

                                {{-- Customer Info --}}
                                <td>
                                    <div class="font-semibold text-xs text-ink">{{ $b['customer'] }}</div>
                                    <div class="text-[11px] text-muted flex items-center gap-1.5 mt-0.5">
                                        @if (!empty($b['customer_phone']))
                                            <span>{{ $b['customer_phone'] }}</span>
                                        @endif
                                        @if (!empty($b['customer_email']) && !empty($b['customer_phone']))
                                            <span class="text-subtle">&middot;</span>
                                        @endif
                                        @if (!empty($b['customer_email']))
                                            <span class="truncate max-w-[150px]" title="{{ $b['customer_email'] }}">{{ $b['customer_email'] }}</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Venue & Court --}}
                                <td>
                                    <div class="font-medium text-xs text-ink">{{ $b['venue'] }}</div>
                                    <div class="text-[11px] text-muted mt-0.5">
                                        {{ $b['court'] }}
                                    </div>
                                </td>

                                {{-- Jadwal Main --}}
                                <td>
                                    <div class="font-medium text-xs text-ink whitespace-nowrap">{{ $b['date'] }}</div>
                                    <div class="text-[11px] text-muted font-mono mt-0.5 whitespace-nowrap">
                                        {{ $b['time'] }} <span class="text-subtle">({{ $b['duration'] ?? 1 }} jam)</span>
                                    </div>
                                </td>

                                {{-- Total Biaya & Badge Gateway --}}
                                <td class="text-right">
                                    <div class="tabular font-bold text-xs text-ink">{{ Format::rupiah($b['total']) }}</div>
                                    @if (in_array($b['status'], ['confirmed', 'checked', 'completed']))
                                        <span class="inline-flex items-center gap-0.5 text-[10px] text-success font-medium mt-0.5">
                                            <x-icon name="check-circle" class="h-3 w-3" />Lunas Gateway
                                        </span>
                                    @else
                                        <span class="text-[10px] text-muted mt-0.5 block">Online Payment</span>
                                    @endif
                                </td>

                                {{-- Status Tiket --}}
                                <td>
                                    <x-admin.status :value="$b['status']" />
                                    @if (!empty($b['checked_in_at']))
                                        <p class="text-[10px] text-muted mt-0.5">Check-in: {{ $b['checked_in_at'] }}</p>
                                    @endif
                                </td>

                                {{-- Aksi Cepat --}}
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5 justify-end">
                                        {{-- Tombol Check-in Langsung jika status confirmed --}}
                                        @if ($b['status'] === 'confirmed' && $hasRealId)
                                            <form method="POST" action="{{ route('admin.bookings.status', $bId) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="checked">
                                                <button type="submit" class="btn btn-primary !py-1 !px-2.5 text-xs inline-flex items-center gap-1 font-semibold" title="Konfirmasi Check-in pemain tiba di lokasi">
                                                    <x-icon name="check-circle" class="h-3.5 w-3.5" />
                                                    <span>Check-in</span>
                                                </button>
                                            </form>
                                        @elseif ($b['status'] === 'checked' && $hasRealId)
                                            <form method="POST" action="{{ route('admin.bookings.status', $bId) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="btn btn-secondary !py-1 !px-2.5 text-xs text-muted hover:text-ink" title="Tandai pemain telah selesai bermain">
                                                    <span>Selesai</span>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Tombol Detail Tiket --}}
                                        <button type="button" onclick="openBookingDetailModal('{{ $bId }}')" class="btn btn-ghost btn-icon !h-7 !w-7 text-ink hover:text-brand" title="Lihat E-Tiket & QR Code">
                                            <x-icon name="qr" class="h-4 w-4" />
                                        </button>

                                        {{-- Menu Lainnya --}}
                                        <details class="relative inline-block text-left" data-dropdown>
                                            <summary class="btn btn-ghost btn-icon !h-7 !w-7 list-none text-muted hover:text-ink cursor-pointer" aria-label="Menu Aksi">
                                                <x-icon name="dots" class="h-4 w-4" />
                                            </summary>
                                            <div class="card absolute right-0 mt-1 w-44 z-30 shadow-pop p-1 text-xs">
                                                <button type="button" onclick="openBookingDetailModal('{{ $bId }}')" class="w-full text-left px-3 py-1.5 rounded hover:bg-canvas flex items-center gap-2 text-ink">
                                                    <x-icon name="eye" class="h-3.5 w-3.5 text-muted" />
                                                    <span>Lihat Rincian</span>
                                                </button>

                                                @if (in_array($b['status'], ['pending', 'confirmed']) && $hasRealId)
                                                    <form method="POST" action="{{ route('admin.bookings.status', $bId) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Slot lapangan akan dibuka kembali.');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="cancelled">
                                                        <button type="submit" class="w-full text-left px-3 py-1.5 rounded hover:bg-danger/10 text-danger flex items-center gap-2">
                                                            <x-icon name="x" class="h-3.5 w-3.5" />
                                                            <span>Batalkan Pesanan</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </details>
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

    {{-- MODAL SCAN QR RESERVASI & CHECK-IN CEPAT --}}
    <dialog id="modal-scan-qr" class="modal">
        <div class="modal-box max-w-lg p-0 overflow-hidden bg-surface rounded-2xl border border-line shadow-2xl">
            <div class="bg-surface px-6 py-4 border-b border-line flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="p-2 rounded-xl bg-brand/10 text-brand">
                        <x-icon name="qr" class="h-5 w-5" />
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-ink">Scan QR & Check-in Pemain</h3>
                        <p class="text-xs text-muted">Arahkan kamera ke QR tiket pelanggan atau ketik kode booking</p>
                    </div>
                </div>
                <button type="button" onclick="closeQrScannerModal()" class="text-muted hover:text-ink p-1 rounded-lg">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="p-6 space-y-4">
                {{-- Input Cepat Kode Booking / Barcode Scanner Device --}}
                <div>
                    <label class="text-xs font-semibold text-ink block mb-1">
                        Input Manual / Gunakan Barcode Scanner Fisik:
                    </label>
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <input type="text" 
                                   id="manual-booking-code" 
                                   placeholder="Contoh: VY-261124-ABCDE" 
                                   class="input w-full text-xs font-mono uppercase tracking-wider pl-8 !py-2"
                                   onkeydown="if(event.key==='Enter'){event.preventDefault(); submitManualCode();}">
                            <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-muted">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                        </div>
                        <button type="button" onclick="submitManualCode()" class="btn btn-primary !py-2 !px-4 text-xs font-semibold shrink-0">
                            Cek Tiket
                        </button>
                    </div>
                </div>

                {{-- Area Kamera Scanner --}}
                <div class="rounded-xl border border-line bg-canvas/40 p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-ink flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Scanner Kamera Langsung
                        </span>
                        <button type="button" id="btn-toggle-camera" onclick="toggleCameraScanner()" class="text-xs font-medium text-brand hover:underline">
                            Mulai Kamera
                        </button>
                    </div>

                    {{-- Viewport Scanner --}}
                    <div id="qr-reader-container" class="relative overflow-hidden rounded-xl bg-black/5 aspect-video flex items-center justify-center">
                        <div id="qr-reader" class="w-full h-full"></div>
                        <div id="qr-camera-placeholder" class="text-center p-4">
                            <x-icon name="qr" class="h-10 w-10 text-muted mx-auto mb-2 opacity-50" />
                            <p class="text-xs text-muted">Klik "Mulai Kamera" untuk mengaktifkan pemindaian video</p>
                        </div>
                    </div>

                    {{-- Opsi Auto Check-in --}}
                    <label class="inline-flex items-center gap-2 cursor-pointer pt-1">
                        <input type="checkbox" id="auto-checkin-toggle" checked class="rounded border-line text-brand focus:ring-brand">
                        <span class="text-xs text-ink font-medium select-none">
                            Otomatis Check-in setelah scan QR berhasil
                        </span>
                    </label>
                </div>

                {{-- Card Hasil Pemindaian & Verifikasi Tiket --}}
                <div id="scan-feedback-container" class="hidden rounded-xl border p-4 space-y-3 animate-fade-in">
                    <div class="flex items-start gap-3">
                        <div id="scan-feedback-icon" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl font-bold"></div>
                        <div class="flex-1 min-w-0">
                            <h4 id="scan-feedback-title" class="text-sm font-bold text-ink"></h4>
                            <p id="scan-feedback-message" class="text-xs mt-0.5 leading-relaxed"></p>
                        </div>
                    </div>

                    {{-- Rincian Booking yang Baru Discan --}}
                    <div id="scanned-booking-details" class="hidden rounded-lg bg-surface border border-line p-3 text-xs space-y-1.5 font-medium">
                        <div class="flex justify-between text-muted">
                            <span>Kode:</span>
                            <span id="res-code" class="font-mono text-ink font-bold"></span>
                        </div>
                        <div class="flex justify-between text-muted">
                            <span>Pemesan:</span>
                            <span id="res-customer" class="text-ink font-bold"></span>
                        </div>
                        <div class="flex justify-between text-muted">
                            <span>Venue / Lapangan:</span>
                            <span id="res-venue" class="text-ink text-right"></span>
                        </div>
                        <div class="flex justify-between text-muted">
                            <span>Jadwal:</span>
                            <span id="res-schedule" class="text-ink font-mono"></span>
                        </div>
                        <div class="flex justify-between text-muted border-t border-line pt-1">
                            <span>Status Pembayaran:</span>
                            <span id="res-payment" class="text-success font-bold">✓ Lunas (Payment Gateway)</span>
                        </div>
                    </div>

                    {{-- Tombol Konfirmasi Check-in Manual --}}
                    <div id="scan-manual-confirm-btn-wrap" class="hidden pt-1">
                        <button type="button" onclick="confirmManualCheckin()" class="btn btn-primary w-full !py-2 text-xs font-bold shadow-xs">
                            ✓ Konfirmasi Masuk Lapangan (Check-in)
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-canvas px-6 py-3 border-t border-line flex justify-end">
                <button type="button" onclick="closeQrScannerModal()" class="btn btn-secondary text-xs">
                    Selesai / Tutup
                </button>
            </div>
        </div>
    </dialog>

    @push('scripts')
        {{-- Library HTML5 QR Code Scanner Ringan & Mandiri --}}
        <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
        <script>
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
                resetScanFeedback();

                const manualInput = document.getElementById('manual-booking-code');
                if (manualInput) {
                    setTimeout(() => manualInput.focus(), 200);
                }
            }

            function closeQrScannerModal() {
                stopCameraScanner();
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
                    if (btnToggle) btnToggle.textContent = 'Hentikan Kamera';
                }).catch(err => {
                    alert('Tidak dapat mengakses kamera: ' + (err.message || 'Izin kamera ditolak.'));
                    stopCameraScanner();
                });
            }

            function stopCameraScanner() {
                const placeholder = document.getElementById('qr-camera-placeholder');
                const btnToggle = document.getElementById('btn-toggle-camera');

                if (html5QrScanner) {
                    html5QrScanner.stop().then(() => {
                        html5QrScanner.clear();
                        html5QrScanner = null;
                        if (placeholder) placeholder.classList.remove('hidden');
                        if (btnToggle) btnToggle.textContent = 'Mulai Kamera';
                    }).catch(() => {
                        html5QrScanner = null;
                        if (placeholder) placeholder.classList.remove('hidden');
                        if (btnToggle) btnToggle.textContent = 'Mulai Kamera';
                    });
                }
            }

            function submitManualCode() {
                const input = document.getElementById('manual-booking-code');
                if (!input) return;
                const val = input.value.trim();
                if (!val) {
                    alert('Silakan masukkan kode booking.');
                    input.focus();
                    return;
                }
                processScannedCode(val);
            }

            function processScannedCode(code) {
                const autoCheckin = document.getElementById('auto-checkin-toggle')?.checked ?? false;
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                showScanningState();

                fetch('{{ route("admin.bookings.scan") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        code: code,
                        auto_checkin: autoCheckin
                    })
                })
                .then(res => res.json())
                .then(data => {
                    renderScanResult(data);
                })
                .catch(() => {
                    renderScanError('Terjadi kesalahan jaringan saat memverifikasi tiket.');
                });
            }

            function showScanningState() {
                const card = document.getElementById('scan-feedback-container');
                const title = document.getElementById('scan-feedback-title');
                const msg = document.getElementById('scan-feedback-message');
                const icon = document.getElementById('scan-feedback-icon');

                card.className = 'rounded-xl border border-line bg-canvas p-4 space-y-3 animate-fade-in';
                card.classList.remove('hidden');

                icon.className = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand/10 text-brand';
                icon.innerHTML = `<span class="animate-spin text-lg">⏳</span>`;

                title.textContent = 'Memverifikasi Tiket...';
                msg.textContent = 'Sedang mencocokkan data reservasi di database...';

                document.getElementById('scanned-booking-details').classList.add('hidden');
                document.getElementById('scan-manual-confirm-btn-wrap').classList.add('hidden');
            }

            function renderScanResult(data) {
                const card = document.getElementById('scan-feedback-container');
                const title = document.getElementById('scan-feedback-title');
                const msg = document.getElementById('scan-feedback-message');
                const icon = document.getElementById('scan-feedback-icon');
                const details = document.getElementById('scanned-booking-details');
                const confirmWrap = document.getElementById('scan-manual-confirm-btn-wrap');

                card.classList.remove('hidden');

                if (data.success) {
                    currentScannedBooking = data.booking;

                    if (data.status === 'already_checked') {
                        // Peringatan: Sudah pernah check-in
                        card.className = 'rounded-xl border border-amber-500/30 bg-amber-500/10 p-4 space-y-3 animate-fade-in';
                        icon.className = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500/20 text-amber-600 text-lg font-bold';
                        icon.textContent = '⚠️';
                        title.textContent = 'Tiket Sudah Check-in Sebelumnya';
                        msg.textContent = data.message;
                        confirmWrap.classList.add('hidden');
                    } else if (data.status === 'checked') {
                        // Sukses auto check-in
                        card.className = 'rounded-xl border border-success/30 bg-success/10 p-4 space-y-3 animate-fade-in';
                        icon.className = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-success/20 text-success text-lg font-bold';
                        icon.textContent = '✓';
                        title.textContent = 'Check-in Berhasil!';
                        msg.textContent = data.message;
                        confirmWrap.classList.add('hidden');
                    } else {
                        // Tiket valid, menunggu konfirmasi check-in manual
                        card.className = 'rounded-xl border border-success/30 bg-success/10 p-4 space-y-3 animate-fade-in';
                        icon.className = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-success/20 text-success text-lg font-bold';
                        icon.textContent = '✓';
                        title.textContent = 'Tiket Valid & Lunas';
                        msg.textContent = data.message;
                        confirmWrap.classList.remove('hidden');
                    }

                    // Isi detail reservasi
                    document.getElementById('res-code').textContent = data.booking.code;
                    document.getElementById('res-customer').textContent = `${data.booking.customer_name} (${data.booking.customer_phone || '-'})`;
                    document.getElementById('res-venue').textContent = `${data.booking.venue_name} - ${data.booking.court_name}`;
                    document.getElementById('res-schedule').textContent = `${data.booking.date_formatted}, ${data.booking.time_range}`;
                    details.classList.remove('hidden');

                } else {
                    // Gagal
                    renderScanError(data.message || 'Tiket tidak valid.');
                }
            }

            function renderScanError(message) {
                const card = document.getElementById('scan-feedback-container');
                const title = document.getElementById('scan-feedback-title');
                const msg = document.getElementById('scan-feedback-message');
                const icon = document.getElementById('scan-feedback-icon');

                card.className = 'rounded-xl border border-danger/30 bg-danger/10 p-4 space-y-3 animate-fade-in';
                card.classList.remove('hidden');

                icon.className = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-danger/20 text-danger text-lg font-bold';
                icon.textContent = '✕';

                title.textContent = 'Verifikasi Gagal';
                msg.textContent = message;

                document.getElementById('scanned-booking-details').classList.add('hidden');
                document.getElementById('scan-manual-confirm-btn-wrap').classList.add('hidden');
            }

            function confirmManualCheckin() {
                if (!currentScannedBooking || !currentScannedBooking.id) return;
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

                fetch(`/admin/reservasi/${currentScannedBooking.id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: 'checked' })
                }).then(() => {
                    alert('✓ Berhasil! Pemain telah di-check in masuk lapangan.');
                    window.location.reload();
                }).catch(() => {
                    alert('Gagal memperbarui status.');
                });
            }

            function resetScanFeedback() {
                const card = document.getElementById('scan-feedback-container');
                if (card) card.classList.add('hidden');
                currentScannedBooking = null;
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
