// Font di-host sendiri lewat npm (bukan CDN) supaya tampilan sama di setiap perangkat/anggota tim.
import '@fontsource-variable/plus-jakarta-sans'; // 200–800
import '@fontsource-variable/outfit'; // 100–900, judul landing page (font-display)
import '@fontsource-variable/playfair-display'; // 400–900
import '@fontsource-variable/playfair-display/wght-italic.css';

import './bootstrap';

// Perilaku antarmuka (satu berkas = satu tanggung jawab)
import './modules/theme'; // mode terang/gelap
import './modules/admin-shell'; // sidebar, dropdown, pintasan keyboard
import './modules/table-filter'; // pencarian & filter tabel sisi-klien
import './modules/landing'; // landing page: scroll halus, animasi reveal, menu mobile
