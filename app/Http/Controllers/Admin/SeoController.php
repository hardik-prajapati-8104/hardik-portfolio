<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SeoPageRequest;
use App\Models\ActivityLog;
use App\Models\SeoPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SeoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:seo.view', only: ['index']),
            new Middleware('can:seo.create', only: ['create', 'store']),
            new Middleware('can:seo.edit', only: ['edit', 'update']),
            new Middleware('can:seo.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        $pages = SeoPage::query()->orderByRaw("page_path = '*' desc")->orderBy('page_path')->get();
        $real = $pages->reject->isDefault();

        return view('admin.seo.index', [
            'pages' => $pages,
            'stats' => [
                'pages' => $real->count(),
                'indexable' => $real->where('is_active', true)->reject->has_noindex->count(),
                'sitemap' => $real->where('is_active', true)->where('sitemap_include', true)->reject->has_noindex->count(),
                'attention' => $real->filter(fn (SeoPage $p) => $p->health()['score'] < 100)->count(),
            ],
            'missing' => collect(SeoPage::knownPages())->except($pages->pluck('page_path')->all())->count(),
        ]);
    }

    public function create(): View
    {
        $page = new SeoPage([
            'is_active' => true,
            'meta_robots' => ['index', 'follow'],
            'max_snippet' => -1,
            'max_image_preview' => 'large',
            'max_video_preview' => -1,
            'pagination_canonical' => 'self',
            'sitemap_include' => true,
            'sitemap_priority' => 0.5,
            'sitemap_changefreq' => 'monthly',
        ]);

        return view('admin.seo.form', $this->formData($page));
    }

    public function store(SeoPageRequest $request): RedirectResponse
    {
        $page = SeoPage::create($this->payload($request));
        ActivityLog::record('created.seo', "Created SEO settings for “{$page->page_name}” ({$page->page_path})", $page);

        return redirect()->route('admin.seo.index')->with('success', 'SEO settings saved.');
    }

    public function edit(SeoPage $seoPage): View
    {
        return view('admin.seo.form', $this->formData($seoPage));
    }

    public function update(SeoPageRequest $request, SeoPage $seoPage): RedirectResponse
    {
        $seoPage->update($this->payload($request, $seoPage));
        ActivityLog::record('updated.seo', "Updated SEO settings for “{$seoPage->page_name}” ({$seoPage->page_path})", $seoPage);

        return redirect()->route('admin.seo.index')->with('success', 'SEO settings updated.');
    }

    public function destroy(SeoPage $seoPage): RedirectResponse
    {
        Gate::authorize('delete', $seoPage);

        $name = $seoPage->page_name;
        $path = $seoPage->page_path;
        $seoPage->delete();
        ActivityLog::record('deleted.seo', "Deleted SEO settings for “{$name}” ({$path})");

        return redirect()->route('admin.seo.index')->with('success', 'SEO settings deleted.');
    }

    private function formData(SeoPage $page): array
    {
        $configured = SeoPage::pluck('page_path')->all();

        return [
            'seo' => $page,
            'knownPages' => collect(SeoPage::knownPages())->except(array_diff($configured, [$page->page_path]))->all(),
            'canScripts' => auth()->user()->can('seo.scripts'),
        ];
    }

    /** Validated data; custom head scripts can only be changed by users holding the "seo.scripts" permission. */
    private function payload(SeoPageRequest $request, ?SeoPage $existing = null): array
    {
        $data = $request->validated();

        if (! $request->user()->can('seo.scripts')) {
            unset($data['head_scripts']);
        }
        if ($existing?->isDefault()) {
            $data['page_path'] = SeoPage::DEFAULT_PATH;
            $data['is_active'] = true;
        }

        return $data;
    }
}
