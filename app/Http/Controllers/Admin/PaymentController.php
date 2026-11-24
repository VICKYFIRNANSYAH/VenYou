<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\Demo\DemoData;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $paginator = null;
        $confirmedQuery = Booking::with('court.venue')
            ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED])
            ->latest('id');

        $rows = [];
        $isDemo = false;

        if (Booking::whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED])->exists()) {
            $paginator = $confirmedQuery->paginate(15)->withQueryString();
            $rows = collect($paginator->items())->map(function (Booking $b) {
                // Simulasi saluran payment gateway
                $channels = ['Virtual Account BCA', 'Virtual Account Mandiri', 'Virtual Account BRI', 'E-Wallet Transfer'];
                $channel = $channels[$b->id % count($channels)];

                return [
                    'id' => $b->id,
                    'ref' => 'PAY-'.$b->code,
                    'booking_code' => $b->code,
                    'customer' => $b->customer_name,
                    'method' => $channel,
                    'gateway' => 'Payment Gateway Otomatis',
                    'date' => Carbon::parse($b->created_at)->translatedFormat('d M Y, H:i').' WIB',
                    'amount' => $b->total_amount,
                    'status' => 'verified',
                    'venue' => $b->court?->venue?->name ?? 'Venue',
                ];
            })->all();
        } else {
            $demo = DemoData::preview(fn () => DemoData::transactions());
            $rows = collect($demo)->where('type', 'in')->map(function ($p) {
                $p['gateway'] = 'Payment Gateway Otomatis';
                $p['booking_code'] = $p['ref'];
                $p['customer'] = 'Customer VenYou';

                return $p;
            })->values()->all();
            $isDemo = true;
        }

        return view('admin.payments.index', [
            'rows' => $rows,
            'paginator' => $paginator,
            'isDemo' => $isDemo,
        ]);
    }
}
