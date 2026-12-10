<?php

namespace Database\Seeders;

use App\Models\Faq;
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
 *   php artisan db:seed --class=FaqSeeder
 *
 * 1. creates the faqs.* permissions and gives them to Super Admin + Admin
 * 2. adds an "FAQs" item to the sidebar (under "Setting" when the site has that group)
 * 3. adds three starter questions when the table is empty
 */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = collect(['view', 'create', 'edit', 'delete'])
            ->map(fn ($a) => Permission::findOrCreate("faqs.$a", 'web')->name)
            ->all();

        foreach ([User::SUPER_ADMIN_ROLE, 'Admin'] as $role) {
            Role::findOrCreate($role, 'web')->givePermissionTo($permissions);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->addMenuItem();

        if (Faq::count() === 0) {
            foreach ([
                ['How can I contact you?', 'Use the contact form on the website and we will reply within one business day.'],
                ['What are your working hours?', 'We are available Monday to Saturday, 10:00 AM to 7:00 PM.'],
                ['How long does a project take?', 'It depends on the scope. We share a clear timeline after the first discussion.'],
            ] as $i => [$q, $a]) {
                Faq::create(['question' => $q, 'answer' => $a, 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }
    }

    private function addMenuItem(): void
    {
        if (Menu::where('route_name', 'admin.faqs.index')->exists()) {
            return;
        }

        $parent = Menu::whereNull('parent_id')->where('is_heading', false)
            ->whereIn('name', ['Setting', 'Settings'])->first();

        Menu::create([
            'parent_id' => $parent?->id,
            'name' => 'FAQs',
            'icon' => 'bi-question-circle',
            'route_name' => 'admin.faqs.index',
            'permission' => 'faqs.view',
            'target' => '_self',
            'sort_order' => (int) Menu::where('parent_id', $parent?->id)->max('sort_order') + 10,
            'is_heading' => false,
            'is_active' => true,
        ]);

        Cache::forget(Menu::CACHE_KEY);
    }
}
