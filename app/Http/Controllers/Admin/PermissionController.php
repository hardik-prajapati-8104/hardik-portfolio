<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PermissionRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:permissions.view', only: ['index']),
            new Middleware('can:permissions.create', only: ['create', 'store']),
            new Middleware('can:permissions.edit', only: ['edit', 'update']),
            new Middleware('can:permissions.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        $permissions = Permission::withCount('roles')->orderBy('name')->get()
            ->groupBy(fn (Permission $p) => explode('.', $p->name)[0]);

        return view('admin.permissions.index', compact('permissions'));
    }

    public function create(): View
    {
        return view('admin.permissions.form', ['permission' => new Permission]);
    }

    public function store(PermissionRequest $request): RedirectResponse
    {
        $names = $request->filled('module')
            ? collect($request->validated('actions'))->map(fn ($a) => $request->validated('module').'.'.$a)
            : collect([$request->validated('name')]);

        $created = [];
        foreach ($names as $name) {
            $permission = Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            if ($permission->wasRecentlyCreated) {
                $created[] = $name;
            }
        }

        if (! $created) {
            return back()->withInput()->with('error', 'Those permissions already exist.');
        }

        ActivityLog::record('created.permission', 'Created permission(s): '.implode(', ', $created), null, ['permissions' => $created]);

        return redirect()->route('admin.permissions.index')->with('success', count($created).' permission(s) created. Assign them to roles under Roles.');
    }

    public function edit(Permission $permission): View
    {
        Gate::authorize('update', $permission);

        return view('admin.permissions.form', compact('permission'));
    }

    public function update(PermissionRequest $request, Permission $permission): RedirectResponse
    {
        Gate::authorize('update', $permission);

        $old = $permission->name;
        $permission->update(['name' => $request->validated('name')]);
        ActivityLog::record('updated.permission', "Renamed permission {$old} → {$permission->name}", $permission);

        return redirect()->route('admin.permissions.index')->with('success', 'Permission updated.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        Gate::authorize('delete', $permission);

        $name = $permission->name;
        $permission->delete();
        ActivityLog::record('deleted.permission', "Deleted permission {$name}");

        return redirect()->route('admin.permissions.index')->with('success', "Permission \"{$name}\" deleted.");
    }
}
