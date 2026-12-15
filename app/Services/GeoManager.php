<?php

namespace App\Services;

use App\Models\GeoPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Builds one honest schema.org WebPage JSON-LD block for the current URL from Admin → GEO Management:
 * the page's entity, topics, author, citations and freshness dates. Nothing here "forces" an AI engine to cite the page.
 * Never throws – if the table is missing the site renders exactly as before.
 */
class GeoManager
{
    private ?array $rows = null;

    private function rows(): array
    {
        if ($this->rows !== null) {
            return $this->rows;
        }
        try {
            return $this->rows = Cache::remember(GeoPage::CACHE_KEY, 3600, fn () => GeoPage::query()->where('is_active', true)->get()
                ->mapWithKeys(fn (GeoPage $p) => [mb_strtolower($p->page_path) => $p->toArray()])->all());
        } catch (\Throwable) {
            return $this->rows = [];
        }
    }

    /** @return string[] JSON strings, one per <script type="application/ld+json"> */
    public function forRequest(Request $request): array
    {
        $row = $this->rows()[mb_strtolower('/'.trim($request->path(), '/'))] ?? null;

        return $row ? $this->build($row, url($request->path() === '/' ? '/' : $request->path())) : [];
    }

    public function build(array $r, string $url): array
    {
        $plain = fn ($v) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $v), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $list = fn ($v) => array_values(array_filter(array_map($plain, (array) $v), fn ($x) => $x !== ''));
        $date = fn ($v) => $v ? substr((string) $v, 0, 10) : null;

        $topic = $plain($r['primary_topic'] ?? '');
        $semantic = $list($r['semantic_topics'] ?? []);
        $web = ['@context' => 'https://schema.org', '@type' => 'WebPage', 'url' => $url, 'name' => $plain($r['page_name'] ?? '')];

        // ---- the main entity the page is about
        $type = GeoPage::ENTITY_TYPES[$r['entity_type'] ?? '' ][1] ?? null;
        $about = [];
        if (filled($r['entity_name'] ?? null)) {
            $entity = ['@type' => $type ?: 'Thing', 'name' => $plain($r['entity_name'])];
            $brand = $plain($r['brand_identity'] ?? '');
            if ($brand !== '' && mb_strtolower($brand) !== mb_strtolower($entity['name'])) {
                $entity['alternateName'] = $brand;
            }
            if (in_array($type, ['Person', 'Organization'], true) && ($know = array_values(array_filter(array_merge([$topic], $semantic))))) {
                $entity['knowsAbout'] = $know;
            }
            $about[] = $entity;
        }
        if ($topic !== '') {
            $about[] = ['@type' => 'Thing', 'name' => $topic];
        }
        foreach ($semantic as $s) {
            $about[] = ['@type' => 'Thing', 'name' => $s];
        }
        if ($about) {
            $web['about'] = $about;
        }

        if (filled($r['content_summary'] ?? null)) { $web['description'] = $plain($r['content_summary']); }
        if (filled($r['ai_overview_summary'] ?? null)) { $web['abstract'] = $plain($r['ai_overview_summary']); }
        if ($kw = $list($r['contextual_keywords'] ?? [])) { $web['keywords'] = implode(', ', $kw); }
        if ($rel = $list($r['related_entities'] ?? [])) { $web['mentions'] = array_map(fn ($n) => ['@type' => 'Thing', 'name' => $n], $rel); }

        // ---- author: first line = name, remaining lines = credentials / bio
        if (filled($r['expert_author'] ?? null)) {
            $lines = preg_split('/\R/u', trim(strip_tags((string) $r['expert_author'])), 2);
            $author = ['@type' => 'Person', 'name' => $plain($lines[0])];
            if (filled($lines[1] ?? null)) { $author['description'] = $plain($lines[1]); }
            if ($author['name'] !== '') { $web['author'] = $author; }
        }

        // ---- citations: trusted sources + reference URLs (http/https only, no duplicates)
        $cites = [];
        foreach ((array) ($r['trusted_sources'] ?? []) as $s) {
            $u = $s['url'] ?? null;
            if ($this->isUrl($u)) {
                $cites[$u] = array_filter(['@type' => 'CreativeWork', 'name' => $plain($s['name'] ?? ''), 'url' => $u]);
            }
        }
        foreach ((array) ($r['reference_urls'] ?? []) as $u) {
            if ($this->isUrl($u) && ! isset($cites[$u])) {
                $cites[$u] = ['@type' => 'CreativeWork', 'url' => $u];
            }
        }
        if ($cites) { $web['citation'] = array_values($cites); }

        if ($d = $date($r['content_freshness_date'] ?? null)) { $web['dateModified'] = $d; }
        if ($d = $date($r['last_verified_date'] ?? null)) { $web['lastReviewed'] = $d; }

        if (count($web) <= 4) {
            return [];
        }

        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

        return [json_encode($web, $flags)];
    }

    private function isUrl(mixed $u): bool
    {
        return is_string($u) && preg_match('#^https?://[^\s<>"\']+$#i', $u) === 1;
    }
}
