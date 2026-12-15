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
 *   php artisan db:seed --class=GeoSeeder
 * Creates the geo.* permissions (Super Admin + Admin) and an "GEO Management" sidebar item after "AEO Management".
 */
class GeoSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['view', 'create', 'edit', 'delete'])
            ->map(fn ($a) => Permission::findOrCreate("geo.$a", 'web')->name)->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if (Menu::where('route_name', 'admin.geo.index')->exists()) {
            return;
        }

        $after = Menu::whereNull('parent_id')->where('route_name', 'admin.aeo.index')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.blogs.index')->value('sort_order');

        Menu::create([
            'parent_id' => null,
            'name' => 'GEO Management',
            'icon' => 'bi-stars',
            'route_name' => 'admin.geo.index',
            'permission' => 'geo.view',
            'target' => '_self',
            'sort_order' => $after !== null ? $after + 1 : (int) Menu::whereNull('parent_id')->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);

        Cache::forget(Menu::CACHE_KEY);
    }
}
