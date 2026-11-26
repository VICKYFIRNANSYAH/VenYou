<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Services\Export\SimpleXlsxExporter;
use App\Support\Demo\DemoData;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CustomerController extends Controller
{
    public function index(): View
    {
        $paginator = null;
        $customerQuery = User::query()
            ->where('role', User::ROLE_CUSTOMER)
            ->withCount('bookings')
            ->withSum(['bookings as total_spent' => function ($query) {
                $query->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED]);
            }], 'total_amount')
            ->latest('id');

        if (User::where('role', User::ROLE_CUSTOMER)->exists()) {
            $paginator = $customerQuery->paginate(15)->withQueryString();
            $rows = collect($paginator->items())->map(fn (User $u) => [
                'name' => $u->name,
                'email' => $u->email,
                'phone' => $u->phone ?? '-',
                'bookings' => (int) $u->bookings_count,
                'spent' => (int) ($u->total_spent ?? 0),
                'joined' => Carbon::parse($u->created_at)->translatedFormat('d M Y'),
                'status' => $u->status ?? 'active',
            ])->all();
        } else {
            $rows = DemoData::preview(fn () => DemoData::customers());
        }

        return view('admin.customers.index', [
            'rows' => $rows,
            'paginator' => $paginator,
            'isDemo' => ! $paginator && config('venyou.demo_data'),
        ]);
    }

    /**
     * Unduh data pelanggan dalam format XLSX.
     */
    public function export(Request $request): BinaryFileResponse
    {
        $rows = [];
        $no = 1;
        $totalBookings = 0;
        $totalSpent = 0;

        if (User::where('role', User::ROLE_CUSTOMER)->exists()) {
            $customers = User::query()
                ->where('role', User::ROLE_CUSTOMER)
                ->withCount('bookings')
                ->withSum(['bookings as total_spent' => function ($query) {
                    $query->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED]);
                }], 'total_amount')
                ->latest('id')
                ->get();

            foreach ($customers as $u) {
                $bCount = (int) $u->bookings_count;
                $spent = (int) ($u->total_spent ?? 0);
                $totalBookings += $bCount;
                $totalSpent += $spent;

                $rows[] = [
                    $no++,
                    $u->name,
                    $u->email,
                    $u->phone ?: '-',
                    $bCount,
                    $spent,
                    $u->created_at ? $u->created_at->format('Y-m-d') : '-',
                    ($u->status ?? 'active') === 'active' ? 'Aktif' : 'Nonaktif',
                ];
            }
        } else {
            $demoRows = DemoData::preview(fn () => DemoData::customers());
            foreach ($demoRows as $c) {
                $bCount = (int) ($c['bookings'] ?? 0);
                $spent = (int) ($c['spent'] ?? 0);
                $totalBookings += $bCount;
                $totalSpent += $spent;

                $rows[] = [
                    $no++,
                    $c['name'] ?? 'Pelanggan',
                    $c['email'] ?? '-',
                    $c['phone'] ?? '-',
                    $bCount,
                    $spent,
                    $c['joined'] ?? '-',
                    ($c['status'] ?? 'active') === 'active' ? 'Aktif' : 'Nonaktif',
                ];
            }
        }

        $headers = [
            'No',
            'Nama Lengkap',
            'Alamat Email',
            'No. Telepon',
            'Total Reservasi',
            'Total Belanja (IDR)',
            'Tanggal Bergabung',
            'Status Akun',
        ];

        $columnWidths = [
            0 => 6,   // No
            1 => 26,  // Nama
            2 => 30,  // Email
            3 => 20,  // No. Telepon
            4 => 16,  // Total Reservasi
            5 => 22,  // Total Belanja
            6 => 18,  // Tanggal Bergabung
            7 => 14,  // Status
        ];

        $summary = ['TOTAL', '', '', '', $totalBookings, $totalSpent, '', ''];

        return SimpleXlsxExporter::download(
            filename: 'data-pelanggan-venyou-'.now()->format('Ymd-His').'.xlsx',
            sheetTitle: 'Data Pelanggan',
            headers: $headers,
            rows: $rows,
            columnWidths: $columnWidths,
            summary: $summary,
            title: 'VENYOU · DAFTAR PELANGGAN & AKTIVITAS RESERVASI',
            subtitle: 'Dicetak pada '.now()->translatedFormat('d F Y H:i').' WIB'
        );
    }
}
