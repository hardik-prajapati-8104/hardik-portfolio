<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    /** Full active menu tree as plain arrays (cached until a menu changes). */
    public function tree(): array
    {
        return Cache::rememberForever(Menu::CACHE_KEY, function () {
            $all = Menu::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
            $byParent = $all->groupBy(fn ($m) => $m->parent_id ?? 0);

            $build = function (int $parentId) use (&$build, $byParent) {
                return ($byParent[$parentId] ?? collect())->map(fn (Menu $m) => [
                    'id' => $m->id,
                    'name' => $m->name,
                    'icon' => $m->icon,
                    'href' => $m->resolveHref(),
                    'has_link' => $m->resolveHref() !== '#',
                    'patterns' => $m->activePatterns(),
                    'url' => $m->url,
                    'permission' => $m->permission,
                    'target' => $m->target,
                    'is_heading' => $m->is_heading,
                    'children' => $build($m->id),
                ])->values()->all();
            };

            return $build(0);
        });
    }

    /** Menu filtered by the user's permissions, with empty headings / empty parents removed. */
    public function forUser(?User $user): array
    {
        if (! $user) {
            return [];
        }

        return $this->prune($this->tree(), $user);
    }

    private function prune(array $items, User $user): array
    {
        $out = [];
        foreach ($items as $item) {
            if ($item['permission'] && ! $user->can($item['permission'])) {
                continue;
            }
            $item['children'] = $this->prune($item['children'], $user);

            // A parent without its own link is only useful if it still has visible children.
            if (! $item['is_heading'] && ! $item['has_link'] && empty($item['children'])) {
                continue;
            }
            $out[] = $item;
        }

        // Drop headings that no longer have an item below them (before the next heading).
        $clean = [];
        foreach ($out as $i => $item) {
            if ($item['is_heading']) {
                $next = $out[$i + 1] ?? null;
                if (! $next || $next['is_heading']) {
                    continue;
                }
            }
            $clean[] = $item;
        }

        return $clean;
    }

    /** True when this item or any descendant matches the current request. */
    public static function isActive(array $item): bool
    {
        foreach ($item['patterns'] as $p) {
            if (request()->routeIs($p)) {
                return true;
            }
        }
        if (! $item['patterns'] && $item['url'] && ! preg_match('#^(https?:)?//#i', $item['url'])) {
            $path = trim($item['url'], '/');
            if ($path !== '' && request()->is($path, $path.'/*')) {
                return true;
            }
        }
        foreach ($item['children'] as $child) {
            if (self::isActive($child)) {
                return true;
            }
        }

        return false;
    }
}
