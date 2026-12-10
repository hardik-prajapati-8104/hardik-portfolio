<?php

namespace App\Policies;

use App\Models\Configuration;
use App\Models\User;

class ConfigurationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('configurations.view');
    }

    public function create(User $user): bool
    {
        return $user->can('configurations.create');
    }

    public function update(User $user, Configuration $configuration): bool
    {
        return $user->can('configurations.edit');
    }

    public function delete(User $user, Configuration $configuration): bool
    {
        return $user->can('configurations.delete');
    }
}
