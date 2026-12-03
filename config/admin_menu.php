<?php

/**
 * Struktur menu sidebar admin — SATU-SATUNYA tempat menu admin didefinisikan.
 *
 * Untuk menambah halaman admin baru, cukup tambahkan item di sini
 * (label, ikon dari <x-icon>, nama route, dan pola route untuk penanda "aktif").
 * Item yang route-nya belum terdaftar otomatis tampil nonaktif ("Segera").
 */
return [
    [
        'section' => 'Utama',
        'items' => [
            ['label' => 'Overview', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
        ],
    ],
    [
        'section' => 'Operasional',
        'items' => [
            ['label' => 'Reservasi', 'icon' => 'calendar-check', 'route' => 'admin.bookings.index', 'active' => 'admin.bookings.*'],
            ['label' => 'Venue & Lapangan', 'icon' => 'building', 'route' => 'admin.venues.index', 'active' => 'admin.venues.*'],
            ['label' => 'Customer', 'icon' => 'users', 'route' => 'admin.customers.index', 'active' => 'admin.customers.*'],
            ['label' => 'Ulasan', 'icon' => 'star', 'route' => 'admin.reviews.index', 'active' => 'admin.reviews.*'],
            ['label' => 'Kotak Pesan', 'icon' => 'inbox', 'route' => 'admin.messages.index', 'active' => 'admin.messages.*'],
        ],
    ],
    [
        'section' => 'Keuangan',
        'items' => [
            [
                'label' => 'Accounting',
                'icon' => 'wallet',
                'active' => ['admin.accounting.*', 'admin.reports.*'],
                'children' => [
                    ['label' => 'Ringkasan', 'route' => 'admin.accounting.index', 'active' => 'admin.accounting.*'],
                    ['label' => 'Laporan Transaksi', 'route' => 'admin.reports.index', 'active' => 'admin.reports.*'],
                ],
            ],
        ],
    ],
    [
        'section' => 'Sistem',
        'items' => [
            ['label' => 'Activity Log', 'icon' => 'history', 'route' => 'admin.activity-logs.index', 'active' => 'admin.activity-logs.*'],
            [
                'label' => 'Pengaturan',
                'icon' => 'settings',
                'active' => 'admin.settings.*',
                'children' => [
                    ['label' => 'Profil', 'route' => 'admin.settings.profile', 'active' => 'admin.settings.profile'],
                    ['label' => 'Pengguna', 'route' => 'admin.settings.users', 'active' => 'admin.settings.users'],
                    ['label' => 'Peran & Akses', 'route' => 'admin.settings.roles', 'active' => 'admin.settings.roles'],
                ],
            ],
        ],
    ],
];
