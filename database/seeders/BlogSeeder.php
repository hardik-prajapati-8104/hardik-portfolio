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
 * Safe to run on an existing site (it never deletes anything):
 *   php artisan migrate
 *   php artisan db:seed --class=BlogSeeder
 *
 * 1. creates the blogs.* permissions and gives them to Super Admin + Admin
 * 2. adds a "Blogs" item to the sidebar (right after "Contact Details")
 */
class BlogSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['view', 'create', 'edit', 'delete'])
            ->map(fn ($a) => Permission::findOrCreate("blogs.$a", 'web')->name)
            ->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->addMenuItem();
    }

    private function addMenuItem(): void
    {
        if (Menu::where('route_name', 'admin.blogs.index')->exists()) {
            return;
        }

        $after = Menu::whereNull('parent_id')->where('route_name', 'admin.contact-details.edit')->value('sort_order');

        Menu::create([
            'parent_id' => null,
            'name' => 'Blogs',
            'icon' => 'bi-journal-richtext',
            'route_name' => 'admin.blogs.index',
            'permission' => 'blogs.view',
            'target' => '_self',
            'sort_order' => $after !== null ? $after + 1 : (int) Menu::whereNull('parent_id')->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);

        Cache::forget(Menu::CACHE_KEY);
    }
}
