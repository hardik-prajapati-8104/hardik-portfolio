<?php

namespace App\Policies;

use App\Models\SeoRedirect;
use App\Models\User;

class SeoRedirectPolicy
{
    public function viewAny(User $user): bool { return $user->can('redirects.view'); }
    public function create(User $user): bool { return $user->can('redirects.create'); }
    public function update(User $user, SeoRedirect $r): bool { return $user->can('redirects.edit'); }
    public function delete(User $user, SeoRedirect $r): bool { return $user->can('redirects.delete'); }
}
