@extends('layouts.admin')

@section('title', 'Laporan Transaksi')

@section('content')
    <x-admin.page-header title="Laporan Transaksi" subtitle="Rekap pemasukan per periode, per venue, dan per metode pembayaran." :crumbs="['Keuangan', 'Accounting']" />

    <section class="grid gap-6 lg:grid-cols-12">
        {{-- Parameter laporan --}}
        <form class="card animate-fade-up h-fit p-5 lg:col-span-4" onsubmit="return false">
            <h3 class="card-title">Parameter Laporan</h3>
            <p class="card-subtitle">Atur periode dan cakupan data</p>

            <div class="mt-5 space-y-4">
                <div>
                    <label class="label" for="periode">Periode</label>
                    <select id="periode" class="input" disabled>
                        <option>Bulan ini</option><option>Bulan lalu</option><option>3 bulan terakhir</option><option>Kustom</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="label" for="dari">Dari</label><input id="dari" type="date" class="input" disabled></div>
                    <div><label class="label" for="sampai">Sampai</label><input id="sampai" type="date" class="input" disabled></div>
                </div>
                <div>
                    <label class="label" for="venue">Venue</label>
                    <select id="venue" class="input" disabled><option>Semua venue</option></select>
                </div>
            </div>

            <div class="mt-6 flex gap-2">
                <button type="button" class="btn btn-primary flex-1" disabled>Tampilkan</button>
                <button type="button" class="btn btn-secondary" disabled><x-icon name="download" class="h-4 w-4" />CSV</button>
            </div>
        </form>

        {{-- Hasil laporan --}}
        <div class="card animate-fade-up lg:col-span-8" style="animation-delay: 100ms">
            <x-admin.empty-state icon="receipt" class="!py-24" title="Laporan belum tersedia"
                                 text="Pilih periode lalu tekan Tampilkan. Ringkasan pemasukan, grafik, dan ekspor CSV/PDF akan aktif setelah data transaksi dari modul Pembayaran (Orang 4) tersedia." />
        </div>
    </section>
@endsection
