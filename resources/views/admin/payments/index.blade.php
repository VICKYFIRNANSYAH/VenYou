@extends('layouts.admin')

@section('title', 'Transaksi Pembayaran')

@section('content')
    @php use App\Support\Format; @endphp

    <x-admin.page-header title="Transaksi Pembayaran" subtitle="Riwayat transaksi pembayaran yang otomatis terverifikasi melalui Payment Gateway (Virtual Account, E-Wallet, dan transfer otomatis)." />

    @if (count($rows))
        <div class="card animate-fade-up overflow-hidden">
            <x-admin.toolbar target="#tabel-pembayaran" placeholder="Cari referensi, kode booking, customer, atau saluran..."
                             :statuses="['verified' => 'Terverifikasi (Lunas)', 'pending' => 'Menunggu Pembayaran', 'cancelled' => 'Dibatalkan']" />

            <div class="overflow-x-auto">
                <table id="tabel-pembayaran" class="data-table w-full">
                    <thead>
                        <tr>
                            <th>Referensi Transaksi</th>
                            <th>Kode Booking</th>
                            <th>Customer</th>
                            <th>Saluran Gateway</th>
                            <th>Waktu Masuk</th>
                            <th class="text-right">Nominal</th>
                            <th class="text-right">Status Gateway</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $p)
                            <tr class="hover:bg-canvas/60 transition-colors" data-status="{{ $p['status'] }}">
                                <td class="tabular whitespace-nowrap font-mono text-xs font-semibold text-ink">
                                    {{ $p['ref'] }}
                                </td>
                                <td class="whitespace-nowrap font-mono text-xs text-brand font-bold">
                                    {{ $p['booking_code'] ?? '-' }}
                                </td>
                                <td class="whitespace-nowrap font-medium text-xs text-ink">
                                    {{ $p['customer'] ?? 'Pelanggan' }}
                                </td>
                                <td class="whitespace-nowrap text-xs text-muted">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-canvas border border-line text-ink font-medium">
                                        <x-icon name="credit-card" class="h-3 w-3 text-brand" />
                                        <span>{{ $p['method'] }}</span>
                                    </span>
                                </td>
                                <td class="whitespace-nowrap text-xs text-muted">
                                    {{ $p['date'] }}
                                </td>
                                <td class="tabular whitespace-nowrap text-right font-bold text-xs text-ink">
                                    {{ Format::rupiah($p['amount']) }}
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    @if ($p['status'] === 'verified')
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-success bg-success/10 px-2.5 py-1 rounded-lg">
                                            <x-icon name="check-circle" class="h-3.5 w-3.5" />
                                            <span>Otomatis Terverifikasi</span>
                                        </span>
                                    @elseif ($p['status'] === 'pending')
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-warning bg-warning/10 px-2.5 py-1 rounded-lg">
                                            <x-icon name="clock" class="h-3.5 w-3.5" />
                                            <span>Menunggu Pembayaran</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-danger bg-danger/10 px-2.5 py-1 rounded-lg">
                                            <x-icon name="x" class="h-3.5 w-3.5" />
                                            <span>Dibatalkan</span>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.empty-state data-table-empty="#tabel-pembayaran" class="hidden" icon="search" title="Tidak ada hasil" text="Coba kata kunci atau filter status yang lain." />
            <x-admin.pagination :paginator="$paginator ?? null" />
        </div>
    @else
        <div class="card animate-fade-up">
            <x-admin.empty-state icon="credit-card" title="Belum ada transaksi pembayaran"
                                 text="Seluruh transaksi pembayaran yang diproses otomatis melalui payment gateway akan tampil di sini." />
        </div>
    @endif
@endsection
