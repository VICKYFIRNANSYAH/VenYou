/**
 * Filter tabel sisi-klien (cukup untuk tabel kecil).
 *   <input data-table-search="#tabel">       -> cari teks di semua kolom
 *   <select data-table-status="#tabel">      -> cocokkan atribut data-status pada <tr>
 * Baris yang tidak cocok disembunyikan; elemen [data-table-empty] tampil bila tidak ada hasil.
 */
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

document.addEventListener('input', (event) => {
    const target = event.target.closest('[data-table-search]');
    if (target) filterTable(target.dataset.tableSearch);
});

document.addEventListener('change', (event) => {
    const target = event.target.closest('[data-table-status]');
    if (target) filterTable(target.dataset.tableStatus);
});
