<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AeoPageRequest;
use App\Models\ActivityLog;
use App\Models\AeoPage;
use App\Models\SeoPage;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class AeoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:aeo.view', only: ['index']),
            new Middleware('can:aeo.create', only: ['create', 'store']),
            new Middleware('can:aeo.edit', only: ['edit', 'update']),
            new Middleware('can:aeo.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        $pages = AeoPage::query()->orderBy('page_path')->get();

        return view('admin.aeo.index', [
            'pages' => $pages,
            'stats' => [
                'pages' => $pages->count(),
                'active' => $pages->where('is_active', true)->count(),
                'faqs' => $pages->sum(fn (AeoPage $p) => count($p->faqs ?? [])),
                'howto' => $pages->filter(fn (AeoPage $p) => ! empty($p->how_to))->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.aeo.form', $this->formData(new AeoPage([
            'is_active' => true, 'answer_format' => 'paragraph', 'featured_snippet_target' => 'paragraph', 'question_intent' => 'informational',
        ])));
    }

    public function store(AeoPageRequest $request): RedirectResponse
    {
        $page = AeoPage::create($this->payload($request));
        ActivityLog::record('created.aeo', "Created AEO content for “{$page->page_name}” ({$page->page_path})", $page);

        return redirect()->route('admin.aeo.index')->with('success', 'AEO content saved.');
    }

    public function edit(AeoPage $aeoPage): View
    {
        return view('admin.aeo.form', $this->formData($aeoPage));
    }

    public function update(AeoPageRequest $request, AeoPage $aeoPage): RedirectResponse
    {
        $aeoPage->update($this->payload($request));
        ActivityLog::record('updated.aeo', "Updated AEO content for “{$aeoPage->page_name}” ({$aeoPage->page_path})", $aeoPage);

        return redirect()->route('admin.aeo.index')->with('success', 'AEO content updated.');
    }

    public function destroy(AeoPage $aeoPage): RedirectResponse
    {
        $label = "“{$aeoPage->page_name}” ({$aeoPage->page_path})";
        $aeoPage->delete();
        ActivityLog::record('deleted.aeo', "Deleted AEO content for {$label}");

        return redirect()->route('admin.aeo.index')->with('success', 'AEO content deleted.');
    }

    private function formData(AeoPage $page): array
    {
        $taken = AeoPage::where('id', '!=', $page->id ?? 0)->pluck('page_path')->all();

        return ['aeo' => $page, 'knownPages' => collect(SeoPage::knownPages())->except($taken)->all()];
    }

    /** Validated data with every rich-text field sanitised (CKEditor output is HTML that ends up on the public site). */
    private function payload(AeoPageRequest $request): array
    {
        $data = $request->validated();

        $data['detailed_answer'] = isset($data['detailed_answer']) ? HtmlSanitizer::clean($data['detailed_answer']) : null;
        $data['faqs'] = array_map(fn ($f) => ['question' => $f['question'], 'answer' => HtmlSanitizer::clean($f['answer'])], $data['faqs'] ?? []);
        // keep only the keys we know about
        $data['people_also_ask'] = array_map(fn ($f) => ['question' => $f['question'], 'answer' => $f['answer'] ?? null], $data['people_also_ask'] ?? []);
        $data['how_to'] = array_map(fn ($s) => ['title' => $s['title'] ?? null, 'text' => $s['text']], $data['how_to'] ?? []);

        return $data;
    }
}
