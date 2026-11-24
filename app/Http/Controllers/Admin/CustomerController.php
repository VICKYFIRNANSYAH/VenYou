<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Support\Demo\DemoData;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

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
}
