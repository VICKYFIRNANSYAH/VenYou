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
    | WAJIB false di produksi (default). Aktifkan hanya di .env lokal.
    |
    */
    'demo_data' => (bool) env('VENYOU_DEMO_DATA', false),

];
