@extends('layouts.admin')

@section('title', 'Reservasi')

@section('content')
    @php use App\Support\Format; @endphp

    <x-admin.page-header title="Reservasi" subtitle="Pantau seluruh jadwal main, status kehadiran, dan pembayaran tiap reservasi." :crumbs="['Operasional']">
        <button type="button" class="btn btn-secondary" disabled title="Segera hadir"><x-icon name="download" class="h-4 w-4" />Ekspor</button>
        <button type="button" class="btn btn-primary" disabled title="Segera hadir"><x-icon name="plus" class="h-4 w-4" />Reservasi Manual</button>
    </x-admin.page-header>

    @if (count($rows))
        <div class="card animate-fade-up overflow-hidden">
            <x-admin.toolbar target="#tabel-reservasi" placeholder="Cari kode, customer, atau venue..."
                             :statuses="['confirmed' => 'Terkonfirmasi', 'checked' => 'Check-in', 'completed' => 'Selesai', 'noshow' => 'No-show', 'cancelled' => 'Dibatalkan']" />

            <div class="overflow-x-auto">
                <table id="tabel-reservasi" class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th><th>Customer</th><th>Venue</th><th>Jadwal</th><th class="text-right">Total</th><th>Status</th><th class="w-10"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $b)
                            <tr data-status="{{ $b['status'] }}">
                                <td class="tabular font-semibold text-ink">{{ $b['code'] }}</td>
                                <td class="whitespace-nowrap font-medium text-ink">{{ $b['customer'] }}</td>
                                <td class="whitespace-nowrap text-muted">{{ $b['venue'] }} <span class="text-subtle">&middot; {{ $b['court'] }}</span></td>
                                <td class="whitespace-nowrap text-muted">{{ $b['date'] }}<span class="block text-[11px] text-subtle">{{ $b['time'] }}</span></td>
                                <td class="tabular whitespace-nowrap text-right font-semibold text-ink">{{ Format::rupiah($b['total']) }}</td>
                                <td><x-admin.status :value="$b['status']" /></td>
                                <td><button type="button" class="btn btn-ghost btn-icon btn-sm" aria-label="Aksi"><x-icon name="dots" class="h-4 w-4" /></button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.empty-state data-table-empty="#tabel-reservasi" class="hidden" icon="search" title="Tidak ada hasil" text="Coba kata kunci atau filter status yang lain." />
        </div>
    @else
        <div class="card animate-fade-up">
            <x-admin.empty-state icon="calendar-check" title="Belum ada reservasi"
                                 text="Daftar reservasi, jadwal, dan status kehadiran QR akan tampil di sini setelah modul Reservasi (Orang 3) tersedia." />
        </div>
    @endif
@endsection
