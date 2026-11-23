<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Demo\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $realUsers = User::query()->latest('id')->get();

        if ($realUsers->isNotEmpty()) {
            $rows = $realUsers->map(function (User $u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'phone' => $u->phone ?? '-',
                    'role' => $u->role === User::ROLE_ADMIN ? 'Admin' : 'Customer',
                    'raw_role' => $u->role,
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

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', 'string', 'in:'.User::ROLE_ADMIN.','.User::ROLE_CUSTOMER],
        ]);

        $user->update([
            'role' => $validated['role'],
        ]);

        $roleLabel = $validated['role'] === User::ROLE_ADMIN ? 'Admin' : 'Customer';

        return back()->with('success', "Peran pengguna {$user->name} berhasil diperbarui menjadi {$roleLabel}.");
    }
}
