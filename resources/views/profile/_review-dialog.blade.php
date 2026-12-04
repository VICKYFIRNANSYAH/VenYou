{{-- Dialog ulasan venue (dipakai tombol [data-review-open] pada riwayat booking) --}}
@if ($errors->has('rating') || $errors->has('comment'))
    <div class="mb-4 flex items-start gap-3 rounded-card border border-danger/30 bg-danger/5 px-4 py-3 text-sm text-danger" role="alert">
        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
        <ul class="space-y-0.5">
            @foreach (array_unique(array_merge($errors->get('rating'), $errors->get('comment'))) as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<dialog id="review-dialog" class="w-[94vw] max-w-md overflow-hidden rounded-2xl border border-line bg-surface p-0 shadow-float">
    <form id="review-form" method="POST" action="" class="p-6">
        @csrf
        <input type="hidden" name="_method" id="review-method" value="POST">
        <h2 class="font-display text-lg font-bold text-ink">Ulasan untuk <span id="review-venue"></span></h2>
        <p class="mt-1 text-xs text-muted">Bagikan pengalaman bermain Anda agar membantu pemain lain.</p>

        <fieldset class="mt-5">
            <legend class="text-xs font-semibold uppercase tracking-wider text-muted">Rating</legend>
            <div class="mt-2 flex flex-row-reverse justify-end gap-1" id="review-stars">
                @foreach ([5, 4, 3, 2, 1] as $n)
                    <input type="radio" name="rating" id="review-star-{{ $n }}" value="{{ $n }}" class="peer sr-only" required>
                    <label for="review-star-{{ $n }}" title="{{ $n }} bintang" class="cursor-pointer text-3xl leading-none text-line transition-colors hover:text-status-checked peer-checked:text-status-checked peer-hover:text-status-checked peer-focus-visible:ring-2 peer-focus-visible:ring-brand">&#9733;</label>
                @endforeach
            </div>
        </fieldset>

        <div class="mt-4">
            <label for="review-comment" class="text-xs font-semibold uppercase tracking-wider text-muted">Ulasan</label>
            <textarea id="review-comment" name="comment" rows="4" minlength="10" maxlength="1000" required
                      class="input mt-2 w-full" placeholder="Ceritakan kondisi lapangan, pelayanan, dan fasilitas (min. 10 karakter)"></textarea>
            <p class="mt-1 text-right text-[11px] text-muted"><span id="review-count">0</span>/1000</p>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-2">
            <button type="submit" form="review-delete-form" id="review-delete" class="btn btn-ghost !text-xs text-danger hidden"
                    onclick="return confirm('Hapus ulasan ini?')">Hapus</button>
            <div class="ml-auto flex gap-2">
                <button type="button" id="review-cancel" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
            </div>
        </div>
    </form>
    <form id="review-delete-form" method="POST" action="" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</dialog>

@push('scripts')
    <script>
        (function () {
            const dialog = document.getElementById('review-dialog');
            if (!dialog) return;
            const form = document.getElementById('review-form');
            const delForm = document.getElementById('review-delete-form');
            const delBtn = document.getElementById('review-delete');
            const comment = document.getElementById('review-comment');
            const counter = document.getElementById('review-count');
            const sync = () => { counter.textContent = comment.value.length; };
            comment.addEventListener('input', sync);

            document.querySelectorAll('[data-review-open]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const d = btn.dataset;
                    document.getElementById('review-venue').textContent = d.venue;
                    form.action = d.action;
                    document.getElementById('review-method').value = d.method;
                    comment.value = d.comment || '';
                    sync();
                    form.querySelectorAll('input[name="rating"]').forEach((r) => { r.checked = r.value === d.rating; });
                    delForm.action = d.delete || '';
                    delBtn.classList.toggle('hidden', !d.delete);
                    form.querySelector('button[type="submit"].btn-primary').textContent = d.delete ? 'Simpan Perubahan' : 'Kirim Ulasan';
                    dialog.showModal();
                });
            });
            document.getElementById('review-cancel').addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
        })();
    </script>
@endpush
