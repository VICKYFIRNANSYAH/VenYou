<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Demo\DemoData;
use Illuminate\View\View;

/**
 * Halaman "Verifikasi Pembayaran" — KERANGKA SEMENTARA.
 * Modul terkait: Pembayaran, Tiket & Laporan.
 * PIC modul cukup mengisi/mengganti isi controller ini; route & menu sudah terpasang
 * (routes/admin.php, config/admin_menu.php) dan tampilannya ada di resources/views/admin/payments/.
 */
class PaymentController extends Controller
{
    public function index(): View
    {
        $rows = DemoData::preview(fn () => DemoData::transactions());

        return view('admin.payments.index', [
            'rows' => collect($rows)->where('type', 'in')->values()->all(),
        ]);
    }
}
