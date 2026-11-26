@extends('layouts.admin')

@section('title', 'Accounting')

@section('content')
    @php use App\Support\Format; @endphp

    <x-admin.page-header title="Accounting" subtitle="Ringkasan arus kas: pemasukan reservasi, refund, dan biaya operasional.">
        <a href="{{ route('admin.accounting.export') }}" class="btn btn-secondary inline-flex items-center gap-1.5" title="Ekspor rekapitulasi arus kas ke Excel (.xlsx)">
            <x-icon name="download" class="h-4 w-4 text-success" />
            <span>Ekspor XLSX</span>
        </a>
        <button type="button" class="btn btn-primary" disabled title="Segera hadir"><x-icon name="plus" class="h-4 w-4" />Catat Biaya</button>
    </x-admin.page-header>

    <section class="stagger grid grid-cols-2 gap-3 md:grid-cols-4 mb-6" aria-label="Ringkasan keuangan">
        @php
            $cards = [
                ['Pemasukan', $in, 'trending-up', 'bg-success/10 text-success', 'Pembayaran terverifikasi'],
                ['Pengeluaran', $out, 'trending-down', 'bg-danger/10 text-danger', 'Refund & biaya operasional'],
                ['Saldo Bersih', $in - $out, 'wallet', 'bg-brand/10 text-brand', 'Pemasukan dikurangi pengeluaran'],
                ['Menunggu Verifikasi', $pending, 'clock', 'bg-warning/10 text-warning', 'Belum masuk pembukuan'],
            ];
        @endphp

        @foreach ($cards as [$label, $amount, $icon, $tone, $hint])
            <article class="card card-hover p-3.5 sm:p-4">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-muted truncate">{{ $label }}</p>
                        <p class="tabular mt-1.5 text-lg sm:text-xl font-bold tracking-tight text-ink truncate">{{ Format::rupiah($amount) }}</p>
                    </div>
                    <span class="flex h-8 w-8 sm:h-9 sm:w-9 shrink-0 items-center justify-center rounded-xl {{ $tone }}">
                        <x-icon :name="$icon" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-muted truncate">{{ $hint }}</p>
            </article>
        @endforeach
    </section>

    <section class="card animate-fade-up mt-6 overflow-hidden" style="animation-delay: 160ms">
        <div class="card-header">
            <div>
                <h3 class="card-title">Buku Transaksi</h3>
                <p class="card-subtitle">Mutasi terbaru pada kas dan pembayaran</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm">Laporan Transaksi</a>
            </div>
        </div>

        @if (count($rows))
            <x-admin.toolbar target="#tabel-accounting" placeholder="Cari keterangan, referensi, metode..."
                             :statuses="['verified' => 'Terverifikasi (Lunas)', 'pending' => 'Menunggu Pembayaran', 'cancelled' => 'Dibatalkan']" />

            <div class="overflow-x-auto">
                <table id="tabel-accounting" class="data-table w-full">
                    <thead>
                        <tr>
                            <th>Keterangan</th>
                            <th>Referensi</th>
                            <th>Metode</th>
                            <th>Tanggal</th>
                            <th class="text-right">Jumlah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $t)
                            <tr data-status="{{ $t['status'] }}">
                                <td class="whitespace-nowrap font-medium text-ink">
                                    <span class="inline-flex items-center gap-2">
                                        <span class="flex h-7 w-7 items-center justify-center rounded-lg {{ $t['type'] === 'in' ? 'bg-success/10 text-success' : 'bg-danger/10 text-danger' }}">
                                            <x-icon :name="$t['type'] === 'in' ? 'arrow-up-right' : 'trending-down'" class="h-3.5 w-3.5 {{ $t['type'] === 'in' ? 'rotate-180' : '' }}" />
                                        </span>
                                        {{ $t['title'] ?? $t['label'] ?? 'Pembayaran Reservasi' }}
                                    </span>
                                </td>
                                <td class="tabular whitespace-nowrap text-muted">{{ $t['ref'] }}</td>
                                <td class="whitespace-nowrap text-muted">{{ $t['method'] }}</td>
                                <td class="whitespace-nowrap text-muted" data-sort-value="{{ $t['date'] }}">{{ $t['date'] }}</td>
                                <td class="tabular whitespace-nowrap text-right font-semibold {{ $t['type'] === 'in' ? 'text-success' : 'text-danger' }}" data-sort-value="{{ ($t['type'] === 'in' ? 1 : -1) * $t['amount'] }}">{{ $t['type'] === 'in' ? '+' : '−' }}{{ Format::rupiah($t['amount']) }}</td>
                                <td><x-admin.status :value="$t['status']" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.empty-state data-table-empty="#tabel-accounting" class="hidden" icon="search" title="Tidak ada transaksi yang cocok" text="Coba ubah kata kunci pencarian atau filter status." />
        @else
            <x-admin.empty-state icon="receipt" title="Belum ada transaksi" text="Pemasukan dari pembayaran reservasi dan biaya operasional akan tercatat di sini setelah modul Pembayaran (Orang 4) tersedia." />
        @endif
    </section>
@endsection
