<?php

namespace App\Policies;

use App\Models\SxoPage;
use App\Models\User;

class SxoPagePolicy
{
    public function viewAny(User $user): bool { return $user->can('sxo.view'); }
    public function create(User $user): bool { return $user->can('sxo.create'); }
    public function update(User $user, SxoPage $page): bool { return $user->can('sxo.edit'); }
    public function delete(User $user, SxoPage $page): bool { return $user->can('sxo.delete'); }
}
