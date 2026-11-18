<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Demo\DemoData;
use Illuminate\View\View;

/**
 * Halaman "Reservasi" — KERANGKA SEMENTARA.
 * Modul terkait: Reservasi & Jadwal.
 * PIC modul cukup mengisi/mengganti isi controller ini; route & menu sudah terpasang
 * (routes/admin.php, config/admin_menu.php) dan tampilannya ada di resources/views/admin/bookings/.
 */
class BookingController extends Controller
{
    public function index(): View
    {
        return view('admin.bookings.index', [
            'rows' => DemoData::preview(fn () => DemoData::bookings(10)),
        ]);
    }
}
