@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')

@section('content')
    @php use App\Support\Format; @endphp

    <x-admin.page-header title="Verifikasi Pembayaran" subtitle="Periksa bukti transfer yang masuk, lalu setujui atau tolak." :crumbs="['Keuangan', 'Accounting']" />

    @if (count($rows))
        <div class="card animate-fade-up overflow-hidden">
            <x-admin.toolbar target="#tabel-pembayaran" placeholder="Cari referensi atau metode..."
                             :statuses="['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak']" />

            <div class="overflow-x-auto">
                <table id="tabel-pembayaran" class="data-table">
                    <thead>
                        <tr><th>Referensi</th><th>Metode</th><th>Tanggal</th><th class="text-right">Jumlah</th><th>Status</th><th class="text-right">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $p)
                            <tr data-status="{{ $p['status'] }}">
                                <td class="tabular whitespace-nowrap font-semibold text-ink">{{ $p['ref'] }}</td>
                                <td class="whitespace-nowrap text-muted">{{ $p['method'] }}</td>
                                <td class="whitespace-nowrap text-muted">{{ $p['date'] }}</td>
                                <td class="tabular whitespace-nowrap text-right font-semibold text-ink">{{ Format::rupiah($p['amount']) }}</td>
                                <td><x-admin.status :value="$p['status']" /></td>
                                <td class="text-right">
                                    @if ($p['status'] === 'pending')
                                        <div class="inline-flex gap-1.5">
                                            <button type="button" class="btn btn-secondary btn-sm" disabled>Tolak</button>
                                            <button type="button" class="btn btn-primary btn-sm" disabled>Verifikasi</button>
                                        </div>
                                    @else
                                        <button type="button" class="btn btn-ghost btn-sm" disabled>Detail</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.empty-state data-table-empty="#tabel-pembayaran" class="hidden" icon="search" title="Tidak ada hasil" text="Coba kata kunci atau filter status yang lain." />
        </div>
    @else
        <div class="card animate-fade-up">
            <x-admin.empty-state icon="credit-card" title="Belum ada pembayaran"
                                 text="Bukti bayar yang diunggah customer akan antre di sini untuk diverifikasi setelah modul Pembayaran (Orang 4) tersedia." />
        </div>
    @endif
@endsection
