@extends('layouts.admin')

@section('title', 'Activity Log')

@section('content')
    <x-admin.page-header title="Activity Log" subtitle="Jejak audit seluruh tindakan penting: siapa melakukan apa, dan kapan.">
        <a href="{{ route('admin.activity-logs.export') }}" class="btn btn-secondary inline-flex items-center gap-1.5" title="Ekspor audit log aktivitas ke Excel (.xlsx)">
            <x-icon name="download" class="h-4 w-4 text-success" />
            <span>Ekspor XLSX</span>
        </a>
    </x-admin.page-header>

    @if (count($rows))
        <div class="card animate-fade-up overflow-hidden">
            <x-admin.toolbar target="#tabel-log" placeholder="Cari pelaku atau aktivitas..."
                             :statuses="['success' => 'Berhasil / Lunas', 'danger' => 'Dibatalkan / Ditolak', 'warning' => 'Peringatan', 'brand' => 'Informasi', 'neutral' => 'Sistem']" />

            <div class="overflow-x-auto">
                <table id="tabel-log" class="data-table">
                    <thead>
                        <tr><th>Waktu</th><th>Pelaku</th><th>Aktivitas</th><th>Objek</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $a)
                            @php
                                $tone = ['success' => 'bg-success/10 text-success', 'danger' => 'bg-danger/10 text-danger', 'warning' => 'bg-warning/10 text-warning', 'brand' => 'bg-brand/10 text-brand', 'neutral' => 'bg-muted/10 text-muted'][$a['tone']] ?? 'bg-muted/10 text-muted';
                            @endphp
                            <tr data-status="{{ $a['tone'] }}">
                                <td class="whitespace-nowrap text-muted" data-sort-value="{{ $a['time'] }}">{{ $a['time'] }}</td>
                                <td class="whitespace-nowrap font-semibold text-ink">{{ $a['actor'] }}</td>
                                <td>
                                    <span class="inline-flex items-center gap-2.5 whitespace-nowrap">
                                        <span class="flex h-7 w-7 items-center justify-center rounded-lg {{ $tone }}"><x-icon :name="$a['icon']" class="h-3.5 w-3.5" /></span>
                                        <span class="text-ink">{{ $a['action'] }}</span>
                                    </span>
                                </td>
                                <td class="text-muted">{{ $a['target'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-admin.empty-state data-table-empty="#tabel-log" class="hidden" icon="search" title="Tidak ada hasil" text="Coba kata kunci yang lain." />
            <x-admin.pagination :paginator="$paginator ?? null" />
        </div>
    @else
        <div class="card animate-fade-up">
            <x-admin.empty-state icon="history" title="Belum ada aktivitas tercatat"
                                 text="Setelah Activity Log diaktifkan, setiap login, perubahan data, verifikasi pembayaran, dan perubahan peran akan tercatat otomatis di sini." />
        </div>
    @endif
@endsection
