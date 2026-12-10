<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Menu;
use App\Models\User;
use App\Services\MenuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

/** Global search. Every group is only queried when the user holds the matching permission. */
class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        return view('admin.search.index', [
            'q' => $q,
            'groups' => mb_strlen($q) >= 2 ? $this->search($request->user(), $q, 10) : [],
        ]);
    }

    public function suggest(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        return response()->json([
            'groups' => mb_strlen($q) >= 2 ? $this->search($request->user(), $q, 4) : [],
        ]);
    }

    private function search(User $user, string $q, int $limit): array
    {
        $like = '%'.addcslashes($q, '%_\\').'%';
        $groups = [];

        // Sidebar pages the user can already see (quick navigation).
        $pages = [];
        $walk = function (array $items) use (&$walk, &$pages, $q) {
            foreach ($items as $i) {
                if (! $i['is_heading'] && $i['has_link'] && stripos($i['name'], $q) !== false) {
                    $pages[] = ['label' => $i['name'], 'sub' => 'Page', 'url' => $i['href'], 'icon' => $i['icon'] ?: 'bi-link-45deg'];
                }
                $walk($i['children']);
            }
        };
        $walk(app(MenuService::class)->forUser($user));
        if ($pages) {
            $groups[] = ['title' => 'Pages', 'items' => array_slice($pages, 0, $limit)];
        }

        if ($user->can('contacts.view')) {
            $items = Contact::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)
                ->orWhere('subject', 'like', $like)->orWhere('phone', 'like', $like))
                ->latest()->limit($limit)->get(['id', 'name', 'email', 'subject', 'status'])
                ->map(fn ($c) => ['label' => $c->name.' — '.str($c->subject)->limit(40), 'sub' => $c->email.' · '.$c->status_label, 'url' => route('admin.contacts.show', $c), 'icon' => 'bi-envelope-paper'])->all();
            $items && $groups[] = ['title' => 'Contact Enquiries', 'items' => $items];
        }

        if ($user->can('users.view')) {
            $items = User::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like))
                ->orderBy('name')->limit($limit)->get(['id', 'name', 'email'])
                ->map(fn ($u) => ['label' => $u->name, 'sub' => $u->email, 'url' => route('admin.users.edit', $u), 'icon' => 'bi-person'])->all();
            $items && $groups[] = ['title' => 'Administrators', 'items' => $items];
        }

        if ($user->can('roles.view')) {
            $items = Role::where('name', 'like', $like)->limit($limit)->get()
                ->map(fn ($r) => ['label' => $r->name, 'sub' => 'Role', 'url' => route('admin.roles.index'), 'icon' => 'bi-person-badge'])->all();
            $items && $groups[] = ['title' => 'Roles', 'items' => $items];
        }

        if ($user->can('menus.view')) {
            $items = Menu::where('name', 'like', $like)->limit($limit)->get()
                ->map(fn ($m) => ['label' => $m->name, 'sub' => 'Menu item', 'url' => $m->is_heading ? route('admin.menus.index') : route('admin.menus.edit', $m), 'icon' => 'bi-list-nested'])->all();
            $items && $groups[] = ['title' => 'Menus', 'items' => $items];
        }

        return $groups;
    }
}
