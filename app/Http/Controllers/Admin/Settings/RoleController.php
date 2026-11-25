<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * Cegah eskalasi hak akses: staf non-admin hanya boleh memberi izin yang ia miliki sendiri,
     * dan tidak boleh mengubah peran bawaan sistem atau perannya sendiri.
     *
     * @param  list<string>  $permissions
     */
    private function guardEscalation(Request $request, array $permissions, ?Role $target = null): void
    {
        $actor = $request->user();

        if ($actor->role === User::ROLE_ADMIN) {
            return;
        }

        if ($target) {
            abort_if($target->is_system, 403, 'Peran bawaan sistem hanya dapat diubah oleh Administrator.');
            abort_if($target->slug === $actor->role, 403, 'Anda tidak dapat mengubah peran milik Anda sendiri.');
        }

        $own = $actor->roleModel?->permissions ?? [];
        abort_if(array_diff($permissions, $own) !== [], 403, 'Anda tidak dapat memberikan izin yang tidak Anda miliki.');
    }

    public function index(): View
    {
        $roles = Role::query()->withCount('users')->orderBy('id')->get();
        $permissionGroups = Role::availablePermissionGroups();

        return view('admin.settings.roles', [
            'roles' => $roles,
            'permissionGroups' => $permissionGroups,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(Role::allPermissionKeys())],
        ], [
            'name.unique' => 'Nama peran ini sudah digunakan.',
        ]);

        $this->guardEscalation($request, $validated['permissions'] ?? []);

        $slug = Str::slug($validated['name']);
        if (Role::where('slug', $slug)->exists()) {
            $slug .= '-'.uniqid();
        }

        $role = Role::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'permissions' => $validated['permissions'] ?? [],
            'is_system' => false,
        ]);

        return back()->with('success', "Peran {$role->name} berhasil dibuat.");
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(Role::allPermissionKeys())],
        ], [
            'name.unique' => 'Nama peran ini sudah digunakan.',
        ]);

        $this->guardEscalation($request, $validated['permissions'] ?? [], $role);

        $dataToUpdate = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'permissions' => $validated['permissions'] ?? [],
        ];

        if (! $role->is_system) {
            $dataToUpdate['slug'] = Str::slug($validated['name']);
        }

        $role->update($dataToUpdate);

        return back()->with('success', "Peran {$role->name} berhasil diperbarui.");
    }

    public function duplicate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'source_role_id' => ['required', 'exists:roles,id'],
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.unique' => 'Nama peran ini sudah digunakan.',
        ]);

        $sourceRole = Role::findOrFail($validated['source_role_id']);
        $this->guardEscalation($request, $sourceRole->slug === 'admin' ? Role::allPermissionKeys() : ($sourceRole->permissions ?? []));
        $slug = Str::slug($validated['name']);
        if (Role::where('slug', $slug)->exists()) {
            $slug .= '-'.uniqid();
        }

        $newRole = Role::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? "Duplikasi dari {$sourceRole->name}",
            'permissions' => $sourceRole->permissions ?? [],
            'is_system' => false,
        ]);

        return back()->with('success', "Peran {$newRole->name} berhasil diduplikasi dari {$sourceRole->name}.");
    }

    public function destroy(Request $request, Role $role): RedirectResponse
    {
        abort_if($request->user()->role !== User::ROLE_ADMIN && $role->slug === $request->user()->role, 403, 'Anda tidak dapat menghapus peran milik Anda sendiri.');

        if ($role->is_system || in_array($role->slug, ['admin', 'customer'], true)) {
            return back()->with('error', 'Peran bawaan sistem tidak dapat dihapus.');
        }

        if (User::where('role', $role->slug)->exists()) {
            return back()->with('error', "Peran {$role->name} masih digunakan oleh pengguna. Ubah peran pengguna terlebih dahulu.");
        }

        $name = $role->name;
        $role->delete();

        return back()->with('success', "Peran {$name} berhasil dihapus.");
    }
}
