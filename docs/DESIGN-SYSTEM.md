# Design System VenYou

> **Venue For You.** Dokumen ini adalah acuan tunggal tampilan agar semua anggota tim menghasilkan UI yang sama.
> Sumber kebenaran ada di kode: `resources/css/` (Tailwind 4: `theme.css`, `tokens.css`, `components.css`, `admin.css`, `utilities.css`) dan `resources/views/components/`. Peta folder lengkap: [STRUCTURE.md](STRUCTURE.md).

## 1. Aturan emas

0. **Versi acuan:** Laravel 13 + Tailwind CSS 4. Jangan menurunkan/menaikkan versi mayor tanpa kesepakatan tim.
1. **Jangan tulis warna hex / `blue-500` / `bg-white` langsung di view.** Pakai token (bagian 2). Token otomatis berganti saat mode gelap.
2. **Jangan membuat `<html>`/`<head>` baru.** Pakai `@extends('layouts.app' | 'layouts.admin' | 'layouts.guest')`. Font, tema, dan favicon hanya diatur di `partials/head.blade.php`.
3. **Jangan menambah `<link>` font atau CDN.** Font di-host sendiri lewat npm (`@fontsource-variable/*`).
4. **Pakai kelas komponen** (`btn`, `card`, `input`, `badge`, `data-table`, ...) dan komponen Blade (`<x-icon>`, `<x-admin.page-header>`, ...) sebelum menulis utilitas panjang sendiri.
5. Hormati mode gelap & `prefers-reduced-motion` (sudah otomatis jika memakai token dan kelas animasi di bawah).

## 2. Token warna

Semua warna adalah CSS variable (`--c-*`, format channel RGB) yang dipetakan ke Tailwind lewat blok `@theme` di `resources/css/theme.css` (nilainya di `tokens.css`) (Tailwind 4 tidak memakai `tailwind.config.js`). Modifier opacity tetap bisa dipakai: `bg-brand/10`.

### Aksen (oranye + arang)

| Token Tailwind | Terang | Gelap | Pemakaian |
|---|---|---|---|
| `bg-brand` `text-brand` `border-brand` | `#EA580C` | `#FB923C` | Aksi utama, tautan, elemen aktif. `text-brand` memakai `#C2410C` di mode terang |
| `hover:bg-brand-hover` | `#C2410C` | `#FDBA74` | Hover tombol utama |
| `bg-brand-soft` | `#FFEDD5` | `#3A1F10` | Latar lembut aksen (item menu aktif, banner info) |
| `text-brand-ink` | `#FFFFFF` | `#1C1917` | Teks **di atas** `bg-brand` (terang: kontras 3,6:1, cukup untuk teks tombol tebal/besar) |
| `bg-brand-accent` | `#FB923C` | `#FDBA74` | Oranye muda: untuk gradien/highlight, bukan teks |
| `bg-brand-gradient` / `text-brand-gradient` | oranye tua → muda | | Hero, aksen dekoratif (hemat, maksimal 1 per layar) |
| `brand-50 … brand-950` | skala tetap | | Ilustrasi/grafik, tidak berubah saat gelap |

### Permukaan & teks

| Token | Terang | Gelap | Pemakaian |
|---|---|---|---|
| `bg-canvas` | `#F7F5F2` | `#0F0D0C` | Latar halaman |
| `bg-surface` | `#FFFFFF` | `#1A1715` | Kartu, sidebar, topbar |
| `bg-raised` | `#FFFFFF` | `#221E1B` | Dropdown, elemen yang "terangkat" |
| `border-line` | `#E5E0DA` | `#2A2522` | Garis pemisah & border |
| `text-ink` | `#1C1917` | `#F5F2EE` | Teks utama |
| `text-muted` | `#78716C` | `#A8A29E` | Teks sekunder |
| `text-subtle` | `#A8A29E` | `#78716C` | Placeholder, keterangan paling halus |

### Semantik & status

