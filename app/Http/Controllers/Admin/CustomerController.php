<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Demo\DemoData;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/**
 * Halaman "Customer" — KERANGKA SEMENTARA.
 * Modul terkait: Auth, Role & Profil.
 * PIC modul cukup mengisi/mengganti isi controller ini; route & menu sudah terpasang
 * (routes/admin.php, config/admin_menu.php) dan tampilannya ada di resources/views/admin/customers/.
 */
class CustomerController extends Controller
{
    public function index(): View
    {
        $rows = [];

        // Tabel users sudah ada, jadi ditampilkan apa adanya (peran customer menyusul bersama modul Auth).
        if (Schema::hasTable('users') && DB::table('users')->exists()) {
            $rows = DB::table('users')->latest('id')->limit(50)->get()->map(fn ($u) => [
                'name' => $u->name,
                'email' => $u->email,
                'phone' => '-',
                'bookings' => 0,
                'spent' => 0,
                'joined' => Carbon::parse($u->created_at)->translatedFormat('d M Y'),
                'status' => 'active',
            ])->all();
        }

        return view('admin.customers.index', [
            'rows' => $rows ?: DemoData::preview(fn () => DemoData::customers()),
            'isDemo' => ! $rows && config('venyou.demo_data'),
        ]);
    }
}
