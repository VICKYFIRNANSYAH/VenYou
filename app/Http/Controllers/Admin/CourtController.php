<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    public function store(Request $request, Venue $venue): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surface' => ['required', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:100'],
            'price_per_hour' => ['required', 'integer', 'min:10000', 'max:50000000'],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama lapangan wajib diisi.',
            'surface.required' => 'Jenis lantai lapangan wajib dipilih.',
            'price_per_hour.required' => 'Tarif sewa per jam wajib diisi.',
            'price_per_hour.min' => 'Tarif sewa minimal Rp 10.000.',
        ]);

        $court = $venue->allCourts()->create([
            'name' => $validated['name'],
            'surface' => $validated['surface'],
            'size' => $validated['size'] ?? 'Standar',
            'price_per_hour' => $validated['price_per_hour'],
            'is_active' => (bool) $validated['is_active'],
        ]);

        return back()->with('success', "Lapangan {$court->name} berhasil ditambahkan ke venue {$venue->name}.");
    }

    public function update(Request $request, Court $court): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surface' => ['required', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:100'],
            'price_per_hour' => ['required', 'integer', 'min:10000', 'max:50000000'],
            'is_active' => ['required', 'boolean'],
        ], [
            'name.required' => 'Nama lapangan wajib diisi.',
            'surface.required' => 'Jenis lantai lapangan wajib dipilih.',
            'price_per_hour.required' => 'Tarif sewa per jam wajib diisi.',
            'price_per_hour.min' => 'Tarif sewa minimal Rp 10.000.',
        ]);

        $court->update([
            'name' => $validated['name'],
            'surface' => $validated['surface'],
            'size' => $validated['size'] ?? 'Standar',
            'price_per_hour' => $validated['price_per_hour'],
            'is_active' => (bool) $validated['is_active'],
        ]);

        return back()->with('success', "Data lapangan {$court->name} berhasil diperbarui.");
    }

    public function updateStatus(Request $request, Court $court): RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $court->update(['is_active' => (bool) $validated['is_active']]);
        $statusText = $court->is_active ? 'diaktifkan' : 'dinonaktifkan (pemeliharaan)';

        return back()->with('success', "Status lapangan {$court->name} berhasil {$statusText}.");
    }

    public function destroy(Court $court): RedirectResponse
    {
        $name = $court->name;
        $court->delete();

        return back()->with('success', "Lapangan {$name} berhasil dihapus.");
    }
}
