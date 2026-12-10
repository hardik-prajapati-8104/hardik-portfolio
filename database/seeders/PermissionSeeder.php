<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /** module => actions */
    public const MODULES = [
        'dashboard' => ['view'],
        'contacts' => ['view', 'create', 'edit', 'delete', 'export'],
        'contact-details' => ['view', 'edit'],
        'profile' => ['view', 'edit'],
        'menus' => ['view', 'create', 'edit', 'delete'],
        'roles' => ['view', 'create', 'edit', 'delete'],
        'permissions' => ['view', 'create', 'edit', 'delete'],
        'users' => ['view', 'create', 'edit', 'delete'],
        'notifications' => ['view'],
        'activity-logs' => ['view', 'delete'],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $all = [];
        foreach (self::MODULES as $module => $actions) {
            foreach ($actions as $action) {
                $all[] = Permission::findOrCreate("$module.$action", 'web')->name;
            }
        }

        // Super Admin also gets every permission row (so the matrix looks complete);
        // the Gate::before hook guarantees access to permissions created later too.
        Role::findOrCreate(User::SUPER_ADMIN_ROLE, 'web')->syncPermissions($all);

        Role::findOrCreate('Admin', 'web')->syncPermissions(array_values(array_filter(
            $all,
            fn ($p) => ! in_array($p, ['permissions.create', 'permissions.edit', 'permissions.delete', 'roles.delete', 'users.delete'], true)
        )));

        Role::findOrCreate('Manager', 'web')->syncPermissions([
            'dashboard.view', 'contacts.view', 'contacts.create', 'contacts.edit', 'contacts.export',
            'contact-details.view', 'profile.view', 'profile.edit', 'notifications.view', 'activity-logs.view',
        ]);

        Role::findOrCreate('Staff', 'web')->syncPermissions([
            'dashboard.view', 'contacts.view', 'contacts.edit', 'profile.view', 'profile.edit', 'notifications.view',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
