<?php

namespace App\Policies;

use App\Models\SchemaEntry;
use App\Models\User;

class SchemaEntryPolicy
{
    public function viewAny(User $user): bool { return $user->can('schema.view'); }
    public function create(User $user): bool { return $user->can('schema.create'); }
    public function update(User $user, SchemaEntry $e): bool { return $user->can('schema.edit'); }
    public function delete(User $user, SchemaEntry $e): bool { return $user->can('schema.delete'); }
}
