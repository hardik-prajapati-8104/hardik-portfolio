<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SxoPageRequest;
use App\Models\ActivityLog;
use App\Models\SeoPage;
use App\Models\SxoPage;
use App\Models\WebVital;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class SxoController extends Controller implements HasMiddleware
{
    private const DAYS = 28;

    public static function middleware(): array
    {
        return [
            new Middleware('can:sxo.view', only: ['index']),
            new Middleware('can:sxo.create', only: ['create', 'store']),
            new Middleware('can:sxo.edit', only: ['edit', 'update']),
            new Middleware('can:sxo.delete', only: ['destroy']),
        ];
    }

    /**
     * Real-user Core Web Vitals of the last 28 days: [page_path => [device|'all' => [metric => ['p75','n','rating']]]].
     * Judged at the 75th percentile, like Google's Core Web Vitals assessment.
     */
    private function vitals(?string $path = null): array
    {
        $buckets = [];
        try {
            WebVital::query()->where('created_at', '>=', now()->subDays(self::DAYS))
                ->when($path, fn ($q) => $q->where('page_path', $path))
                ->select(['page_path', 'metric', 'device', 'value'])->limit(150000)->cursor()
                ->each(function ($r) use (&$buckets) {
                    $buckets[$r->page_path][$r->device][$r->metric][] = $r->value;
                    $buckets[$r->page_path]['all'][$r->metric][] = $r->value;
                });
        } catch (\Throwable) {
            return [];
        }

        $out = [];
        foreach ($buckets as $p => $devices) {
            foreach ($devices as $device => $metrics) {
                foreach ($metrics as $metric => $values) {
                    $p75 = SxoPage::percentile($values);
                    $out[$p][$device][$metric] = ['p75' => $p75, 'n' => count($values), 'rating' => SxoPage::rate($metric, $p75)];
                }
            }
        }

        return $out;
    }

    public function index(): View
    {
        $pages = SxoPage::query()->orderBy('page_path')->get();
        $vitals = $this->vitals();

        $verdict = function (SxoPage $p) use ($vitals): ?string {
            $m = $vitals[mb_strtolower($p->page_path)]['all'] ?? [];
            $ratings = array_filter(array_map(fn ($x) => $x['rating'], $m));
            if (count($ratings) < 1) {
                return null;
            }
            return in_array('poor', $ratings, true) ? 'poor' : (in_array('ni', $ratings, true) ? 'ni' : 'good');
        };
        $verdicts = $pages->mapWithKeys(fn (SxoPage $p) => [$p->id => $verdict($p)]);
        $scores = $pages->pluck('page_experience_score')->filter(fn ($s) => $s !== null);

        return view('admin.sxo.index', [
            'pages' => $pages,
            'vitals' => $vitals,
            'verdicts' => $verdicts,
            'stats' => [
                'pages' => $pages->count(),
                'avg_score' => $scores->isEmpty() ? null : (int) round($scores->avg()),
                'passing' => $verdicts->filter(fn ($v) => $v === 'good')->count(),
                'attention' => $verdicts->filter(fn ($v) => in_array($v, ['poor', 'ni'], true))->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.sxo.form', $this->formData(new SxoPage([
            'is_active' => true, 'monitor_vitals' => true, 'cwv_target' => 'good', 'heading_structure' => 'unaudited',
            'mobile_status' => 'not_started', 'desktop_status' => 'not_started',
        ])));
    }

    public function store(SxoPageRequest $request): RedirectResponse
    {
        $page = SxoPage::create($request->validated());
        ActivityLog::record('created.sxo', "Created SXO settings for “{$page->page_name}” ({$page->page_path})", $page);

        return redirect()->route('admin.sxo.index')->with('success', 'SXO settings saved.');
    }

    public function edit(SxoPage $sxoPage): View
    {
        return view('admin.sxo.form', $this->formData($sxoPage));
    }

    public function update(SxoPageRequest $request, SxoPage $sxoPage): RedirectResponse
    {
        $sxoPage->update($request->validated());
        ActivityLog::record('updated.sxo', "Updated SXO settings for “{$sxoPage->page_name}” ({$sxoPage->page_path})", $sxoPage);

        return redirect()->route('admin.sxo.index')->with('success', 'SXO settings updated.');
    }

    public function destroy(SxoPage $sxoPage): RedirectResponse
    {
        $label = "“{$sxoPage->page_name}” ({$sxoPage->page_path})";
        $sxoPage->delete();
        ActivityLog::record('deleted.sxo', "Deleted SXO settings for {$label}");

        return redirect()->route('admin.sxo.index')->with('success', 'SXO settings deleted.');
    }

    private function formData(SxoPage $page): array
    {
        $taken = SxoPage::where('id', '!=', $page->id ?? 0)->pluck('page_path')->all();

        return [
            'sxo' => $page,
            'knownPages' => collect(SeoPage::knownPages())->except($taken)->all(),
            'vitals' => $page->exists ? ($this->vitals(mb_strtolower($page->page_path))[mb_strtolower($page->page_path)] ?? []) : [],
            'days' => self::DAYS,
        ];
    }
}
