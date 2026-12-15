<?php

namespace App\Services;

use App\Models\AioPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Builds one schema.org WebPage JSON-LD block for the current URL from Admin → AIO Management and exposes the active
 * rows for /llms.txt. Never throws – if the table is missing the site renders exactly as before.
 */
class AioManager
{
    private ?array $rows = null;

    /** @return array<string, array> active rows keyed by lowercased page_path */
    public function rows(): array
    {
        if ($this->rows !== null) {
            return $this->rows;
        }
        try {
            return $this->rows = Cache::remember(AioPage::CACHE_KEY, 3600, fn () => AioPage::query()->where('is_active', true)->orderBy('page_path')->get()
                ->mapWithKeys(fn (AioPage $p) => [mb_strtolower($p->page_path) => $p->toArray()])->all());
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

    public static function plain(mixed $v): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $v), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    public function build(array $r, string $url): array
    {
        $plain = [self::class, 'plain'];
        $list = fn ($v) => array_values(array_filter(array_map($plain, (array) $v), fn ($x) => $x !== ''));
        $isUrl = fn ($u) => is_string($u) && preg_match('#^https?://[^\s<>"\']+$#i', $u) === 1;

        $web = ['@context' => 'https://schema.org', '@type' => 'WebPage', 'url' => $url];
        $name = $plain($r['ai_content_title'] ?? '') ?: $plain($r['page_name'] ?? '');
        if ($name !== '') { $web['name'] = $name; }
        if (filled($r['ai_content_summary'] ?? null)) { $web['description'] = $plain($r['ai_content_summary']); }
        if (filled($r['ai_overview_description'] ?? null)) { $web['abstract'] = $plain($r['ai_overview_description']); }
        if (filled($r['machine_readable_summary'] ?? null)) { $web['disambiguatingDescription'] = $plain($r['machine_readable_summary']); }
        if ($kw = $list($r['ai_context_keywords'] ?? [])) { $web['keywords'] = implode(', ', $kw); }

        $genre = array_values(array_filter([
            AioPage::CLASSIFICATIONS[$r['content_classification'] ?? ''] ?? null,
            AioPage::CATEGORIES[$r['content_category'] ?? ''] ?? null,
        ]));
        if ($genre) { $web['genre'] = $genre; }

        // ---- about: the primary topic (with the entity description) + knowledge graph entities
        $about = [];
        $topic = $plain($r['primary_ai_topic'] ?? '');
        if ($topic !== '') {
            $t = ['@type' => 'Thing', 'name' => $topic];
            if (filled($r['entity_description'] ?? null)) { $t['description'] = $plain($r['entity_description']); }
            $about[] = $t;
        }
        foreach ((array) ($r['knowledge_graph_entities'] ?? []) as $e) {
            $n = $plain($e['name'] ?? '');
            if ($n === '') { continue; }
            $ent = ['@type' => AioPage::ENTITY_TYPES[$e['type'] ?? ''][1] ?? 'Thing', 'name' => $n];
            if ($isUrl($e['url'] ?? null)) { $ent['sameAs'] = $e['url']; }
            $about[] = $ent;
        }
        if ($about) { $web['about'] = $about; }

        // ---- citations (sources that have a URL)
        $cites = [];
        foreach ((array) ($r['source_attribution'] ?? []) as $s) {
            if ($isUrl($s['url'] ?? null)) {
                $cites[$s['url']] = array_filter(['@type' => 'CreativeWork', 'name' => $plain($s['name'] ?? ''), 'url' => $s['url']]);
            }
        }
        if ($cites) { $web['citation'] = array_values($cites); }

        if (count($web) <= 3) {
            return [];
        }
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

        return [json_encode($web, $flags)];
    }
}
