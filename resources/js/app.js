// Font di-host sendiri lewat npm (bukan CDN) supaya tampilan sama di setiap perangkat/anggota tim.
import '@fontsource-variable/plus-jakarta-sans'; // 200–800
import '@fontsource-variable/outfit'; // 100–900, judul landing page (font-display)
import '@fontsource-variable/playfair-display'; // 400–900
import '@fontsource-variable/playfair-display/wght-italic.css';

// Perilaku antarmuka (satu berkas = satu tanggung jawab)
import './modules/theme'; // mode terang/gelap
import './modules/admin-shell'; // sidebar, dropdown, pintasan keyboard
import './modules/table-filter'; // pencarian & filter tabel sisi-klien
import './modules/landing'; // landing page: scroll halus, animasi reveal, menu mobile
import './modules/auto-submit'; // filter katalog terkirim otomatis
import './modules/catalog-preview'; // preview gambar saat hover baris tabel katalog
import './modules/countdown'; // hitung mundur batas bayar
import './modules/timetable'; // tabel jadwal & pemilihan rentang jam
import './modules/gallery'; // galeri foto venue
import './modules/notify'; // toast & dialog konfirmasi global
import './modules/chatbot'; // asisten floating chatbot (pengguna login)
