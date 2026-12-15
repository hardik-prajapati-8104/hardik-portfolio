<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\SxoPage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Safe to run on an existing site (never deletes or overwrites anything):
 *   php artisan migrate
 *   php artisan db:seed --class=SxoSeeder
 * Creates the sxo.* permissions (Super Admin + Admin), an "SXO Management" sidebar item after "LLMO Management" and one
 * row per public page so real-user Core Web Vitals collection starts straight away.
 */
class SxoSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['view', 'create', 'edit', 'delete'])
            ->map(fn ($a) => Permission::findOrCreate("sxo.$a", 'web')->name)->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->addMenuItem();

        foreach (['/' => 'Home', '/about' => 'About', '/services' => 'Services', '/work' => 'Work', '/process' => 'Process', '/resume' => 'Resume', '/blog' => 'Blog', '/faq' => 'FAQ', '/contact' => 'Contact'] as $path => $name) {
            SxoPage::firstOrCreate(['page_path' => $path], [
                'page_name' => $name, 'cwv_target' => 'good', 'heading_structure' => 'unaudited',
                'mobile_status' => 'not_started', 'desktop_status' => 'not_started', 'monitor_vitals' => true, 'is_active' => true,
            ]);
        }
        Cache::forget(SxoPage::CACHE_KEY);
    }

    private function addMenuItem(): void
    {
        if (Menu::where('route_name', 'admin.sxo.index')->exists()) {
            return;
        }

        $after = Menu::whereNull('parent_id')->where('route_name', 'admin.llmo.edit')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.aio.index')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.blogs.index')->value('sort_order');

        Menu::create([
            'parent_id' => null,
            'name' => 'SXO Management',
            'icon' => 'bi-speedometer2',
            'route_name' => 'admin.sxo.index',
            'permission' => 'sxo.view',
            'target' => '_self',
            'sort_order' => $after !== null ? $after + 1 : (int) Menu::whereNull('parent_id')->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);

        Cache::forget(Menu::CACHE_KEY);
    }
}
