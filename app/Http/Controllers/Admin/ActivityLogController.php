<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Demo\DemoData;
use Illuminate\View\View;

/**
 * Halaman "Activity Log" — KERANGKA SEMENTARA.
 * Modul terkait: Activity Log (belum ada PIC).
 * PIC modul cukup mengisi/mengganti isi controller ini; route & menu sudah terpasang
 * (routes/admin.php, config/admin_menu.php) dan tampilannya ada di resources/views/admin/activity-logs/.
 */
class ActivityLogController extends Controller
{
    public function index(): View
    {
        return view('admin.activity-logs.index', [
            'rows' => DemoData::preview(fn () => DemoData::activities(12)),
        ]);
    }
}