| Token | Pemakaian |
|---|---|
| `success` `warning` `danger` `info` | Pesan, badge, delta tren (`bg-success/10 text-success`) |
| `status-confirmed` `status-checked` `status-completed` `status-noshow` `status-cancelled` | Status booking (titik/badge). Gunakan `<x-admin.status :value="...">` |
| `chart-1 … chart-6` | Palet grafik kategorikal. **Urutan tetap** supaya warna konsisten antar grafik |

> Tailwind tidak mengenali nama kelas yang dirakit dinamis (`bg-{{ $x }}/10`). Tulis kelas lengkap atau pakai peta (lihat `admin/dashboard/index.blade.php`).

### Mode terang / gelap

- Atribut `data-theme="light|dark"` pada `<html>`; pilihan tersimpan di `localStorage` (`venyou-theme`), default mengikuti sistem.
- Skrip di `partials/head.blade.php` menerapkan tema sebelum render pertama (tanpa kedip).
- Tombol ganti tema: `<x-theme-toggle />`.
- Karena warna memakai token, **biasanya tidak perlu varian `dark:`**. Jika terpaksa: `dark:hidden`, `dark:block` tersedia.

## 3. Tipografi

| Peran | Font | Kelas | Catatan |
|---|---|---|---|
| UI & isi | **Plus Jakarta Sans** (variable 200–800) | `font-sans` (default `<body>`) | Angka tabel/uang: tambah `tabular` |
| Judul editorial (landing) | **Playfair Display** (variable, + italic) | `font-serif` | Hanya untuk headline hero/landing, bukan UI admin |
| Judul landing page | **Outfit** (variable 100–900) | `font-display` | Hanya untuk headline hero/section landing (tebal & sporty); UI admin tetap Plus Jakarta Sans |

Skala yang dipakai konsisten:

| Elemen | Kelas |
|---|---|
| Judul halaman | `text-xl sm:text-2xl font-bold tracking-tight` (sudah di `<x-admin.page-header>`) |
| Judul kartu | `.card-title` (`text-sm font-semibold`) |
| Teks isi | `text-sm` |
| Keterangan | `text-xs text-muted` |
| Label kecil / kolom tabel | `text-[11px] font-semibold uppercase tracking-wider` |
| Angka besar (KPI) | `text-[1.7rem] font-bold tracking-tight tabular` |

Font di-host sendiri (impor di `resources/js/app.js`) sehingga tampilan identik di semua perangkat dan tidak bergantung CDN.

## 4. Bentuk, jarak, bayangan

- **Radius:** kartu `rounded-card` (0.875rem), tombol/input `rounded-lg`, badge `rounded-full`.
- **Jarak:** kelipatan 4 px. Padding kartu `p-5`; jarak antar kartu `gap-4`/`gap-6`; konten admin `max-w-[1400px]`.
- **Bayangan:** `shadow-soft` (kartu), `shadow-float` (hover kartu), `shadow-pop` (dropdown). Di mode gelap bayangan otomatis lebih pekat.

## 5. Kelas komponen (`resources/css/components.css`)

| Kelas | Kegunaan |
|---|---|
| `.card` `.card-hover` `.card-header` `.card-title` `.card-subtitle` | Kartu |
| `.btn` + `.btn-primary` `.btn-secondary` `.btn-ghost` `.btn-danger`; ukuran `.btn-sm` `.btn-icon` | Tombol |
| `.label` `.input` `.hint` | Form |
| `.badge` + `.badge-brand` `-success` `-warning` `-danger` `-neutral` | Label status |
| `.status-label` `.status-dot` | Titik status |
| `.data-table` | Tabel data (bungkus dengan `overflow-x-auto`) |
| `.nav-link` `.nav-section` `.tab` | Navigasi (sidebar, tab) |
| `.kbd` `.skeleton` | Pintasan keyboard, loading |
| `.stagger` `.tabular` `.bg-brand-gradient` | Utilitas |

## 6. Animasi

