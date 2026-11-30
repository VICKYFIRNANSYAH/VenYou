{{--
    Dialog konfirmasi global (pengganti confirm() bawaan browser). Cukup satu per halaman, sudah dimuat di partials/alerts.
    Pakai deklaratif:  <form data-confirm="Hapus venue ini?" data-confirm-title="Hapus venue" data-confirm-text="Ya, hapus">
                       <button type="submit" data-confirm="..."> (untuk tombol bernama/bervalue di dalam form)
    Pakai dari JS:     if (await window.confirmAction({ message: '...', tone: 'primary' })) { ... }
    Tone: danger (bawaan, untuk hapus/batal) | primary (aksi biasa).
--}}
<dialog id="confirm-dialog" aria-labelledby="confirm-dialog-title" aria-describedby="confirm-dialog-message"
        class="w-full max-w-sm rounded-2xl border border-line bg-surface p-0 shadow-pop">
    <form method="dialog" class="p-6">
        <div class="flex items-start gap-4">
            <span data-confirm-icon="danger" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-danger/15 text-danger">
                <x-icon name="alert-triangle" class="h-5 w-5" />
            </span>
            <span data-confirm-icon="primary" class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand/15 text-brand">
                <x-icon name="info" class="h-5 w-5" />
            </span>

            <div class="min-w-0 flex-1">
                <h3 id="confirm-dialog-title" data-confirm-title class="text-base font-bold text-ink">Konfirmasi</h3>
                <p id="confirm-dialog-message" data-confirm-message class="mt-1 text-sm leading-relaxed text-muted"></p>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <button type="submit" value="cancel" data-confirm-cancel class="btn btn-secondary btn-sm">Batal</button>
            <button type="submit" value="confirm" data-confirm-ok class="btn btn-danger btn-sm">Ya, lanjutkan</button>
        </div>
    </form>
</dialog>
