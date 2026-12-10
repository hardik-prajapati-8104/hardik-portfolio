<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::query()->delete();

        $order = 0;
        $make = function (array $attrs, ?int $parent = null) use (&$order) {
            return Menu::create($attrs + [
                'parent_id' => $parent, 'sort_order' => $order += 10,
                'is_heading' => false, 'is_active' => true, 'target' => '_self',
            ]);
        };

        $make(['name' => 'Menu', 'is_heading' => true]);
        $make(['name' => 'Dashboard', 'icon' => 'bi-house-door', 'route_name' => 'admin.dashboard', 'permission' => 'dashboard.view']);

        $make(['name' => 'Management', 'is_heading' => true]);
        $make(['name' => 'Contact Enquiries', 'icon' => 'bi-envelope-paper', 'route_name' => 'admin.contacts.index', 'permission' => 'contacts.view']);
        $make(['name' => 'Contact Details', 'icon' => 'bi-geo-alt', 'route_name' => 'admin.contact-details.edit', 'permission' => 'contact-details.view']);

        $make(['name' => 'Access Control', 'is_heading' => true]);
        $access = $make(['name' => 'Access Control', 'icon' => 'bi-shield-lock']);
        $sub = 0;
        foreach ([
            ['Administrators', 'bi-people', 'admin.users.index', 'users.view'],
            ['Roles', 'bi-person-badge', 'admin.roles.index', 'roles.view'],
            ['Permissions', 'bi-key', 'admin.permissions.index', 'permissions.view'],
        ] as [$name, $icon, $route, $perm]) {
            Menu::create([
                'parent_id' => $access->id, 'name' => $name, 'icon' => $icon, 'route_name' => $route,
                'permission' => $perm, 'sort_order' => $sub += 10, 'is_heading' => false, 'is_active' => true, 'target' => '_self',
            ]);
        }

        $make(['name' => 'System', 'is_heading' => true]);
        $make(['name' => 'Menu Management', 'icon' => 'bi-list-nested', 'route_name' => 'admin.menus.index', 'permission' => 'menus.view']);
        $make(['name' => 'Notifications', 'icon' => 'bi-bell', 'route_name' => 'admin.notifications.index', 'permission' => 'notifications.view']);
        $make(['name' => 'Activity Logs', 'icon' => 'bi-clock-history', 'route_name' => 'admin.activity-logs.index', 'permission' => 'activity-logs.view']);
        $make(['name' => 'My Profile', 'icon' => 'bi-person-circle', 'route_name' => 'admin.profile.show', 'permission' => 'profile.view']);
    }
}
