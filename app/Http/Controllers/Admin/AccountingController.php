<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\Demo\DemoData;
use Carbon\Carbon;
use Illuminate\View\View;

class AccountingController extends Controller
{
    public function index(): View
    {
        $confirmedQuery = Booking::whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED]);
        $pendingQuery = Booking::where('status', Booking::STATUS_PENDING);

        if (Booking::exists()) {
            $in = (int) $confirmedQuery->sum('total_amount');
            $out = 0;
            $pending = (int) $pendingQuery->sum('total_amount');

            $recent = Booking::with(['court.venue', 'latestPayment'])
                ->latest('id')
                ->limit(15)
                ->get();

            $rows = $recent->map(function (Booking $b) {
                $isPaid = in_array($b->status, [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED], true);

                return [
                    'title' => 'Pembayaran reservasi '.($b->court?->venue?->name ?? 'Venue'),
                    'label' => 'Pembayaran reservasi '.($b->court?->venue?->name ?? 'Venue'),
                    'ref' => $b->code,
                    'method' => $b->paymentMethodLabel(),
                    'type' => 'in',
                    'amount' => $b->total_amount,
                    'status' => $isPaid ? 'verified' : ($b->status === Booking::STATUS_PENDING ? 'pending' : 'cancelled'),
                    'date' => Carbon::parse($b->created_at)->translatedFormat('d M Y, H:i'),
                ];
            })->all();
        } else {
            $demoRows = DemoData::preview(fn () => DemoData::transactions());
            $rows = $demoRows;
            $in = collect($demoRows)->where('type', 'in')->where('status', 'verified')->sum('amount');
            $out = collect($demoRows)->where('type', 'out')->sum('amount');
            $pending = collect($demoRows)->where('status', 'pending')->sum('amount');
        }

        return view('admin.accounting.index', [
            'rows' => $rows,
            'in' => $in,
            'out' => $out,
            'pending' => $pending,
        ]);
    }
}
