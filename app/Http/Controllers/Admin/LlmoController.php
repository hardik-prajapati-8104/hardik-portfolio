<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LlmoRequest;
use App\Models\ActivityLog;
use App\Models\AioPage;
use App\Models\CrawlerHit;
use App\Models\LlmoSetting;
use App\Models\SeoPage;
use App\Services\LlmoManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

/** Single site-wide LLMO settings record (created on first save). */
class LlmoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:llmo.view', only: ['edit']),
            new Middleware('can:llmo.edit', except: ['edit']),
        ];
    }

    public function edit(LlmoManager $llmo): View
    {
        $llmoSetting = LlmoSetting::first() ?? new LlmoSetting(LlmoSetting::DEFAULTS);

        // everything below is optional extras – never let a missing table break the settings page
        $stats = $recent = $pages = collect();
        $sitemapUrls = 0;
        try {
            $since = now()->subDays(30);
            $stats = CrawlerHit::where('created_at', '>=', $since)->selectRaw('bot, count(*) as hits, max(created_at) as last_seen')->groupBy('bot')->orderByDesc('hits')->get();
            $recent = CrawlerHit::latest('created_at')->latest('id')->limit(25)->get();
        } catch (\Throwable) {
        }
        try {
            $pages = AioPage::where('is_active', true)->orderBy('page_path')->get(['page_name', 'page_path', 'ai_content_title', 'ai_content_summary']);
        } catch (\Throwable) {
        }
        try {
            $sitemapUrls = SeoPage::where('is_active', true)->where('sitemap_include', true)->where('page_path', '!=', SeoPage::DEFAULT_PATH)->count();
        } catch (\Throwable) {
        }

        return view('admin.llmo.edit', [
            'llmo' => $llmoSetting,
            'health' => $llmoSetting->health(),
            'stats' => $stats,
            'recent' => $recent,
            'pages' => $pages->map(fn ($p) => [
                'title' => $p->ai_content_title ?: $p->page_name,
                'url' => $p->page_path === '/' ? url('/') : url($p->page_path),
                'summary' => $p->ai_content_summary,
            ])->values(),
            'sitemapUrls' => $sitemapUrls,
            'robotsPreview' => $llmo->robotsTxt(array_merge(LlmoSetting::settings(), $llmoSetting->exists ? $llmoSetting->toArray() : [])),
            'staticRobots' => file_exists(public_path('robots.txt')),
            'staticLlms' => file_exists(public_path('llms.txt')),
            'staticSitemap' => file_exists(public_path('sitemap.xml')),
        ]);
    }

    public function update(LlmoRequest $request, LlmoManager $llmo): RedirectResponse
    {
        $setting = LlmoSetting::first() ?? new LlmoSetting;
        $isNew = ! $setting->exists;
        $setting->fill($request->validated())->save();
        ActivityLog::record($isNew ? 'created.llmo' : 'updated.llmo', ($isNew ? 'Created' : 'Updated').' LLMO settings', $setting);

        $message = 'LLMO settings saved.';
        if ($setting->robots_enabled) {
            if ($llmo->publishRobots()) {
                $message .= ' robots.txt was updated.';
            } else {
                return redirect()->route('admin.llmo.edit')->with('success', $message)
                    ->with('warning', 'public/robots.txt could not be written (check file permissions). Copy the text from the robots.txt preview into that file, or delete the file so the website serves /robots.txt dynamically.');
            }
        }

        return redirect()->route('admin.llmo.edit')->with('success', $message);
    }

    public function clearLog(): RedirectResponse
    {
        try {
            $count = CrawlerHit::query()->delete();
        } catch (\Throwable) {
            $count = 0;
        }
        ActivityLog::record('updated.llmo', "Cleared the crawler access log ({$count} entries)");

        return redirect()->route('admin.llmo.edit')->with('success', 'Crawler access log cleared.');
    }
}
