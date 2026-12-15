<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GeoPageRequest;
use App\Models\ActivityLog;
use App\Models\GeoPage;
use App\Models\SeoPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class GeoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:geo.view', only: ['index']),
            new Middleware('can:geo.create', only: ['create', 'store']),
            new Middleware('can:geo.edit', only: ['edit', 'update']),
            new Middleware('can:geo.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        $pages = GeoPage::query()->orderBy('page_path')->get();

        return view('admin.geo.index', [
            'pages' => $pages,
            'stats' => [
                'pages' => $pages->count(),
                'active' => $pages->where('is_active', true)->count(),
                'sources' => $pages->sum(fn (GeoPage $p) => count($p->trusted_sources ?? []) + count($p->reference_urls ?? [])),
                'stale' => $pages->filter(fn (GeoPage $p) => $p->isStale() || ! $p->last_verified_date)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.geo.form', $this->formData(new GeoPage(['is_active' => true, 'last_verified_date' => now()])));
    }

    public function store(GeoPageRequest $request): RedirectResponse
    {
        $page = GeoPage::create($request->validated());
        ActivityLog::record('created.geo', "Created GEO content for “{$page->page_name}” ({$page->page_path})", $page);

        return redirect()->route('admin.geo.index')->with('success', 'GEO content saved.');
    }

    public function edit(GeoPage $geoPage): View
    {
        return view('admin.geo.form', $this->formData($geoPage));
    }

    public function update(GeoPageRequest $request, GeoPage $geoPage): RedirectResponse
    {
        $geoPage->update($request->validated());
        ActivityLog::record('updated.geo', "Updated GEO content for “{$geoPage->page_name}” ({$geoPage->page_path})", $geoPage);

        return redirect()->route('admin.geo.index')->with('success', 'GEO content updated.');
    }

    public function destroy(GeoPage $geoPage): RedirectResponse
    {
        $label = "“{$geoPage->page_name}” ({$geoPage->page_path})";
        $geoPage->delete();
        ActivityLog::record('deleted.geo', "Deleted GEO content for {$label}");

        return redirect()->route('admin.geo.index')->with('success', 'GEO content deleted.');
    }

    private function formData(GeoPage $page): array
    {
        $taken = GeoPage::where('id', '!=', $page->id ?? 0)->pluck('page_path')->all();

        return ['geo' => $page, 'knownPages' => collect(SeoPage::knownPages())->except($taken)->all()];
    }
}
