<?php

namespace App\Policies;

use App\Models\AioPage;
use App\Models\User;

class AioPagePolicy
{
    public function viewAny(User $user): bool { return $user->can('aio.view'); }
    public function create(User $user): bool { return $user->can('aio.create'); }
    public function update(User $user, AioPage $page): bool { return $user->can('aio.edit'); }
    public function delete(User $user, AioPage $page): bool { return $user->can('aio.delete'); }
}
