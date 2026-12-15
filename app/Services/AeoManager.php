<?php

namespace App\Services;

use App\Models\AeoPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Builds the JSON-LD blocks (FAQPage, HowTo, WebPage) for the current URL from Admin → AEO Management.
 * Never throws: if the table does not exist yet the site renders exactly as before.
 */
class AeoManager
{
    private ?array $rows = null;

    private function rows(): array
    {
        if ($this->rows !== null) {
            return $this->rows;
        }
        try {
            return $this->rows = Cache::remember(AeoPage::CACHE_KEY, 3600, fn () => AeoPage::query()->where('is_active', true)->get()
                ->mapWithKeys(fn (AeoPage $p) => [mb_strtolower($p->page_path) => $p->toArray()])->all());
        } catch (\Throwable) {
            return $this->rows = [];
        }
    }

    /** @return string[] ready-to-print JSON strings (one per <script type="application/ld+json">) */
    public function forRequest(Request $request): array
    {
        $row = $this->rows()[mb_strtolower('/'.trim($request->path(), '/'))] ?? null;

        return $row ? $this->build($row, url($request->path() === '/' ? '/' : $request->path())) : [];
    }

    public function build(array $r, string $url): array
    {
        $plain = fn ($v) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $v), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $blocks = [];

        // ---- FAQPage: the primary question + FAQs + People Also Ask (only entries that have an answer)
        $entities = [];
        $first = $r['direct_answer'] ?: ($r['short_answer'] ?: $r['answer_summary']);
        if (filled($r['primary_question']) && filled($first)) {
            $entities[] = $this->question($plain($r['primary_question']), $plain($first));
        }
        foreach ((array) ($r['faqs'] ?? []) as $f) {
            if (filled($f['question'] ?? null) && filled($plain($f['answer'] ?? ''))) {
                $entities[] = $this->question($plain($f['question']), (string) $f['answer'], true);
            }
        }
        foreach ((array) ($r['people_also_ask'] ?? []) as $f) {
            if (filled($f['question'] ?? null) && filled($f['answer'] ?? null)) {
                $entities[] = $this->question($plain($f['question']), $plain($f['answer']));
            }
        }
        if ($entities) {
            $blocks[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $entities];
        }

        // ---- HowTo
        $steps = [];
        foreach ((array) ($r['how_to'] ?? []) as $s) {
            if (filled($s['text'] ?? null)) {
                $step = ['@type' => 'HowToStep', 'position' => count($steps) + 1, 'text' => $plain($s['text'])];
                if (filled($s['title'] ?? null)) {
                    $step['name'] = $plain($s['title']);
                }
                $steps[] = $step;
            }
        }
        if ($steps) {
            $howTo = ['@context' => 'https://schema.org', '@type' => 'HowTo', 'name' => $plain($r['primary_question'] ?: $r['page_name']), 'step' => $steps];
            if (filled($r['short_answer'] ?: $r['answer_summary'])) {
                $howTo['description'] = $plain($r['short_answer'] ?: $r['answer_summary']);
            }
            $blocks[] = $howTo;
        }

        // ---- WebPage: summary, source and conversational keywords
        $web = ['@context' => 'https://schema.org', '@type' => 'WebPage', 'url' => $url, 'name' => $plain($r['page_name'])];
        if (filled($r['answer_summary'])) { $web['abstract'] = $plain($r['answer_summary']); }
        if (filled($r['conversational_keywords'] ?? null)) { $web['keywords'] = implode(', ', $r['conversational_keywords']); }
        if (filled($r['answer_source'])) { $web['citation'] = ['@type' => 'CreativeWork', 'url' => $r['answer_source']]; }
        if (count($web) > 4) {
            $blocks[] = $web;
        }

        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

        return array_map(fn ($b) => json_encode($b, $flags), $blocks);
    }

    private function question(string $q, string $a, bool $html = false): array
    {
        return ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
    }
}
