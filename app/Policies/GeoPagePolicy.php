<?php

namespace App\Policies;

use App\Models\GeoPage;
use App\Models\User;

class GeoPagePolicy
{
    public function viewAny(User $user): bool { return $user->can('geo.view'); }
    public function create(User $user): bool { return $user->can('geo.create'); }
    public function update(User $user, GeoPage $page): bool { return $user->can('geo.edit'); }
    public function delete(User $user, GeoPage $page): bool { return $user->can('geo.delete'); }
}
