<?php

namespace App\Policies;

use App\Models\User;

/** Administrator accounts. Only a Super Admin may touch another Super Admin. */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('users.view');
    }

    public function create(User $user): bool
    {
        return $user->can('users.create');
    }

    public function update(User $user, User $target): bool
    {
        return $user->can('users.edit') && (! $target->isSuperAdmin() || $user->isSuperAdmin());
    }

    public function delete(User $user, User $target): bool
    {
        return $user->can('users.delete')
            && $user->id !== $target->id
            && (! $target->isSuperAdmin() || $user->isSuperAdmin());
    }
}
