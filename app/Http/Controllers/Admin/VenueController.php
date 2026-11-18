<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Demo\DemoData;
use Illuminate\View\View;

/**
 * Halaman "Venue & Lapangan" — KERANGKA SEMENTARA.
 * Modul terkait: Master Data Venue & Lapangan.
 * PIC modul cukup mengisi/mengganti isi controller ini; route & menu sudah terpasang
 * (routes/admin.php, config/admin_menu.php) dan tampilannya ada di resources/views/admin/venues/.
 */
class VenueController extends Controller
{
    public function index(): View
    {
        return view('admin.venues.index', [
            'venues' => DemoData::preview(fn () => DemoData::venues()),
        ]);
    }
}
