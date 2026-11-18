/**
 * Mode terang / gelap.
 *
 * Nilai tersimpan di localStorage ("venyou-theme"): "light" | "dark" | "system".
 * Penerapan awal dilakukan oleh skrip inline di partials/head.blade.php (sebelum
 * halaman digambar) agar tidak berkedip. File ini hanya menangani tombol toggle.
 */
const KEY = 'venyou-theme';

const systemDark = () => window.matchMedia('(prefers-color-scheme: dark)').matches;

const resolve = (pref) => (pref === 'system' || !pref ? (systemDark() ? 'dark' : 'light') : pref);

const read = () => {
    try {
        return localStorage.getItem(KEY) || 'system';
    } catch {
        return 'system';
    }
};

const apply = (pref) => {
    document.documentElement.setAttribute('data-theme', resolve(pref));
};

const save = (pref) => {
    try {
        localStorage.setItem(KEY, pref);
    } catch {
        /* penyimpanan diblokir: tema tetap berlaku untuk sesi ini */
    }
};

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-theme-toggle]');
    if (!button) return;

    const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    save(next);
    apply(next);
});

// Ikuti perubahan tema sistem selama pengguna belum memilih manual.
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    if (read() === 'system') apply('system');
});
