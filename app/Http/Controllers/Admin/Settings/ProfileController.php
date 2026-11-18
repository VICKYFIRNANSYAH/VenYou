<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Halaman "Pengaturan · Profil" — KERANGKA SEMENTARA.
 * Modul terkait: Auth, Role & Profil.
 * PIC modul cukup mengisi/mengganti isi controller ini; route & menu sudah terpasang
 * (routes/admin.php, config/admin_menu.php) dan tampilannya ada di resources/views/admin/settings/.
 */
class ProfileController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.profile');
    }
}
