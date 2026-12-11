<?php

namespace App\Policies;

use App\Models\SeoPage;
use App\Models\User;

class SeoPagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('seo.view');
    }

    public function create(User $user): bool
    {
        return $user->can('seo.create');
    }

    public function update(User $user, SeoPage $page): bool
    {
        return $user->can('seo.edit');
    }

    /** The site-wide defaults row can be edited but never deleted. */
    public function delete(User $user, SeoPage $page): bool
    {
        return $user->can('seo.delete') && ! $page->isDefault();
    }
}
