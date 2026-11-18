<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Demo\DemoData;
use Illuminate\View\View;

/**
 * Halaman "Accounting" — KERANGKA SEMENTARA.
 * Modul terkait: Pembayaran, Tiket & Laporan.
 * PIC modul cukup mengisi/mengganti isi controller ini; route & menu sudah terpasang
 * (routes/admin.php, config/admin_menu.php) dan tampilannya ada di resources/views/admin/accounting/.
 */
class AccountingController extends Controller
{
    public function index(): View
    {
        $rows = DemoData::preview(fn () => DemoData::transactions());

        return view('admin.accounting.index', [
            'rows' => $rows,
            'in' => collect($rows)->where('type', 'in')->where('status', 'verified')->sum('amount'),
            'out' => collect($rows)->where('type', 'out')->sum('amount'),
            'pending' => collect($rows)->where('status', 'pending')->sum('amount'),
        ]);
    }
}
