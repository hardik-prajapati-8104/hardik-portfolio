<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuRequest;
use App\Models\ActivityLog;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class MenuController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:menus.view', only: ['index']),
            new Middleware('can:menus.create', only: ['create', 'store']),
            new Middleware('can:menus.edit', only: ['edit', 'update', 'toggle', 'reorder']),
            new Middleware('can:menus.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        $byParent = Menu::orderBy('sort_order')->orderBy('id')->get()->groupBy(fn (Menu $m) => $m->parent_id ?? 0);

        return view('admin.menus.index', ['byParent' => $byParent, 'total' => $byParent->flatten()->count()]);
    }

    public function create(): View
    {
        return view('admin.menus.form', $this->formData(new Menu(['target' => '_self', 'is_active' => true])));
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        $data = $this->normalise($request->validated());
        $data['sort_order'] ??= (int) Menu::where('parent_id', $data['parent_id'])->max('sort_order') + 10;

        $menu = Menu::create($data);
        ActivityLog::record('created.menu', "Created menu \"{$menu->name}\"", $menu);

        return redirect()->route('admin.menus.index')->with('success', 'Menu created. It is now live in the sidebar for users with access.');
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.form', $this->formData($menu));
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $data = $this->normalise($request->validated());
        $data['sort_order'] ??= $menu->sort_order;

        $menu->update($data);
        ActivityLog::record('updated.menu', "Updated menu \"{$menu->name}\"", $menu);

        return redirect()->route('admin.menus.index')->with('success', 'Menu updated.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        Gate::authorize('delete', $menu);

        $count = count($this->descendantIds($menu));
        $name = $menu->name;
        $menu->delete(); // children are removed by the FK cascade
        ActivityLog::record('deleted.menu', "Deleted menu \"{$name}\"".($count ? " and {$count} sub-item(s)" : ''));

        return redirect()->route('admin.menus.index')->with('success', 'Menu deleted'.($count ? " together with {$count} sub-item(s)." : '.'));
    }

    public function toggle(Menu $menu): JsonResponse
    {
        Gate::authorize('update', $menu);

        $menu->update(['is_active' => ! $menu->is_active]);
        ActivityLog::record('updated.menu', "Menu \"{$menu->name}\" ".($menu->is_active ? 'enabled' : 'disabled'), $menu);

        return response()->json(['active' => $menu->is_active, 'message' => "\"{$menu->name}\" ".($menu->is_active ? 'enabled' : 'disabled')]);
    }

    /** Drag & drop: receives the new order of one sibling list. */
    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => ['integer', 'exists:menus,id'],
        ]);

        DB::transaction(function () use ($data) {
            foreach (array_values($data['ids']) as $i => $id) {
                Menu::whereKey($id)->update(['sort_order' => ($i + 1) * 10]);
            }
        });
        Cache::forget(Menu::CACHE_KEY); // query-builder updates skip model events

        return response()->json(['message' => 'Menu order saved.']);
    }

    // ------------------------------------------------------------------

    private function normalise(array $data): array
    {
        if ($data['is_heading']) {
            // headings are plain section labels: top level, no link, no permission
            $data['parent_id'] = null;
            $data['route_name'] = $data['url'] = $data['permission'] = null;
            $data['target'] = '_self';
        }
        $data['icon'] = $data['icon'] ? trim($data['icon']) : null;

        return $data;
    }

    private function formData(Menu $menu): array
    {
        $exclude = $menu->exists ? array_merge([$menu->id], $this->descendantIds($menu)) : [];

        return [
            'menu' => $menu,
            'parents' => $this->flatOptions($exclude),
            'permissions' => Permission::orderBy('name')->pluck('name'),
            'routeNames' => collect(app('router')->getRoutes()->getRoutesByName())
                ->keys()->filter(fn ($n) => str_starts_with($n, 'admin.') && ! preg_match('/\.(store|update|destroy|toggle|reorder|status|notes|bulk|suggest|chart|open|read-all|clear-read|purge|settings|password|avatar)/', $n))
                ->values(),
        ];
    }

    /** Menus as a flat, indented list for the "parent" dropdown (excluding given ids). */
    private function flatOptions(array $exclude): array
    {
        $byParent = Menu::where('is_heading', false)->orderBy('sort_order')->get()->groupBy(fn ($m) => $m->parent_id ?? 0);
        $out = [];
        $walk = function (int $pid, int $depth) use (&$walk, &$out, $byParent, $exclude) {
            foreach ($byParent[$pid] ?? [] as $m) {
                if (in_array($m->id, $exclude, true)) {
                    continue;
                }
                $out[] = ['id' => $m->id, 'label' => str_repeat('— ', $depth).$m->name];
                $walk($m->id, $depth + 1);
            }
        };
        $walk(0, 0);

        return $out;
    }

    private function descendantIds(Menu $menu): array
    {
        $ids = [];
        $queue = [$menu->id];
        while ($queue) {
            $children = Menu::whereIn('parent_id', $queue)->pluck('id')->all();
            $ids = array_merge($ids, $children);
            $queue = $children;
        }

        return $ids;
    }
}
