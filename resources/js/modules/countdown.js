/**
 * Hitung mundur batas bayar: <span data-countdown="2026-11-19T10:30:00+07:00">--:--</span>
 * Saat habis, halaman dimuat ulang agar status terbaru (kedaluwarsa) tampil.
 */
const pad = (n) => String(n).padStart(2, '0');

document.querySelectorAll('[data-countdown]').forEach((el) => {
    const end = new Date(el.dataset.countdown).getTime();
    if (Number.isNaN(end)) return;

    const tick = () => {
        const left = Math.max(0, Math.floor((end - Date.now()) / 1000));
        el.textContent = `${pad(Math.floor(left / 60))}:${pad(left % 60)}`;

        if (left <= 0) {
            clearInterval(timer);
            window.location.reload();
        }
    };

    const timer = setInterval(tick, 1000);
    tick();
});
