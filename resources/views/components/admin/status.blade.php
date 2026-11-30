@props(['value'])

{{--
    Badge / Pil status seragam mengadopsi model desain DBKlik Rebate Portal
    (rounded 4px, soft pastel tint background, subtle harmonized 1px border, dan deep high-contrast text).
    Pakai: <x-admin.status :value="$booking['status']" />
--}}
@php
    $map = [
        'confirmed' => ['Pembayaran Lunas', '#cce5ff', '#0d6efd', '#99caff'],
        'checked' => ['Sedang Bermain', '#d4edda', '#15803d', '#a3d9b1'],
        'completed' => ['Selesai', '#e2e8f0', '#334155', '#cbd5e1'],
        'noshow' => ['Tidak Hadir', '#f8d7da', '#b02a37', '#f1aeb5'],
        'cancelled' => ['Dibatalkan', '#f8d7da', '#b02a37', '#f1aeb5'],
        'pending' => ['Menunggu Pembayaran', '#ffe5cc', '#c45e00', '#ffca99'],
        'verified' => ['Terverifikasi', '#d4edda', '#15803d', '#a3d9b1'],
        'rejected' => ['Ditolak', '#f8d7da', '#b02a37', '#f1aeb5'],
        'active' => ['Aktif', '#d4edda', '#15803d', '#a3d9b1'],
        'inactive' => ['Nonaktif', '#e2e8f0', '#475569', '#cbd5e1'],
        'maintenance' => ['Perawatan', '#fff3cd', '#997404', '#ffe08a'],
        'unread' => ['Belum Dibaca', '#ffe5cc', '#c45e00', '#ffca99'],
        'read' => ['Sudah Dibaca', '#e2e8f0', '#475569', '#cbd5e1'],
    ];
    [$label, $bg, $text, $border] = $map[$value] ?? [ucfirst((string) $value), '#e9ecef', '#495057', '#ced4da'];
@endphp

<span class="inline-flex items-center justify-center whitespace-nowrap" style="background-color: {{ $bg }}; color: {{ $text }}; border: 1px solid {{ $border }}; border-radius: 4px; padding: 2px 8px; font-size: 11px; font-weight: 600; line-height: 1.3; letter-spacing: 0.02em;">
    {{ $label }}
</span>
