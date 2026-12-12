<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Data contoh (demo) untuk pratinjau UI admin
    |--------------------------------------------------------------------------
    |
    | Selama modul booking/venue/pembayaran belum selesai, halaman admin tidak
    | punya data sehingga tampak kosong. Jika VENYOU_DEMO_DATA=true, halaman
    | admin menampilkan DATA CONTOH (diberi label jelas di UI) agar tata letak
    | dapat ditinjau. Tabel yang sudah ada di database selalu dipakai lebih dulu.
    |
    | Safeguard: Di environment production, demo data OTOMATIS false (tidak aktif).
    |
    */
    /*
    |--------------------------------------------------------------------------
    | Kata sandi akun bawaan seeder (admin@venyou.id & customer@venyou.id)
    |--------------------------------------------------------------------------
    | Hanya dipakai DefaultUsersSeeder, yang tidak berjalan di production.
    */
    'seed_password' => env('SEED_DEFAULT_PASSWORD') ?: 'password',

    /** Alamat balasan (Reply-To) email invoice; kosongkan bila belum ada kotak masuk dukungan. */
    'support_email' => env('VENYOU_SUPPORT_EMAIL'),

    // Alamat resmi situs production; dipakai untuk canonical, robots.txt, dan sitemap.
    'canonical_url' => env('VENYOU_CANONICAL_URL', 'https://venyou.or.id'),

    'demo_data' => env('APP_ENV') === 'production' ? false : (bool) env('VENYOU_DEMO_DATA', false),

    /*
    |--------------------------------------------------------------------------
    | Batas waktu bayar
    |--------------------------------------------------------------------------
    |
    | Setelah memesan, slot ditahan selama sekian menit. Jika belum dibayar,
    | pesanan otomatis kedaluwarsa dan slotnya terbuka kembali untuk orang lain.
    |
    */
    'booking_hold_minutes' => (int) env('BOOKING_HOLD_MINUTES', 30),

    /*
    |--------------------------------------------------------------------------
    | Jendela pemesanan
    |--------------------------------------------------------------------------
    |
    | Jumlah hari ke depan yang bisa dipesan, dihitung dari hari ini.
    | 7 = hari ini sampai 6 hari berikutnya.
    |
    */
    'booking_window_days' => (int) env('BOOKING_WINDOW_DAYS', 7),

    // Batas pesanan menunggu pembayaran per nomor WhatsApp / email (mencegah penimbunan slot).
    'max_pending_per_customer' => (int) env('MAX_PENDING_PER_CUSTOMER', 3),

    /*
    |--------------------------------------------------------------------------
    | Kontak WhatsApp Resmi VenYou
    |--------------------------------------------------------------------------
    |
    | Nomor WhatsApp customer care dan konsultasi kemitraan venue resmi.
    |
    */
    'whatsapp_number' => env('VENYOU_WHATSAPP_NUMBER', '6285936577552'),
    'whatsapp_display' => env('VENYOU_WHATSAPP_DISPLAY', '+62 859-3657-7552'),
    'whatsapp_url' => env('VENYOU_WHATSAPP_URL', 'https://wa.me/6285936577552'),
];
