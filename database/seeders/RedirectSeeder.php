<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\SeoRedirect;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Safe to run on an existing site (never deletes or overwrites anything; creates no redirects):
 *   php artisan migrate
 *   php artisan db:seed --class=RedirectSeeder
 * Creates the redirects.* permissions (Super Admin + Admin) and a "Redirect Management" sidebar item after "Schema Markup".
 */
class RedirectSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['view', 'create', 'edit', 'delete'])
            ->map(fn ($a) => Permission::findOrCreate("redirects.$a", 'web')->name)->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->addMenuItem();
        Cache::forget(SeoRedirect::CACHE_KEY);
    }

    private function addMenuItem(): void
    {
        if (Menu::where('route_name', 'admin.redirects.index')->exists()) {
            return;
        }

        $after = Menu::whereNull('parent_id')->where('route_name', 'admin.schema.index')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.sxo.index')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.blogs.index')->value('sort_order');

        Menu::create([
            'parent_id' => null,
            'name' => 'Redirect Management',
            'icon' => 'bi-signpost-split',
            'route_name' => 'admin.redirects.index',
            'permission' => 'redirects.view',
            'target' => '_self',
            'sort_order' => $after !== null ? $after + 1 : (int) Menu::whereNull('parent_id')->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);

        Cache::forget(Menu::CACHE_KEY);
    }
}
