@extends('layouts.admin')

@section('title', 'Laporan Transaksi')

@section('content')
    @php use App\Support\Format; @endphp

    <x-admin.page-header title="Laporan Transaksi" subtitle="Rekapitulasi pemasukan, durasi sewa, dan riwayat pesanan lapangan terverifikasi." />

    <section class="space-y-6">
        {{-- Parameter Filter Laporan --}}
        <form method="GET" action="{{ route('admin.reports.index') }}" class="card animate-fade-up p-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-b border-line pb-3 mb-4">
                <div>
                    <h3 class="card-title">Filter & Parameter Laporan</h3>
                    <p class="card-subtitle">Atur periode dan cakupan data transaksi yang telah lunas</p>
                </div>
                <div class="flex items-center gap-2">
                    <div class="inline-flex items-center rounded-lg border border-line bg-surface p-0.5 shadow-xs">
                        <a href="{{ route('admin.reports.export.xlsx', request()->query()) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-ink hover:text-brand hover:bg-canvas rounded-md transition-colors" title="Unduh laporan rapi dalam format Microsoft Excel (.xlsx)">
                            <x-icon name="download" class="h-3.5 w-3.5 text-success" />
                            <span>Ekspor XLSX</span>
                        </a>
                        <span class="h-4 w-px bg-line"></span>
                        <a href="{{ route('admin.reports.export', array_merge(request()->query(), ['format' => 'csv'])) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-muted hover:text-ink hover:bg-canvas rounded-md transition-colors" title="Unduh data format CSV">
                            <span>CSV</span>
                        </a>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Tampilkan Laporan</button>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="label" for="periode">Periode</label>
                    <select id="periode" name="periode" class="input !py-2 text-xs" onchange="toggleCustomDateInputs(this.value)">
                        <option value="this_month" @selected(($filters['periode'] ?? '') === 'this_month')>Bulan ini</option>
                        <option value="last_month" @selected(($filters['periode'] ?? '') === 'last_month')>Bulan lalu</option>
                        <option value="last_3_months" @selected(($filters['periode'] ?? '') === 'last_3_months')>3 bulan terakhir</option>
                        <option value="custom" @selected(($filters['periode'] ?? '') === 'custom')>Rentang Kustom</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="dari">Dari Tanggal</label>
                    <input id="dari" name="start_date" type="date" value="{{ $filters['start_date'] ?? '' }}" class="input !py-2 text-xs" {{ ($filters['periode'] ?? '') !== 'custom' ? 'disabled' : '' }}>
                </div>
                <div>
                    <label class="label" for="sampai">Sampai Tanggal</label>
                    <input id="sampai" name="end_date" type="date" value="{{ $filters['end_date'] ?? '' }}" class="input !py-2 text-xs" {{ ($filters['periode'] ?? '') !== 'custom' ? 'disabled' : '' }}>
                </div>
                <div>
                    <label class="label" for="venue">Pilih Venue</label>
                    <select id="venue" name="venue_id" class="input !py-2 text-xs">
                        <option value="">Semua Venue</option>
                        @foreach ($venues as $v)
                            <option value="{{ $v->id }}" @selected(($filters['venue_id'] ?? '') == $v->id)>{{ $v->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>

        {{-- Ringkasan Metrik Laporan --}}
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4 animate-fade-up">
            <article class="card p-3.5 sm:p-4">
                <span class="text-xs font-semibold text-muted block truncate">Total Omzet Lunas</span>
                <p class="tabular mt-1.5 text-lg sm:text-xl font-bold text-brand tracking-tight truncate">{{ Format::rupiah($summary['total_revenue']) }}</p>
                <p class="mt-1.5 text-[11px] text-muted truncate">Berdasarkan filter periode terpilih</p>
            </article>

            <article class="card p-3.5 sm:p-4">
                <span class="text-xs font-semibold text-muted block truncate">Total Jam Terpakai</span>
                <p class="tabular mt-1.5 text-lg sm:text-xl font-bold text-ink tracking-tight truncate">{{ Format::number($summary['total_hours']) }} <span class="text-xs font-normal text-muted">jam</span></p>
                <p class="mt-1.5 text-[11px] text-muted truncate">Akumulasi durasi sewa lapangan</p>
            </article>

            <article class="card p-3.5 sm:p-4">
                <span class="text-xs font-semibold text-muted block truncate">Jumlah Transaksi Lunas</span>
                <p class="tabular mt-1.5 text-lg sm:text-xl font-bold text-ink tracking-tight truncate">{{ Format::number($summary['total_transactions']) }} <span class="text-xs font-normal text-muted">pesanan</span></p>
                <p class="mt-1.5 text-[11px] text-muted truncate">Tiket terkonfirmasi & selesai</p>
            </article>

            <article class="card p-3.5 sm:p-4">
                <span class="text-xs font-semibold text-muted block truncate">Rata-rata Nilai Pesanan</span>
                <p class="tabular mt-1.5 text-lg sm:text-xl font-bold text-ink tracking-tight truncate">{{ Format::rupiah($summary['avg_ticket']) }}</p>
                <p class="mt-1.5 text-[11px] text-muted truncate">Nilai rata-rata per transaksi</p>
            </article>
        </div>

        {{-- Tabel Rincian Data Transaksi --}}
        @if ($paginator->total() > 0)
            <div class="card animate-fade-up overflow-hidden">
                <x-admin.toolbar target="#tabel-laporan" placeholder="Cari kode booking, customer, venue, lapangan..."
                                 :statuses="['confirmed' => 'Terkonfirmasi (Lunas)', 'checked' => 'Check-in (Digunakan)', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan', 'pending' => 'Menunggu Pembayaran']" />

                <div class="overflow-x-auto">
                    <table id="tabel-laporan" class="data-table w-full">
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Customer</th>
                                <th>No. Telepon</th>
                                <th>Venue</th>
                                <th>Lapangan</th>
                                <th>Tanggal Main</th>
                                <th>Jam Main</th>
                                <th class="text-right">Durasi</th>
                                <th class="text-right">Nominal</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($paginator->items() as $b)
                                <tr class="hover:bg-canvas/60 transition-colors" data-status="{{ $b->status }}">
                                    <td class="font-mono text-xs font-bold text-ink whitespace-nowrap">
                                        {{ $b->code }}
                                    </td>
                                    <td class="whitespace-nowrap font-semibold text-xs text-ink">
                                        {{ $b->customer_name }}
                                    </td>
                                    <td class="whitespace-nowrap text-xs text-muted font-mono">
                                        {{ $b->customer_phone ?: '-' }}
                                    </td>
                                    <td class="whitespace-nowrap text-xs font-medium text-ink">
                                        {{ $b->court?->venue?->name ?? '-' }}
                                    </td>
                                    <td class="whitespace-nowrap text-xs text-muted">
                                        {{ $b->court?->name ?? '-' }}
                                    </td>
                                    <td class="whitespace-nowrap text-xs font-medium text-ink" data-sort-value="{{ $b->booking_date->format('Y-m-d') }}">
                                        {{ Carbon\Carbon::parse($b->booking_date)->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="whitespace-nowrap text-xs text-muted font-mono" data-sort-value="{{ $b->start_time }}">
                                        {{ sprintf('%02d:00 - %02d:00', $b->startHour(), $b->endHour()) }}
                                    </td>
                                    <td class="text-right tabular text-xs font-semibold text-ink whitespace-nowrap" data-sort-value="{{ $b->duration_hours }}">
                                        {{ $b->duration_hours }} jam
                                    </td>
                                    <td class="text-right tabular text-xs font-bold text-brand whitespace-nowrap" data-sort-value="{{ $b->total_amount }}">
                                        {{ Format::rupiah($b->total_amount) }}
                                    </td>
                                    <td class="text-center whitespace-nowrap">
                                        <x-admin.status :value="$b->status" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <x-admin.empty-state data-table-empty="#tabel-laporan" class="hidden" icon="search" title="Tidak ada transaksi yang cocok" text="Coba ubah kata kunci pencarian atau status filter." />

                <x-admin.pagination :paginator="$paginator" />
            </div>
        @else
            <div class="card animate-fade-up">
                <x-admin.empty-state icon="receipt" title="Tidak ada transaksi pada periode ini"
                                     text="Belum ada transaksi pembayaran lunas yang tercatat pada rentang periode atau venue yang dipilih." />
            </div>
        @endif
    </section>

    <script>
        function toggleCustomDateInputs(value) {
            const dari = document.getElementById('dari');
            const sampai = document.getElementById('sampai');
            const isCustom = value === 'custom';
            dari.disabled = !isCustom;
            sampai.disabled = !isCustom;
            if (isCustom) {
                dari.focus();
            }
        }
    </script>
@endsection