Satu "gaya gerak": halus, singkat, easing `ease-smooth` (`cubic-bezier(.22,1,.36,1)`).

| Token | Nilai |
|---|---|
| Durasi | `duration-fast` 150 ms · `duration-base` 220 ms · `duration-slow` 380 ms |
| Easing | `ease-smooth` |

| Kelas | Efek | Dipakai untuk |
|---|---|---|
| `animate-fade-in` | Muncul perlahan | Overlay, banner |
| `animate-fade-up` | Muncul sambil naik 10 px | Kartu saat halaman dibuka |
| `animate-scale-in` | Membesar halus | Modal, popover |
| `animate-slide-in-left` / `animate-slide-down` | Geser masuk | Drawer, dropdown |
| `animate-shimmer` (`.skeleton`) | Kilau memuat | Placeholder loading |
| `animate-pulse-soft` | Berdenyut lembut | Indikator "live" |
| `.chart-line` `.chart-bar-x` `.chart-bar-y` | Garis tergambar / batang tumbuh | Grafik |
| `.stagger` pada induk | Anak muncul berurutan (60 ms) | Grid kartu |

Aturan: maksimal satu animasi masuk per elemen, tidak ada animasi looping selain indikator kecil, dan semuanya otomatis dimatikan bagi pengguna dengan `prefers-reduced-motion`.

## 7. Komponen Blade

| Komponen | Contoh |
|---|---|
| `<x-icon name="users" class="h-4 w-4" />` | Ikon garis. Daftar nama ada di `components/icon.blade.php` |
| `<x-brand-logo size="h-9 w-9" sub="Admin Panel" />` | Logo resmi (`public/images/venyou-mark.png`) + wordmark |
| `<x-theme-toggle />` | Tombol mode terang/gelap |
| `<x-admin.page-header title="..." subtitle="..." :crumbs="['Operasional']">…tombol…</x-admin.page-header>` | Header halaman admin |
| `<x-admin.empty-state icon="inbox" title="..." text="..." />` | Keadaan kosong (**wajib** ada untuk setiap daftar) |
| `<x-admin.status :value="'confirmed'" />` | Badge status seragam |
| `<x-admin.toolbar target="#tabel" :statuses="[...]" />` | Pencarian + filter tabel (sisi-klien) |
| `<x-chart.area>` `<x-chart.donut>` `<x-chart.spark>` | Grafik SVG tanpa library, otomatis ikut tema |

## 8. Menambah halaman admin

1. Buat view: `@extends('layouts.admin')`, isi dengan `<x-admin.page-header>` lalu `.card`.
2. Daftarkan route (`admin.xxx.index`).
3. Tambahkan item di `config/admin_menu.php` (satu-satunya tempat menu admin). Langkah lengkap: [STRUCTURE.md](STRUCTURE.md#menambah-menu-baru-4-langkah).
4. Selalu sediakan **empty state**, status **loading** bila perlu, dan uji di mode gelap + lebar HP.

## 9. Checklist sebelum membuka Pull Request

- [ ] Tidak ada warna/hex/`bg-white`/`text-gray-*` langsung; hanya token.
- [ ] Dicek di **mode terang dan gelap**.
- [ ] Dicek di lebar HP (±390 px), tidak ada scroll horizontal pada halaman.
- [ ] Ada empty state; teks bahasa Indonesia, tombol berlabel jelas.
- [ ] Elemen interaktif bisa diakses keyboard (fokus terlihat) dan ikon-saja punya `aria-label`.
- [ ] `./vendor/bin/pint --dirty`, `npm run build`, `php artisan test` lulus.

## 10. Data contoh (pratinjau)

Selama modul belum jadi, halaman admin kosong. Set `VENYOU_DEMO_DATA=true` di `.env` **lokal** untuk menampilkan data contoh fiktif (diberi label di UI). Tabel yang sudah ada selalu dipakai lebih dulu. Wajib `false` (default) di produksi. Lihat `config/venyou.php`.
