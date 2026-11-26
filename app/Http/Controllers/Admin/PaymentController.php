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
        $rows = [];
        $isDemo = false;

        if (Booking::exists()) {
            $query = Booking::with(['court.venue', 'latestPayment'])->latest('id');

            if ($status = $request->query('status')) {
                if ($status === 'verified') {
                    $query->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED]);
                } elseif ($status === 'pending') {
                    $query->where('status', Booking::STATUS_PENDING);
                } elseif ($status === 'cancelled') {
                    $query->where('status', Booking::STATUS_CANCELLED);
                }
            }

            if ($search = trim((string) $request->query('search', ''))) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhereHas('court.venue', fn ($vq) => $vq->where('name', 'like', "%{$search}%"));
                });
            }

            $paginator = $query->paginate(15)->withQueryString();
            $rows = collect($paginator->items())->map(function (Booking $b) {
                $payment = $b->latestPayment;
                $channel = $b->paymentMethodLabel();
                $ref = $payment?->transaction_id ?? $payment?->order_id ?? ('PAY-'.$b->code);

                $status = match ($b->status) {
                    Booking::STATUS_CONFIRMED, Booking::STATUS_CHECKED, Booking::STATUS_COMPLETED => 'verified',
                    Booking::STATUS_PENDING => 'pending',
                    default => 'cancelled',
                };

                return [
                    'id' => $b->id,
                    'ref' => $ref,
                    'booking_code' => $b->code,
                    'customer' => $b->customer_name ?: ($b->user?->name ?? 'Pelanggan'),
                    'method' => $channel,
                    'gateway' => 'Payment Gateway Otomatis',
                    'date' => Carbon::parse($b->created_at)->translatedFormat('d M Y, H:i').' WIB',
                    'amount' => $b->total_amount,
                    'status' => $status,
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
