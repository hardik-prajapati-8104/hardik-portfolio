<?php

namespace App\Policies;

use App\Models\AeoPage;
use App\Models\User;

class AeoPagePolicy
{
    public function viewAny(User $user): bool { return $user->can('aeo.view'); }
    public function create(User $user): bool { return $user->can('aeo.create'); }
    public function update(User $user, AeoPage $page): bool { return $user->can('aeo.edit'); }
    public function delete(User $user, AeoPage $page): bool { return $user->can('aeo.delete'); }
}
