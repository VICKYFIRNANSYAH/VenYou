<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Halaman "Laporan Transaksi" — KERANGKA SEMENTARA.
 * Modul terkait: Pembayaran, Tiket & Laporan.
 * PIC modul cukup mengisi/mengganti isi controller ini; route & menu sudah terpasang
 * (routes/admin.php, config/admin_menu.php) dan tampilannya ada di resources/views/admin/reports/.
 */
class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index');
    }
}
