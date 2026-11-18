@extends('layouts.admin')

@section('title', 'Accounting')

@section('content')
    @php use App\Support\Format; @endphp

    <x-admin.page-header title="Accounting" subtitle="Ringkasan arus kas: pemasukan reservasi, refund, dan biaya operasional." :crumbs="['Keuangan']">
        <button type="button" class="btn btn-secondary" disabled title="Segera hadir"><x-icon name="download" class="h-4 w-4" />Ekspor</button>
        <button type="button" class="btn btn-primary" disabled title="Segera hadir"><x-icon name="plus" class="h-4 w-4" />Catat Biaya</button>
    </x-admin.page-header>

    <section class="stagger grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan keuangan">
        @php
            $cards = [
                ['Pemasukan', $in, 'trending-up', 'bg-success/10 text-success', 'Pembayaran terverifikasi'],
                ['Pengeluaran', $out, 'trending-down', 'bg-danger/10 text-danger', 'Refund & biaya operasional'],
                ['Saldo Bersih', $in - $out, 'wallet', 'bg-brand/10 text-brand', 'Pemasukan dikurangi pengeluaran'],
                ['Menunggu Verifikasi', $pending, 'clock', 'bg-warning/10 text-warning', 'Belum masuk pembukuan'],
            ];
        @endphp

        @foreach ($cards as [$label, $amount, $icon, $tone, $hint])
            <article class="card card-hover p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold text-muted">{{ $label }}</p>
                        <p class="tabular mt-2 text-[1.6rem] font-bold leading-none tracking-tight text-ink">{{ Format::rupiah($amount) }}</p>
                    </div>
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $tone }}"><x-icon :name="$icon" class="h-5 w-5" /></span>
                </div>
                <p class="mt-4 text-xs text-muted">{{ $hint }}</p>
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
                <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary btn-sm">Verifikasi Pembayaran</a>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm">Laporan</a>
            </div>
        </div>

        @if (count($rows))
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr><th>Keterangan</th><th>Referensi</th><th>Metode</th><th>Tanggal</th><th class="text-right">Jumlah</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $t)
                            <tr>
                                <td class="whitespace-nowrap font-medium text-ink">
                                    <span class="inline-flex items-center gap-2">
                                        <span class="flex h-7 w-7 items-center justify-center rounded-lg {{ $t['type'] === 'in' ? 'bg-success/10 text-success' : 'bg-danger/10 text-danger' }}">
                                            <x-icon :name="$t['type'] === 'in' ? 'arrow-up-right' : 'trending-down'" class="h-3.5 w-3.5 {{ $t['type'] === 'in' ? 'rotate-180' : '' }}" />
                                        </span>
                                        {{ $t['title'] }}
                                    </span>
                                </td>
                                <td class="tabular whitespace-nowrap text-muted">{{ $t['ref'] }}</td>
                                <td class="whitespace-nowrap text-muted">{{ $t['method'] }}</td>
                                <td class="whitespace-nowrap text-muted">{{ $t['date'] }}</td>
                                <td class="tabular whitespace-nowrap text-right font-semibold {{ $t['type'] === 'in' ? 'text-success' : 'text-danger' }}">{{ $t['type'] === 'in' ? '+' : '−' }}{{ Format::rupiah($t['amount']) }}</td>
                                <td><x-admin.status :value="$t['status']" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-admin.empty-state icon="receipt" title="Belum ada transaksi" text="Pemasukan dari pembayaran reservasi dan biaya operasional akan tercatat di sini setelah modul Pembayaran (Orang 4) tersedia." />
        @endif
    </section>
@endsection
