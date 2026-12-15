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
 *   php artisan db:seed --class=AioSeeder
 * Creates the aio.* permissions (Super Admin + Admin) and an "AIO Management" sidebar item after "GEO Management".
 */
class AioSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['view', 'create', 'edit', 'delete'])
            ->map(fn ($a) => Permission::findOrCreate("aio.$a", 'web')->name)->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if (Menu::where('route_name', 'admin.aio.index')->exists()) {
            return;
        }

        $after = Menu::whereNull('parent_id')->where('route_name', 'admin.geo.index')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.blogs.index')->value('sort_order');

        Menu::create([
            'parent_id' => null,
            'name' => 'AIO Management',
            'icon' => 'bi-cpu',
            'route_name' => 'admin.aio.index',
            'permission' => 'aio.view',
            'target' => '_self',
            'sort_order' => $after !== null ? $after + 1 : (int) Menu::whereNull('parent_id')->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);

        Cache::forget(Menu::CACHE_KEY);
    }
}
