<?php

namespace App\Http\Controllers;

use App\Services\UserDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function __construct(private readonly UserDashboardService $dashboardService) {}

    /**
     * Tampilkan halaman dashboard customer.
     */
    public function index(Request $request): View
    {
        $summary = $this->dashboardService->getSummary($request->user());

        return view('dashboard.index', [
            'user' => $request->user(),
            'stats' => $summary['stats'],
            'upcomingSchedules' => $summary['upcomingSchedules'],
            'recentBookings' => $summary['recentBookings'],
        ]);
    }
}
