<?php

namespace Database\Seeders;

use App\Models\Configuration;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Safe to run on an existing site (it never deletes anything):
 *   php artisan migrate
 *   php artisan db:seed --class=ConfigurationSeeder
 *
 * 1. creates the configurations.* permissions and gives them to Super Admin + Admin
 * 2. adds a "Configuration" item to the sidebar (under "Setting" / "System" when found)
 * 3. adds a few starter rows (only if the key does not exist yet)
 */
class ConfigurationSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['view', 'create', 'edit', 'delete'])
            ->map(fn ($a) => Permission::findOrCreate("configurations.$a", 'web')->name)
            ->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->addMenuItem();

        foreach ([
            ['Contact email', 'CONTACT_EMAIL', 'admin@example.com'],
            ['Contact phone', 'CONTACT_PHONE', '+91 00000 00000'],
            ['Office address', 'OFFICE_ADDRESS', null],
            ['Footer copyright', 'FOOTER_COPYRIGHT', 'All rights reserved.'],
        ] as [$name, $key, $value]) {
            Configuration::firstOrCreate(['key' => $key], ['name' => $name, 'value' => $value]);
        }
    }

    private function addMenuItem(): void
    {
        if (Menu::where('route_name', 'admin.configurations.index')->exists()) {
            return;
        }

        // put it under the "Setting" group if the site has one, otherwise under the "System" heading
        $parent = Menu::whereNull('parent_id')->where('is_heading', false)
            ->whereIn('name', ['Setting', 'Settings'])->first();

        $siblings = Menu::where('parent_id', $parent?->id);
        Menu::create([
            'parent_id' => $parent?->id,
            'name' => 'Configuration',
            'icon' => 'bi-sliders',
            'route_name' => 'admin.configurations.index',
            'permission' => 'configurations.view',
            'target' => '_self',
            'sort_order' => (int) $siblings->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);

        Cache::forget(Menu::CACHE_KEY);
    }
}
