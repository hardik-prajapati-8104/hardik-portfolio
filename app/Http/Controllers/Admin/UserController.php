<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

/** Administrator accounts + role assignment. */
class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:users.view', only: ['index']),
            new Middleware('can:users.create', only: ['create', 'store']),
            new Middleware('can:users.edit', only: ['edit', 'update', 'toggle']),
            new Middleware('can:users.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.users.index', ['users' => User::with('roles:id,name')->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['is_active' => true]), 'roles' => $this->assignableRoles(), 'assigned' => []]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->guardRoles($request->validated('roles'));

        $user = DB::transaction(function () use ($request) {
            $user = User::create($request->safe()->except(['roles']) + ['email_verified_at' => now()]);
            $user->syncRoles($request->validated('roles'));

            return $user;
        });
        ActivityLog::record('created.user', "Created administrator {$user->name} ({$user->email})", $user);

        return redirect()->route('admin.users.index')->with('success', "Administrator \"{$user->name}\" created.");
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('admin.users.form', ['user' => $user, 'roles' => $this->assignableRoles(), 'assigned' => $user->roles->pluck('name')->all()]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);
        $this->guardRoles($request->validated('roles'));

        $data = $request->safe()->except(['roles', 'password']);
        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        // Safety rails: never lock the system out.
        if ($user->id === $request->user()->id && ! $data['is_active']) {
            return back()->withInput()->with('error', 'You cannot deactivate your own account.');
        }
        if ($user->isSuperAdmin() && ! in_array(User::SUPER_ADMIN_ROLE, $request->validated('roles'), true) && $this->isLastSuperAdmin($user)) {
            return back()->withInput()->with('error', 'You cannot remove the Super Admin role from the last Super Admin.');
        }
        if ($user->isSuperAdmin() && ! $data['is_active'] && $this->isLastSuperAdmin($user)) {
            return back()->withInput()->with('error', 'You cannot deactivate the last Super Admin.');
        }

        DB::transaction(function () use ($user, $data, $request) {
            $user->update($data);
            $user->syncRoles($request->validated('roles'));
        });
        ActivityLog::record('updated.user', "Updated administrator {$user->name}", $user);

        return redirect()->route('admin.users.index')->with('success', "Administrator \"{$user->name}\" updated.");
    }

    public function toggle(User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }
        if ($user->is_active && $user->isSuperAdmin() && $this->isLastSuperAdmin($user)) {
            return back()->with('error', 'You cannot deactivate the last Super Admin.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        ActivityLog::record('updated.user', "{$user->name} ".($user->is_active ? 'activated' : 'deactivated'), $user);

        return back()->with('success', "{$user->name} ".($user->is_active ? 'activated.' : 'deactivated.'));
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        if ($user->isSuperAdmin() && $this->isLastSuperAdmin($user)) {
            return back()->with('error', 'You cannot delete the last Super Admin.');
        }

        $name = $user->name;
        $user->delete();
        ActivityLog::record('deleted.user', "Deleted administrator {$name}");

        return redirect()->route('admin.users.index')->with('success', "Administrator \"{$name}\" deleted.");
    }

    // ------------------------------------------------------------------

    /** Only a Super Admin may hand out the Super Admin role. */
    private function assignableRoles()
    {
        return Role::where('guard_name', 'web')
            ->when(! auth()->user()->isSuperAdmin(), fn ($q) => $q->where('name', '!=', User::SUPER_ADMIN_ROLE))
            ->orderBy('id')->get();
    }

    private function guardRoles(array $roles): void
    {
        abort_if(in_array(User::SUPER_ADMIN_ROLE, $roles, true) && ! auth()->user()->isSuperAdmin(), 403, 'Only a Super Admin can assign the Super Admin role.');
    }

    private function isLastSuperAdmin(User $user): bool
    {
        return User::role(User::SUPER_ADMIN_ROLE)->where('is_active', true)->where('id', '!=', $user->id)->doesntExist();
    }
}
