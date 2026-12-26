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
 * Safe to run on an existing site (it never deletes anything and creates no banners or news):
 *   php artisan migrate
 *   php artisan db:seed --class=BannerNewsSeeder
 *
 * 1. creates the banners.* and news.* permissions and gives them to Super Admin + Admin
 * 2. adds "Banners" and "News" items to the sidebar (after "Blogs")
 */
class BannerNewsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['banners', 'news'])->flatMap(
            fn ($group) => collect(['view', 'create', 'edit', 'delete'])->map(fn ($a) => Permission::findOrCreate("$group.$a", 'web')->name)
        )->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $after = Menu::whereNull('parent_id')->where('route_name', 'admin.blogs.index')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.contact-details.edit')->value('sort_order');

        $this->addMenuItem('Banners', 'bi-images', 'admin.banners.index', 'banners.view', $after);
        $this->addMenuItem('News', 'bi-newspaper', 'admin.news.index', 'news.view', $after !== null ? $after + 1 : null);

        Cache::forget(Menu::CACHE_KEY);
    }

    private function addMenuItem(string $name, string $icon, string $route, string $permission, ?int $after): void
    {
        if (Menu::where('route_name', $route)->exists()) {
            return;
        }

        Menu::create([
            'parent_id' => null,
            'name' => $name,
            'icon' => $icon,
            'route_name' => $route,
            'permission' => $permission,
            'target' => '_self',
            'sort_order' => $after !== null ? $after + 1 : (int) Menu::whereNull('parent_id')->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);
    }
}
