<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Safe to run on an existing site (never deletes anything):
 *   php artisan migrate
 *   php artisan db:seed --class=LlmoSeeder
 * Creates the llmo.* permissions (Super Admin + Admin) and an "LLMO Management" sidebar item after "AIO Management".
 */
class LlmoSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['view', 'edit'])
            ->map(fn ($a) => Permission::findOrCreate("llmo.$a", 'web')->name)->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if (Menu::where('route_name', 'admin.llmo.edit')->exists()) {
            return;
        }

        $after = Menu::whereNull('parent_id')->where('route_name', 'admin.aio.index')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.blogs.index')->value('sort_order');

        Menu::create([
            'parent_id' => null,
            'name' => 'LLMO Management',
            'icon' => 'bi-robot',
            'route_name' => 'admin.llmo.edit',
            'permission' => 'llmo.view',
            'target' => '_self',
            'sort_order' => $after !== null ? $after + 1 : (int) Menu::whereNull('parent_id')->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);

        Cache::forget(Menu::CACHE_KEY);
    }
}
