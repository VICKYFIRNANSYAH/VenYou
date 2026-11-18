@props(['value'])

{{--
    Badge status seragam untuk seluruh tabel admin.
    Pakai: <x-admin.status :value="$booking['status']" />
    Tambah status baru cukup di array $map (label + kelas badge + warna titik).
--}}
@php
    $map = [
        'confirmed' => ['Terkonfirmasi', 'badge-brand', 'bg-status-confirmed'],
        'checked' => ['Check-in', 'badge-warning', 'bg-status-checked'],
        'completed' => ['Selesai', 'badge-success', 'bg-status-completed'],
        'noshow' => ['No-show', 'badge-danger', 'bg-status-noshow'],
        'cancelled' => ['Dibatalkan', 'badge-neutral', 'bg-status-cancelled'],
        'pending' => ['Menunggu', 'badge-warning', 'bg-status-checked'],
        'verified' => ['Terverifikasi', 'badge-success', 'bg-status-completed'],
        'rejected' => ['Ditolak', 'badge-danger', 'bg-status-noshow'],
        'active' => ['Aktif', 'badge-success', 'bg-status-completed'],
        'inactive' => ['Nonaktif', 'badge-neutral', 'bg-status-cancelled'],
        'maintenance' => ['Perawatan', 'badge-warning', 'bg-status-checked'],
    ];
    [$label, $class, $dot] = $map[$value] ?? [ucfirst((string) $value), 'badge-neutral', 'bg-status-cancelled'];
@endphp

<span class="badge {{ $class }}">
    <span class="status-dot {{ $dot }}"></span>{{ $label }}
</span>
