<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboardService) {}

    /**
     * Tampilkan halaman Overview admin.
     */
    public function index(Request $request): View
    {
        $overview = $this->dashboardService->getOverview((int) $request->query('range', 30));

        return view('admin.dashboard.index', $overview);
    }
}
