<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AioPageRequest;
use App\Models\ActivityLog;
use App\Models\AioPage;
use App\Models\SeoPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class AioController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:aio.view', only: ['index']),
            new Middleware('can:aio.create', only: ['create', 'store']),
            new Middleware('can:aio.edit', only: ['edit', 'update']),
            new Middleware('can:aio.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        $pages = AioPage::query()->orderBy('page_path')->get();

        return view('admin.aio.index', [
            'pages' => $pages,
            'stats' => [
                'pages' => $pages->count(),
                'active' => $pages->where('is_active', true)->count(),
                'entities' => $pages->sum(fn (AioPage $p) => count($p->knowledge_graph_entities ?? [])),
                'incomplete' => $pages->filter(fn (AioPage $p) => $p->health()['score'] < 100)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.aio.form', $this->formData(new AioPage(['is_active' => true, 'content_update_frequency' => 'monthly'])));
    }

    public function store(AioPageRequest $request): RedirectResponse
    {
        $page = AioPage::create($request->validated());
        ActivityLog::record('created.aio', "Created AIO content for “{$page->page_name}” ({$page->page_path})", $page);

        return redirect()->route('admin.aio.index')->with('success', 'AIO content saved.');
    }

    public function edit(AioPage $aioPage): View
    {
        return view('admin.aio.form', $this->formData($aioPage));
    }

    public function update(AioPageRequest $request, AioPage $aioPage): RedirectResponse
    {
        $aioPage->update($request->validated());
        ActivityLog::record('updated.aio', "Updated AIO content for “{$aioPage->page_name}” ({$aioPage->page_path})", $aioPage);

        return redirect()->route('admin.aio.index')->with('success', 'AIO content updated.');
    }

    public function destroy(AioPage $aioPage): RedirectResponse
    {
        $label = "“{$aioPage->page_name}” ({$aioPage->page_path})";
        $aioPage->delete();
        ActivityLog::record('deleted.aio', "Deleted AIO content for {$label}");

        return redirect()->route('admin.aio.index')->with('success', 'AIO content deleted.');
    }

    private function formData(AioPage $page): array
    {
        $taken = AioPage::where('id', '!=', $page->id ?? 0)->pluck('page_path')->all();

        return ['aio' => $page, 'knownPages' => collect(SeoPage::knownPages())->except($taken)->all()];
    }
}
