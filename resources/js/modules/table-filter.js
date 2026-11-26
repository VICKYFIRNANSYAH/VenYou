/**
 * Filter dan Sortir tabel sisi-klien untuk seluruh tabel panel admin VenYou.
 *
 * Filter:
 *   <input data-table-search="#tabel">       -> cari teks di semua kolom
 *   <select data-table-status="#tabel">      -> cocokkan atribut data-status pada <tr>
 * Baris yang tidak cocok disembunyikan; elemen [data-table-empty] tampil bila tidak ada hasil.
 *
 * Sortir:
 *   Klik pada <th> di tabel .data-table
 *   Siklus 3-arah:
 *     - Kolom tanggal/angka: Default -> Terbaru / Paling Banyak (desc) -> Terlama / Sedikit (asc) -> Default
 *     - Kolom teks: Default -> A-Z (asc) -> Z-A (desc) -> Default
 */

// Helper untuk parse tanggal (ISO atau format Indonesia "25 Nov 2026, 14:00" / "25 Nov 2026")
const parseDateValue = (str) => {
    if (!str) return null;
    const trimmed = String(str).trim();
    const iso = Date.parse(trimmed);
    if (!isNaN(iso)) return iso;

    const months = {
        jan: 0, feb: 1, mar: 2, apr: 3, mei: 4, jun: 5,
        jul: 6, agu: 7, ags: 7, sep: 8, okt: 9, nov: 10, des: 11
    };
    const match = trimmed.toLowerCase().match(/(\d{1,2})\s+([a-z]{3})\s+(\d{4})(?:[,\s]+(\d{1,2}):(\d{2}))?/);
    if (match) {
        const day = parseInt(match[1], 10);
        const month = months[match[2]];
        const year = parseInt(match[3], 10);
        const hour = match[4] ? parseInt(match[4], 10) : 0;
        const min = match[5] ? parseInt(match[5], 10) : 0;
        if (month !== undefined) {
            return new Date(year, month, day, hour, min).getTime();
        }
    }
    return null;
};

// Helper untuk parse angka (rupiah, jam, digit desimal/negatif)
const parseNumericValue = (str) => {
    if (!str) return null;
    const trimmed = String(str).trim();
    if (!/\d/.test(trimmed)) return null;

    const isNegative = trimmed.includes('-') || trimmed.includes('−');
    const cleaned = trimmed.replace(/[^\d]/g, '');
    if (cleaned !== '') {
        const num = parseFloat(cleaned);
        return isNegative ? -num : num;
    }
    return null;
};

const filterTable = (selector) => {
    const table = document.querySelector(selector);
    if (!table) return;

    const query = (document.querySelector(`[data-table-search="${selector}"]`)?.value || '').trim().toLowerCase();
    const status = document.querySelector(`[data-table-status="${selector}"]`)?.value || '';

    let visible = 0;
    table.querySelectorAll('tbody tr').forEach((row) => {
        const matchText = !query || row.textContent.toLowerCase().includes(query);
        const matchStatus = !status || row.dataset.status === status;
        const show = matchText && matchStatus;
        row.classList.toggle('hidden', !show);
        if (show) visible += 1;
    });

    document.querySelector(`[data-table-empty="${selector}"]`)?.classList.toggle('hidden', visible > 0);
};

