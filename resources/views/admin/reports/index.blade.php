@extends('layouts.admin')

@section('title', 'Laporan Transaksi')

@section('content')
    <x-admin.page-header title="Laporan Transaksi" subtitle="Rekap pemasukan per periode, per venue, dan per metode pembayaran." :crumbs="['Keuangan', 'Accounting']" />

    <section class="space-y-6">
        {{-- Parameter filter laporan (BERADA DI ATAS) --}}
        <form class="card animate-fade-up p-5" onsubmit="return false">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-b border-line pb-3 mb-4">
                <div>
                    <h3 class="card-title">Filter & Parameter Laporan</h3>
                    <p class="card-subtitle">Atur periode dan cakupan data transaksi kas masuk dan keluar</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" disabled><x-icon name="download" class="h-4 w-4" />CSV</button>
                    <button type="button" class="btn btn-primary btn-sm" disabled>Tampilkan Laporan</button>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="label" for="periode">Periode</label>
                    <select id="periode" class="input !py-2 text-xs" disabled>
                        <option>Bulan ini</option><option>Bulan lalu</option><option>3 bulan terakhir</option><option>Kustom</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="dari">Dari Tanggal</label>
                    <input id="dari" type="date" class="input !py-2 text-xs" disabled>
                </div>
                <div>
                    <label class="label" for="sampai">Sampai Tanggal</label>
                    <input id="sampai" type="date" class="input !py-2 text-xs" disabled>
                </div>
                <div>
                    <label class="label" for="venue">Pilih Venue</label>
                    <select id="venue" class="input !py-2 text-xs" disabled>
                        <option>Semua venue</option>
                    </select>
                </div>
            </div>
        </form>

        {{-- Hasil laporan (LEBAR PENUH DI BAWAH) --}}
        <div class="card animate-fade-up overflow-hidden" style="animation-delay: 100ms">
            <x-admin.empty-state icon="receipt" class="!py-24" title="Laporan belum tersedia"
                                 text="Pilih periode lalu tekan Tampilkan. Ringkasan pemasukan, grafik, dan ekspor CSV/PDF akan aktif setelah data transaksi dari modul Pembayaran tersedia." />
        </div>
    </section>
@endsection
