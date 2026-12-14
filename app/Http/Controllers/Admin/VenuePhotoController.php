<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use App\Models\VenuePhoto;
use App\Services\ImageCompressionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Galeri foto venue: unggah banyak foto sekaligus (otomatis dikompres ke WebP + thumbnail),
 * ubah keterangan, atur urutan, dan hapus.
 */
class VenuePhotoController extends Controller
{
    public function __construct(
        protected ImageCompressionService $imageOptimizer
    ) {}

    public function store(Request $request, Venue $venue): RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:10'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120', 'dimensions:max_width=8000,max_height=8000'],
        ], [
            'photos.required' => 'Pilih minimal satu foto.',
            'photos.max' => 'Maksimal 10 foto sekali unggah.',
            'photos.*.image' => 'Setiap file harus berupa gambar.',
            'photos.*.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran tiap foto maksimal 5MB.',
            'photos.*.dimensions' => 'Dimensi foto terlalu besar (maksimal 8000x8000 piksel).',
        ]);

        $remaining = VenuePhoto::MAX_PER_VENUE - $venue->photos()->count();
        if ($remaining <= 0) {
            return back()->with('error', 'Galeri sudah penuh (maksimal '.VenuePhoto::MAX_PER_VENUE.' foto). Hapus foto lama dulu.');
        }

        $files = array_slice($request->file('photos'), 0, $remaining);
        $next = VenuePhoto::where('venue_id', $venue->id)->exists()
            ? (int) VenuePhoto::where('venue_id', $venue->id)->max('sort') + 1
            : 0;

        foreach ($files as $file) {
            $venue->photos()->create([
                'path' => $this->imageOptimizer->compressAndStore($file, 'venues/gallery'),
                'sort' => $next++,
            ]);
        }

        $skipped = count($request->file('photos')) - count($files);
        $message = count($files).' foto ditambahkan ke galeri '.$venue->name.'.';
        if ($skipped > 0) {
            $message .= " {$skipped} foto dilewati karena melebihi batas ".VenuePhoto::MAX_PER_VENUE.' foto.';
        }

        return back()->with('success', $message)->with('open_gallery', $venue->id);
    }

    public function update(Request $request, Venue $venue, VenuePhoto $photo): RedirectResponse
    {
        $this->ensureBelongs($venue, $photo);

        $data = $request->validate(['caption' => ['nullable', 'string', 'max:80']]);
        $photo->update(['caption' => ($data['caption'] ?? null) !== '' ? ($data['caption'] ?? null) : null]);

        return back()->with('success', 'Keterangan foto disimpan.')->with('open_gallery', $venue->id);
    }

    public function move(Request $request, Venue $venue, VenuePhoto $photo): RedirectResponse
    {
        $this->ensureBelongs($venue, $photo);

        $direction = $request->validate(['direction' => ['required', 'in:up,down']])['direction'];

        $ids = $venue->photos()->pluck('id')->all();
        $index = array_search($photo->id, $ids, true);
        $swap = $direction === 'up' ? $index - 1 : $index + 1;

        if ($index !== false && isset($ids[$swap])) {
            [$ids[$index], $ids[$swap]] = [$ids[$swap], $ids[$index]];
            $this->renumber($ids);
        }

        return back()->with('open_gallery', $venue->id);
    }

    public function destroy(Venue $venue, VenuePhoto $photo): RedirectResponse
    {
        $this->ensureBelongs($venue, $photo);

        // Hanya file hasil unggahan yang dihapus dari disk; aset bawaan di folder public dibiarkan.
        if ($photo->isUploaded()) {
            $this->imageOptimizer->delete($photo->path);
        }
        $photo->delete();

        $this->renumber($venue->photos()->pluck('id')->all());

        return back()->with('success', 'Foto dihapus dari galeri.')->with('open_gallery', $venue->id);
    }

    private function ensureBelongs(Venue $venue, VenuePhoto $photo): void
    {
        abort_unless($photo->venue_id === $venue->id, 404);
    }

    /** @param  array<int, int>  $orderedIds */
    private function renumber(array $orderedIds): void
    {
        foreach (array_values($orderedIds) as $position => $id) {
            VenuePhoto::whereKey($id)->update(['sort' => $position]);
        }
    }
}