const initTableSorting = () => {
    document.querySelectorAll('table.data-table').forEach((table) => {
        const headers = table.querySelectorAll('thead th');
        const tbody = table.querySelector('tbody');
        if (!tbody) return;

        // Simpan index awal baris untuk kembali ke urutan default
        tbody.querySelectorAll('tr').forEach((row, idx) => {
            if (!row.dataset.origIdx) {
                row.dataset.origIdx = idx;
            }
        });

        headers.forEach((th, colIdx) => {
            // Lewati kolom checkbox, kolom aksi, atau kolom yang dinonaktifkan
            if (
                th.dataset.sortable === 'false' ||
                th.querySelector('input[type="checkbox"]') ||
                /^(aksi|action)$/i.test(th.textContent.trim())
            ) {
                return;
            }

            th.classList.add('cursor-pointer', 'select-none', 'group', 'hover:text-brand', 'transition-colors');

            // Pasang ikon indikator sortir jika belum ada
            let indicator = th.querySelector('.table-sort-indicator');
            if (!indicator) {
                indicator = document.createElement('span');
                indicator.className = 'table-sort-indicator inline-flex items-center ml-1.5 text-muted/40 group-hover:text-muted transition-colors align-middle';
                indicator.innerHTML = `<svg class="h-3 w-3 inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 15l5 5 5-5M7 9l5-5 5 5"/></svg>`;
                th.appendChild(indicator);
                th.setAttribute('title', 'Klik untuk mengurutkan');
            }

            // Hapus onclick lama jika ada
            th.onclick = () => {
                const rows = Array.from(tbody.querySelectorAll('tr'));
                if (rows.length === 0) return;

                // Tentukan tipe data kolom berdasarkan sampel data
                let isDate = false;
                let isNumber = false;
                for (const r of rows) {
                    const cell = r.cells[colIdx];
                    if (!cell) continue;
                    const val = cell.dataset.sortValue !== undefined ? cell.dataset.sortValue : cell.textContent.trim();
                    if (!val) continue;

                    if (cell.dataset.sortType === 'date' || parseDateValue(val) !== null) {
                        isDate = true;
                        break;
                    }
                    if (cell.dataset.sortType === 'number' || (parseNumericValue(val) !== null && !/[a-zA-Z]{3,}/.test(val.replace(/(Rp|jam|wib|\+|\-)/gi, '')))) {
                        isNumber = true;
                        break;
                    }
                    break;
                }

                const currentDir = th.dataset.sortDir || 'default';
                let nextDir = 'default';

                // Siklus 3 arah:
                // Tanggal/Angka: default -> desc (Terbaru / Paling Banyak) -> asc (Terlama / Sedikit) -> default
                // Teks: default -> asc (A-Z) -> desc (Z-A) -> default
                if (isDate || isNumber) {
                    if (currentDir === 'default') nextDir = 'desc';
                    else if (currentDir === 'desc') nextDir = 'asc';
                    else nextDir = 'default';
                } else {
                    if (currentDir === 'default') nextDir = 'asc';
                    else if (currentDir === 'asc') nextDir = 'desc';
                    else nextDir = 'default';
                }

                // Reset seluruh header lain di tabel
                headers.forEach((otherTh) => {
                    if (otherTh !== th) {
                        delete otherTh.dataset.sortDir;
                        const ind = otherTh.querySelector('.table-sort-indicator');
                        if (ind) {
                            ind.className = 'table-sort-indicator inline-flex items-center ml-1.5 text-muted/40 group-hover:text-muted transition-colors align-middle';
                            ind.innerHTML = `<svg class="h-3 w-3 inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 15l5 5 5-5M7 9l5-5 5 5"/></svg>`;
                        }
                        otherTh.setAttribute('title', 'Klik untuk mengurutkan');
                    }
                });

                // Perbarui status header aktif
                th.dataset.sortDir = nextDir;
                if (nextDir === 'desc') {
                    indicator.className = 'table-sort-indicator inline-flex items-center ml-1.5 text-brand font-bold transition-colors align-middle';
                    indicator.innerHTML = `<svg class="h-3.5 w-3.5 inline text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>`;
                    const labelDesc = isDate ? 'Terbaru' : (isNumber ? 'Paling Banyak' : 'Z-A');
                    const labelNext = isDate ? 'Terlama' : (isNumber ? 'Paling Sedikit' : 'Default');
                    th.setAttribute('title', `Diurutkan: ${labelDesc} (Klik untuk ${labelNext})`);
                } else if (nextDir === 'asc') {
                    indicator.className = 'table-sort-indicator inline-flex items-center ml-1.5 text-brand font-bold transition-colors align-middle';
                    indicator.innerHTML = `<svg class="h-3.5 w-3.5 inline text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 19V5M5 12l7-7 7 7"/></svg>`;
                    const labelAsc = isDate ? 'Terlama' : (isNumber ? 'Paling Sedikit' : 'A-Z');
                    const labelNext = isDate ? 'Default' : (isNumber ? 'Default' : 'Z-A');
                    th.setAttribute('title', `Diurutkan: ${labelAsc} (Klik untuk ${labelNext})`);
                } else {
                    indicator.className = 'table-sort-indicator inline-flex items-center ml-1.5 text-muted/40 group-hover:text-muted transition-colors align-middle';
                    indicator.innerHTML = `<svg class="h-3 w-3 inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 15l5 5 5-5M7 9l5-5 5 5"/></svg>`;
                    th.setAttribute('title', 'Urutan Default (Klik untuk mengurutkan)');
                }

                // Pengurutan baris DOM
                if (nextDir === 'default') {
                    rows.sort((a, b) => Number(a.dataset.origIdx || 0) - Number(b.dataset.origIdx || 0));
                } else {
                    rows.sort((a, b) => {
                        const cellA = a.cells[colIdx];
                        const cellB = b.cells[colIdx];
                        if (!cellA || !cellB) return 0;

                        const rawA = cellA.dataset.sortValue !== undefined ? cellA.dataset.sortValue : cellA.textContent.trim();
                        const rawB = cellB.dataset.sortValue !== undefined ? cellB.dataset.sortValue : cellB.textContent.trim();

                        let diff = 0;
                        if (isDate) {
                            const dateA = parseDateValue(rawA) ?? 0;
                            const dateB = parseDateValue(rawB) ?? 0;
                            diff = dateA - dateB;
                        } else if (isNumber) {
                            const numA = parseNumericValue(rawA) ?? 0;
                            const numB = parseNumericValue(rawB) ?? 0;
                            diff = numA - numB;
                        } else {
                            diff = String(rawA).localeCompare(String(rawB), 'id', { numeric: true, sensitivity: 'base' });
                        }

                        return nextDir === 'desc' ? -diff : diff;
                    });
                }

                // Pasang kembali baris yang sudah terurut
                rows.forEach((r) => tbody.appendChild(r));
            };
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initTableSorting();
});

// Bila dipanggil ulang setelah pembaruan DOM dinamis (mis. AJAX)
window.initTableSorting = initTableSorting;

document.addEventListener('input', (event) => {
    const target = event.target.closest('[data-table-search]');
    if (target) filterTable(target.dataset.tableSearch);
});

document.addEventListener('change', (event) => {
    const target = event.target.closest('[data-table-status]');
    if (target) filterTable(target.dataset.tableStatus);
});
