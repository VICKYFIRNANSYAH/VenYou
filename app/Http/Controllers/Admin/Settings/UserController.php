<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Support\Demo\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $realUsers = User::query()
            ->with('roleModel')
            ->withCount('bookings')
            ->latest('id')
            ->get();

        $roles = Role::query()->orderBy('id')->get();

        if ($realUsers->isNotEmpty()) {
            $rows = $realUsers->map(function (User $u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'phone' => $u->phone ?? '-',
                    'avatar' => $u->avatar,
                    'role' => $u->roleModel?->name ?? ucfirst($u->role),
                    'raw_role' => $u->role,
                    'status' => $u->status ?? User::STATUS_ACTIVE,
                    'bookings_count' => (int) $u->bookings_count,
                    'joined' => Carbon::parse($u->created_at)->translatedFormat('d F Y H:i'),
                    'last' => $u->updated_at ? $u->updated_at->diffForHumans() : '-',
                ];
            })->all();
        } else {
            $rows = DemoData::preview(fn () => DemoData::adminUsers());
        }

        return view('admin.settings.users', [
            'rows' => $rows,
            'roles' => $roles,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6'],
            'status' => ['required', 'string', Rule::in([User::STATUS_ACTIVE, User::STATUS_INACTIVE])],
        ], [
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'status' => $validated['status'],
            'email_verified_at' => now(),
        ]);

        return back()->with('success', "Pengguna {$validated['name']} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $isSelf = $user->id === $request->user()->id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'string'],
            'status' => ['required', 'string', Rule::in([User::STATUS_ACTIVE, User::STATUS_INACTIVE])],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        // Proteksi self-lockout
        if ($isSelf) {
            $validated['role'] = User::ROLE_ADMIN;
            $validated['status'] = User::STATUS_ACTIVE;
        }

        $dataToUpdate = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        if (! empty($validated['password'])) {
            $dataToUpdate['password'] = Hash::make($validated['password']);
        }

        $user->update($dataToUpdate);

        return back()->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', 'string'],
        ]);

        $user->update([
            'role' => $validated['role'],
        ]);

        $roleLabel = ucfirst($validated['role']);

        return back()->with('success', "Peran pengguna {$user->name} berhasil diperbarui menjadi {$roleLabel}.");
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat mengubah status akun Anda sendiri.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in([User::STATUS_ACTIVE, User::STATUS_INACTIVE])],
        ]);

        $user->update([
            'status' => $validated['status'],
        ]);

        $statusLabel = $validated['status'] === User::STATUS_ACTIVE ? 'Aktif' : 'Nonaktif';

        return back()->with('success', "Status akun {$user->name} berhasil diubah menjadi {$statusLabel}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Pengguna {$name} berhasil dihapus dari sistem.");
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
            'action' => ['required', 'string', 'in:activate,deactivate,delete'],
        ]);

        $currentUserId = $request->user()->id;
        $filteredIds = array_diff($validated['ids'], [$currentUserId]);
        $users = User::whereIn('id', $filteredIds)->get();
        $count = $users->count();

        if ($count === 0) {
            return back()->with('error', 'Tidak ada pengguna valid yang dapat diubah.');
        }

        switch ($validated['action']) {
            case 'activate':
                User::whereIn('id', $filteredIds)->update(['status' => User::STATUS_ACTIVE]);

                return back()->with('success', "{$count} pengguna berhasil diaktifkan.");

            case 'deactivate':
                User::whereIn('id', $filteredIds)->update(['status' => User::STATUS_INACTIVE]);

                return back()->with('success', "{$count} pengguna berhasil dinonaktifkan.");

            case 'delete':
                User::whereIn('id', $filteredIds)->delete();

                return back()->with('success', "{$count} pengguna berhasil dihapus.");
        }

        return back();
    }
}
