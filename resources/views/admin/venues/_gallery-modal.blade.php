{{-- Modal Galeri Foto Venue: unggah banyak foto (otomatis dikompres), keterangan, urutan, hapus. Butuh $v (array venue). --}}
@php
    $galleryPhotos = collect($v['photos'] ?? []);
    $galleryMax = \App\Models\VenuePhoto::MAX_PER_VENUE;
    $galleryFull = $galleryPhotos->count() >= $galleryMax;
@endphp
<dialog id="modal-gallery-venue-{{ $v['id'] }}" style="margin: auto;" class="fixed inset-0 m-auto max-h-[90vh] overflow-y-auto rounded-2xl p-0 border border-line bg-surface max-w-3xl w-full shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm">
    <div class="p-6">
        <div class="flex items-center justify-between border-b border-line pb-4">
            <div>
                <h3 class="text-base font-bold text-ink">Galeri Foto: {{ $v['name'] }}</h3>
                <p class="text-xs text-muted">{{ $galleryPhotos->count() }} dari {{ $galleryMax }} foto. Foto pertama tampil paling awal di halaman venue.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-gallery-venue-{{ $v['id'] }}').close()" class="btn btn-ghost btn-icon btn-sm text-muted" aria-label="Tutup">
                <x-icon name="close" class="h-4 w-4" />
            </button>
        </div>

        {{-- Unggah banyak foto sekaligus --}}
        <form method="POST" action="{{ route('admin.venues.photos.store', $v['id']) }}" enctype="multipart/form-data" class="mt-4 rounded-xl border border-dashed border-line bg-canvas/40 p-4">
            @csrf
            <label class="label text-xs font-semibold text-ink" for="gallery-input-{{ $v['id'] }}">Tambah foto</label>
            <input id="gallery-input-{{ $v['id'] }}" type="file" name="photos[]" multiple required @disabled($galleryFull)
                   accept="image/png,image/jpeg,image/webp"
                   onchange="document.getElementById('gallery-count-{{ $v['id'] }}').textContent = this.files.length ? this.files.length + ' foto dipilih' : ''"
                   class="input w-full text-xs !py-1.5">
            <p class="mt-1 text-[11px] text-muted">
                Bisa pilih beberapa foto sekaligus (maksimal 10 per unggah, 5MB per foto). Format JPG, PNG, atau WEBP.
                Otomatis dikecilkan, diubah ke WebP, dan dibuatkan thumbnail.
            </p>
            @if ($galleryFull)
                <p class="mt-1 text-[11px] font-semibold text-danger">Galeri penuh. Hapus foto lama untuk menambah yang baru.</p>
            @endif
            @foreach ($errors->get('photos') as $m) <p class="mt-1 text-[11px] font-semibold text-danger">{{ $m }}</p> @endforeach
            @foreach ($errors->get('photos.*') as $messages) @foreach ($messages as $m) <p class="mt-1 text-[11px] font-semibold text-danger">{{ $m }}</p> @endforeach @endforeach
            <div class="mt-3 flex items-center justify-between gap-3">
                <span id="gallery-count-{{ $v['id'] }}" class="text-[11px] font-semibold text-success"></span>
                <button type="submit" class="btn btn-primary btn-sm" @disabled($galleryFull)>
                    <x-icon name="upload" class="h-3.5 w-3.5" />
                    <span>Unggah foto</span>
                </button>
            </div>
        </form>

        {{-- Daftar foto --}}
        @if ($galleryPhotos->isEmpty())
            <p class="mt-5 rounded-xl border border-line p-6 text-center text-sm text-muted">
                Belum ada foto galeri. Halaman venue memakai foto cover sebagai gambar utama.
            </p>
        @else
            <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach ($galleryPhotos as $i => $photo)
                    <li class="flex gap-3 rounded-xl border border-line p-3">
                        <img src="{{ $photo->thumb_url }}" alt="{{ $photo->caption ?? $v['name'] }}" loading="lazy" class="h-20 w-28 shrink-0 rounded-lg object-cover ring-1 ring-line">
                        <div class="min-w-0 flex-1 space-y-2">
                            <form method="POST" action="{{ route('admin.venues.photos.update', [$v['id'], $photo->id]) }}" class="flex gap-1.5">
                                @csrf
                                @method('PUT')
                                <input type="text" name="caption" value="{{ $photo->caption }}" maxlength="80" placeholder="Keterangan (opsional)" aria-label="Keterangan foto" class="input w-full !py-1 text-xs">
                                <button type="submit" class="btn btn-secondary btn-sm !px-2.5 text-xs">Simpan</button>
                            </form>
                            <div class="flex items-center gap-1.5">
                                <span class="badge badge-neutral !py-0 !px-2 !text-[10px]">#{{ $i + 1 }}</span>
                                <form method="POST" action="{{ route('admin.venues.photos.move', [$v['id'], $photo->id]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" class="btn btn-ghost btn-icon !h-7 !w-7 text-muted hover:text-brand" aria-label="Naikkan urutan" title="Naikkan" @disabled($i === 0)>
                                        <x-icon name="chevron-left" class="h-4 w-4 rotate-90" />
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.venues.photos.move', [$v['id'], $photo->id]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" class="btn btn-ghost btn-icon !h-7 !w-7 text-muted hover:text-brand" aria-label="Turunkan urutan" title="Turunkan" @disabled($i === $galleryPhotos->count() - 1)>
                                        <x-icon name="chevron-left" class="h-4 w-4 -rotate-90" />
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.venues.photos.destroy', [$v['id'], $photo->id]) }}" class="ml-auto" data-confirm="Hapus foto ini dari galeri?" data-confirm-title="Hapus Foto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-icon !h-7 !w-7 text-muted hover:text-danger" aria-label="Hapus foto" title="Hapus">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="mt-5 flex justify-end border-t border-line pt-4">
            <button type="button" onclick="document.getElementById('modal-gallery-venue-{{ $v['id'] }}').close()" class="btn btn-secondary">Tutup</button>
        </div>
    </div>
</dialog>
