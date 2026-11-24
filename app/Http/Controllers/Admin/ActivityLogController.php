<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Support\Demo\DemoData;
use Carbon\Carbon;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(): View
    {
        $paginator = null;
        $rows = [];

        if (ActivityLog::exists()) {
            $paginator = ActivityLog::latest()->paginate(20)->withQueryString();
            $rows = collect($paginator->items())->map(fn (ActivityLog $a) => [
                'time' => Carbon::parse($a->created_at)->diffForHumans(),
                'actor' => $a->actor_name,
                'action' => $a->action,
                'target' => $a->target,
                'tone' => $a->tone,
                'icon' => $a->icon,
            ])->all();
        } else {
            $rows = DemoData::preview(fn () => DemoData::activities(12));
        }

        return view('admin.activity-logs.index', [
            'rows' => $rows,
            'paginator' => $paginator,
        ]);
    }
}
