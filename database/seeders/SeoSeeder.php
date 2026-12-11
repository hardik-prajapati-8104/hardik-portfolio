<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\SeoPage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Safe to run on an existing site (never deletes or overwrites anything):
 *   php artisan migrate
 *   php artisan db:seed --class=SeoSeeder
 *
 * 1. creates the seo.* permissions (view/create/edit/delete/scripts) for Super Admin + Admin
 * 2. adds an "SEO Management" item to the sidebar (after "Blogs")
 * 3. creates the site-wide defaults row ("*") and one row per public page
 */
class SeoSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['view', 'create', 'edit', 'delete', 'scripts'])
            ->map(fn ($a) => Permission::findOrCreate("seo.$a", 'web')->name)
            ->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->addMenuItem();
        $this->addPages();
    }

    private function addMenuItem(): void
    {
        if (Menu::where('route_name', 'admin.seo.index')->exists()) {
            return;
        }

        $after = Menu::whereNull('parent_id')->where('route_name', 'admin.blogs.index')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.contact-details.edit')->value('sort_order');

        Menu::create([
            'parent_id' => null,
            'name' => 'SEO Management',
            'icon' => 'bi-graph-up-arrow',
            'route_name' => 'admin.seo.index',
            'permission' => 'seo.view',
            'target' => '_self',
            'sort_order' => $after !== null ? $after + 1 : (int) Menu::whereNull('parent_id')->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);

        Cache::forget(Menu::CACHE_KEY);
    }

    private function addPages(): void
    {
        SeoPage::firstOrCreate(['page_path' => SeoPage::DEFAULT_PATH], [
            'page_name' => 'Site-wide defaults',
            'meta_robots' => ['index', 'follow'],
            'meta_language' => 'en',
            'max_snippet' => -1,
            'max_image_preview' => 'large',
            'max_video_preview' => -1,
            'pagination_canonical' => 'self',
            'sitemap_include' => false,
            'sitemap_priority' => 0.5,
            'sitemap_changefreq' => 'monthly',
            'is_active' => true,
        ]);

        // path => [name, priority, changefreq, breadcrumb]
        $pages = [
            '/' => ['Home', 1.0, 'weekly', 'Home'],
            '/about' => ['About', 0.8, 'monthly', 'About'],
            '/services' => ['Services', 0.9, 'monthly', 'Services'],
            '/work' => ['Work', 0.9, 'weekly', 'Work'],
            '/process' => ['Process', 0.6, 'yearly', 'Process'],
            '/resume' => ['Resume', 0.6, 'monthly', 'Resume'],
            '/blog' => ['Blog', 0.8, 'daily', 'Blog'],
            '/faq' => ['FAQ', 0.5, 'yearly', 'FAQ'],
            '/contact' => ['Contact', 0.7, 'yearly', 'Contact'],
        ];

        foreach ($pages as $path => [$name, $priority, $freq, $crumb]) {
            SeoPage::firstOrCreate(['page_path' => $path], [
                'page_name' => $name,
                'breadcrumb_title' => $crumb,
                'sitemap_priority' => $priority,
                'sitemap_changefreq' => $freq,
                'sitemap_include' => true,
                'pagination_canonical' => 'self',
                'is_active' => true,
            ]);
        }

        Cache::forget(SeoPage::CACHE_KEY);
    }
}
