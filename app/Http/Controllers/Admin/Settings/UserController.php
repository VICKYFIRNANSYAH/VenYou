<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Demo\DemoData;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $realUsers = User::query()->latest()->get();

        if ($realUsers->isNotEmpty()) {
            $rows = $realUsers->map(function (User $u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'phone' => $u->phone ?? '-',
                    'role' => $u->role === User::ROLE_ADMIN ? 'Admin' : 'Customer',
                    'last' => $u->updated_at ? $u->updated_at->diffForHumans() : '-',
                    'status' => 'active',
                ];
            })->all();
        } else {
            $rows = DemoData::preview(fn () => DemoData::adminUsers());
        }

        return view('admin.settings.users', [
            'rows' => $rows,
        ]);
    }
}
