/**
 * Tabel jadwal lapangan: pilih jam mulai, lalu jam selesai (rentang berurutan, satu lapangan).
 *
 * Markup (resources/views/venues/show.blade.php):
 *   [data-timetable data-checkout-url data-date data-max-hours data-preselect]
 *     [data-cell data-court data-hour data-court-name data-price]  .tt-available | .tt-booked | .tt-disabled
 *   [data-summary] ringkasan melayang: data-summary-court/-time/-total/-go/-clear, hint: [data-hint]
 *
 * Tanpa JavaScript, tiap jam kosong tetap berupa tautan ke halaman checkout (1 jam).
 */
const root = document.querySelector('[data-timetable]');

if (root) {
    const summary = document.querySelector('[data-summary]');
    const hint = root.querySelector('[data-hint]');
    const defaultHint = hint?.textContent ?? '';
    const maxHours = Number(root.dataset.maxHours || 4);
    const pad = (n) => String(n).padStart(2, '0');
    const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

    // court -> (jam -> elemen sel)
    const grid = new Map();
    root.querySelectorAll('[data-cell]').forEach((el) => {
        const court = el.dataset.court;
        if (!grid.has(court)) grid.set(court, new Map());
        grid.get(court).set(Number(el.dataset.hour), el);
    });

    const isFree = (court, hour) => grid.get(court)?.get(hour)?.classList.contains('tt-available') ?? false;

    /** Rentang valid: <= maxHours dan semua jam di antaranya kosong. */
    const rangeOk = (court, a, b) => {
        const lo = Math.min(a, b);
        const hi = Math.max(a, b);
        if (hi - lo + 1 > maxHours) return false;
        for (let h = lo; h <= hi; h++) if (!isFree(court, h)) return false;
        return true;
    };

    let selection = null; // { court, start, end } (end inklusif)
    let warning = null; // pesan sekali tampil (mis. rentang tidak valid)

    const setHint = (text) => {
        if (hint) hint.textContent = text;
    };

    const render = () => {
        root.querySelectorAll('.tt-selected').forEach((el) => el.classList.remove('tt-selected'));

        if (!selection) {
            if (summary) summary.hidden = true;
            return;
        }

        const { court, start, end } = selection;
        for (let h = start; h <= end; h++) grid.get(court)?.get(h)?.classList.add('tt-selected');

        const first = grid.get(court).get(start);
        const hours = end - start + 1;
        const total = Number(first.dataset.price) * hours;

        if (summary) {
            summary.hidden = false;
            summary.querySelector('[data-summary-court]').textContent = first.dataset.courtName;
            summary.querySelector('[data-summary-time]').textContent = `${pad(start)}:00 – ${pad(end + 1)}:00 (${hours} jam)`;
            summary.querySelector('[data-summary-total]').textContent = rupiah(total);

            const params = new URLSearchParams({ court_id: court, date: root.dataset.date, start_hour: start, duration: hours });
            summary.querySelector('[data-summary-go]').href = `${root.dataset.checkoutUrl}?${params}`;
        }

        setHint(
            warning ??
                (hours === 1
                    ? 'Klik jam selesai untuk menambah durasi, atau tekan Lanjut untuk memesan 1 jam.'
                    : `${hours} jam dipilih. Klik jam lain untuk memulai pilihan baru.`),
        );
    };

    root.addEventListener('click', (event) => {
        const cell = event.target.closest('[data-cell]');
        if (!cell || !cell.classList.contains('tt-available')) return;

        event.preventDefault(); // JS aktif: ganti perilaku tautan dengan pemilihan rentang

        const court = cell.dataset.court;
        const hour = Number(cell.dataset.hour);
        warning = null;

        if (!selection || selection.court !== court || selection.start !== selection.end) {
            selection = { court, start: hour, end: hour };
        } else if (hour === selection.start) {
            selection = null;
            setHint(defaultHint);
        } else if (rangeOk(court, selection.start, hour)) {
            selection = { court, start: Math.min(selection.start, hour), end: Math.max(selection.start, hour) };
        } else {
            selection = { court, start: hour, end: hour };
            warning = `Jam di antaranya harus kosong dan maksimal ${maxHours} jam berurutan. Pilihan dimulai ulang.`;
        }

        render();
    });

    summary?.querySelector('[data-summary-clear]')?.addEventListener('click', () => {
        selection = null;
        setHint(defaultHint);
        render();
    });

    // Pilihan awal dari katalog (jam & durasi yang dipilih di pencarian)
    if (root.dataset.preselect) {
        try {
            const pre = JSON.parse(root.dataset.preselect);
            const court = String(pre.court_id);
            const end = pre.start + pre.duration - 1;

            if (rangeOk(court, pre.start, end)) {
                selection = { court, start: pre.start, end };
                render();
                grid.get(court)?.get(pre.start)?.scrollIntoView({ block: 'nearest', inline: 'center' });
            }
        } catch {
            /* abaikan data pilihan awal yang rusak */
        }
    }
}
