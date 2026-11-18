<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Support\Demo\DemoData;
use Illuminate\View\View;

/**
 * Halaman "Pengaturan · Pengguna" — KERANGKA SEMENTARA.
 * Modul terkait: Auth, Role & Profil.
 * PIC modul cukup mengisi/mengganti isi controller ini; route & menu sudah terpasang
 * (routes/admin.php, config/admin_menu.php) dan tampilannya ada di resources/views/admin/settings/.
 */
class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.users', [
            'rows' => DemoData::preview(fn () => DemoData::adminUsers()),
        ]);
    }
}
