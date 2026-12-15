<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\SchemaEntry;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Safe to run on an existing site (never deletes or overwrites anything):
 *   php artisan migrate
 *   php artisan db:seed --class=SchemaSeeder
 * Creates the schema.* permissions (Super Admin + Admin), a "Schema Markup" sidebar item after "SXO Management" and three
 * starter entries (WebSite site-wide, Person site-wide, ProfilePage on /about) that you should edit to your real details.
 */
class SchemaSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['view', 'create', 'edit', 'delete'])
            ->map(fn ($a) => Permission::findOrCreate("schema.$a", 'web')->name)->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->addMenuItem();

        if (! SchemaEntry::query()->exists()) {
            $name = (string) config('app.name', 'Portfolio');
            $starters = [
                ['schema_name' => $name, 'schema_type' => 'WebSite', 'placement' => 'site', 'schema_url' => '/', 'schema_id' => '#website', 'schema_description' => 'Portfolio website.'],
                ['schema_name' => 'Hardik Prajapati', 'schema_type' => 'Person', 'placement' => 'site', 'schema_url' => '/', 'schema_id' => '#person', 'schema_description' => 'Web developer.', 'additional_properties' => [['key' => 'jobTitle', 'value' => 'Web Developer']]],
                ['schema_name' => 'About Hardik Prajapati', 'schema_type' => 'ProfilePage', 'placement' => 'page', 'page_path' => '/about', 'schema_url' => '/about', 'author_name' => 'Hardik Prajapati', 'schema_description' => 'Profile of Hardik Prajapati, web developer.'],
            ];
            foreach ($starters as $row) {
                SchemaEntry::create($row + ['is_active' => true]);
            }
        }
        Cache::forget(SchemaEntry::CACHE_KEY);
    }

    private function addMenuItem(): void
    {
        if (Menu::where('route_name', 'admin.schema.index')->exists()) {
            return;
        }

        $after = Menu::whereNull('parent_id')->where('route_name', 'admin.sxo.index')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.llmo.edit')->value('sort_order')
            ?? Menu::whereNull('parent_id')->where('route_name', 'admin.blogs.index')->value('sort_order');

        Menu::create([
            'parent_id' => null,
            'name' => 'Schema Markup',
            'icon' => 'bi-braces',
            'route_name' => 'admin.schema.index',
            'permission' => 'schema.view',
            'target' => '_self',
            'sort_order' => $after !== null ? $after + 1 : (int) Menu::whereNull('parent_id')->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);

        Cache::forget(Menu::CACHE_KEY);
    }
}
