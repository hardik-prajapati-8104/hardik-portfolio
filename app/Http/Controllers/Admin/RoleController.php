<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:roles.view', only: ['index']),
            new Middleware('can:roles.create', only: ['create', 'store']),
            new Middleware('can:roles.edit', only: ['edit', 'update']),
            new Middleware('can:roles.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        $roles = Role::withCount(['permissions', 'users'])->orderBy('id')->get();

        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        return view('admin.roles.form', ['role' => new Role, 'groups' => $this->groups(), 'granted' => []]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $role = DB::transaction(function () use ($request) {
            $role = Role::create(['name' => $request->validated('name'), 'guard_name' => 'web']);
            $role->syncPermissions($request->validated('permissions') ?? []);

            return $role;
        });
        ActivityLog::record('created.role', "Created role \"{$role->name}\"", $role);

        return redirect()->route('admin.roles.index')->with('success', "Role \"{$role->name}\" created.");
    }

    public function edit(Role $role): View
    {
        Gate::authorize('update', $role);

        return view('admin.roles.form', [
            'role' => $role, 'groups' => $this->groups(), 'granted' => $role->permissions->pluck('name')->all(),
        ]);
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        Gate::authorize('update', $role);

        DB::transaction(function () use ($request, $role) {
            $role->update(['name' => $request->validated('name')]);
            $role->syncPermissions($request->validated('permissions') ?? []);
        });
        ActivityLog::record('updated.role', "Updated role \"{$role->name}\" and its permissions", $role);

        return redirect()->route('admin.roles.index')->with('success', "Role \"{$role->name}\" updated.");
    }

    public function destroy(Role $role): RedirectResponse
    {
        Gate::authorize('delete', $role);

        if ($role->users()->count() > 0) {
            return back()->with('error', "\"{$role->name}\" is still assigned to {$role->users()->count()} administrator(s). Reassign them first.");
        }

        $name = $role->name;
        $role->delete();
        ActivityLog::record('deleted.role', "Deleted role \"{$name}\"");

        return redirect()->route('admin.roles.index')->with('success', "Role \"{$name}\" deleted.");
    }

    /** Permissions grouped by module (the part before the first dot). */
    private function groups()
    {
        return Permission::where('guard_name', 'web')->orderBy('name')->get()
            ->groupBy(fn (Permission $p) => explode('.', $p->name)[0]);
    }
}
