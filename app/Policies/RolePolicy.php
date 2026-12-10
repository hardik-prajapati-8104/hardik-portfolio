<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Permission\Models\Role;

/** The Super Admin role is immutable: it can be neither edited nor deleted by anyone. */
class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('roles.view');
    }

    public function create(User $user): bool
    {
        return $user->can('roles.create');
    }

    public function update(User $user, Role $role): bool
    {
        return $user->can('roles.edit') && $role->name !== User::SUPER_ADMIN_ROLE;
    }

    public function delete(User $user, Role $role): bool
    {
        return $user->can('roles.delete') && $role->name !== User::SUPER_ADMIN_ROLE;
    }
}
