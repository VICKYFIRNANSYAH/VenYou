@props(['value'])

{{--
    Badge status seragam untuk seluruh tabel admin dan detail pesanan.
    Pakai: <x-admin.status :value="$booking['status']" />
    Bahasa profesional dan terstruktur untuk siklus reservasi.
--}}
@php
    $map = [
        'confirmed' => ['Pembayaran Lunas', 'badge-brand', 'bg-brand'],
        'checked' => ['Sedang Bermain', 'badge-success', 'bg-emerald-500 animate-pulse'],
        'completed' => ['Selesai', 'badge-neutral', 'bg-slate-400'],
        'noshow' => ['Tidak Hadir', 'badge-danger', 'bg-danger'],
        'cancelled' => ['Dibatalkan', 'badge-neutral', 'bg-muted'],
        'pending' => ['Menunggu Pembayaran', 'badge-warning', 'bg-amber-500'],
        'verified' => ['Terverifikasi', 'badge-success', 'bg-success'],
        'rejected' => ['Ditolak', 'badge-danger', 'bg-danger'],
        'active' => ['Aktif', 'badge-success', 'bg-success'],
        'inactive' => ['Nonaktif', 'badge-neutral', 'bg-muted'],
        'maintenance' => ['Perawatan', 'badge-warning', 'bg-warning'],
    ];
    [$label, $class, $dot] = $map[$value] ?? [ucfirst((string) $value), 'badge-neutral', 'bg-muted'];
@endphp

<span class="badge {{ $class }}">
    <span class="status-dot {{ $dot }}"></span>{{ $label }}
</span>
