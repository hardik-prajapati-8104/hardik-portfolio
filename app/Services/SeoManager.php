<?php

namespace App\Services;

use App\Models\SeoPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Turns the saved SEO settings into the values printed in the public <head>.
 *
 *   $seo = app(SeoManager::class)->forRequest(request());   // array, [] when nothing applies
 *
 * Page settings win; anything a page leaves empty falls back to the site-wide row ("*").
 * It never throws – if the table is missing (migration not run yet) the site renders exactly as before.
 */
class SeoManager
{
    private ?array $rows = null;
    private array $resolved = [];

    /** @return array<string, array> active rows keyed by page_path */
    public function rows(): array
    {
        if ($this->rows !== null) {
            return $this->rows;
        }

        try {
            return $this->rows = Cache::remember(SeoPage::CACHE_KEY, 3600, fn () => SeoPage::query()
                ->where('is_active', true)
                ->get()
                ->mapWithKeys(fn (SeoPage $p) => [mb_strtolower($p->page_path) => $p->toArray()])
                ->all());
        } catch (\Throwable) {
            return $this->rows = [];
        }
    }

    public function forRequest(Request $request): array
    {
        $path = mb_strtolower('/'.trim($request->path(), '/'));
        $page = (int) $request->query('page', 1);
        $key = $path.'|'.$page;

        return $this->resolved[$key] ??= $this->resolve($path, $page);
    }

    private function resolve(string $path, int $pageNumber): array
    {
        $rows = $this->rows();
        $page = $rows[$path] ?? null;
        $def = $rows[SeoPage::DEFAULT_PATH] ?? null;

        if (! $page && ! $def) {
            return [];
        }

        $pick = function (string $key) use ($page, $def) {
            $v = $page[$key] ?? null;
            if (is_array($v) ? $v !== [] : filled($v)) {
                return $v;
            }
            $v = $def[$key] ?? null;

            return (is_array($v) ? $v !== [] : filled($v)) ? $v : null;
        };

        $baseUrl = \App\Models\LlmoSetting::rebase($path === '/' ? url('/') : url($path));

        // ----- canonical: override > canonical URL > self-referencing (with pagination handling)
        $canonical = $page['canonical_override'] ?? null ?: ($page['canonical_url'] ?? null);
        if (! $canonical) {
            $paginatedSelf = ($page['pagination_canonical'] ?? $def['pagination_canonical'] ?? 'self') === 'self';
            $canonical = ($pageNumber > 1 && $paginatedSelf) ? $baseUrl.'?page='.$pageNumber : $baseUrl;
        }

        // ----- robots (page directives win, otherwise the site defaults)
        $useDefaultRobots = empty($page['meta_robots']) && ($page['max_snippet'] ?? null) === null
            && empty($page['max_image_preview']) && ($page['max_video_preview'] ?? null) === null;
        $r = $useDefaultRobots ? ($def ?? []) : $page;
        $robots = SeoPage::robotsContent($r['meta_robots'] ?? [], $r['max_snippet'] ?? null, $r['max_image_preview'] ?? null, $r['max_video_preview'] ?? null);

        // ----- custom meta tags: site-wide first, then page specific (a page tag replaces a default tag with the same key)
        $custom = [];
        foreach ([$def['custom_meta_tags'] ?? [], $page['custom_meta_tags'] ?? []] as $list) {
            foreach ((array) $list as $m) {
                if (isset($m['type'], $m['key']) && isset(SeoPage::META_TAG_TYPES[$m['type']]) && filled($m['key']) && filled($m['content'] ?? null)) {
                    $custom[$m['type'].'|'.$m['key']] = ['type' => $m['type'], 'key' => $m['key'], 'content' => $m['content']];
                }
            }
        }

        // ----- hreflang (page only – alternates make no sense site-wide)
        $hreflang = [];
        foreach ((array) ($page['hreflang'] ?? []) as $h) {
            if (filled($h['lang'] ?? null) && filled($h['url'] ?? null)) {
                $hreflang[] = ['lang' => $h['lang'], 'url' => $h['url']];
            }
        }

        // ----- breadcrumb structured data
        $breadcrumb = null;
        $crumb = $page['breadcrumb_title'] ?? null;
        if (filled($crumb)) {
            $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')]];
            if ($path !== '/') {
                $items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $crumb, 'item' => $canonical];
            } else {
                $items[0]['name'] = $crumb;
            }
            $breadcrumb = json_encode(
                ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items],
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            );
        }

        // ----- head scripts: site-wide first, then page specific (trusted admin input, printed as-is)
        $scripts = trim(implode("\n", array_filter([$def['head_scripts'] ?? null, $page['head_scripts'] ?? null])));

        $keywords = $pick('meta_keywords');

        return [
            'title' => $pick('seo_title'),
            'description' => $pick('meta_description'),
            'keywords' => $keywords ? implode(', ', $keywords) : null,
            'robots' => $robots,
            'author' => $pick('meta_author'),
            'publisher' => $pick('meta_publisher'),
            'language' => $pick('meta_language'),
            'copyright' => $pick('meta_copyright'),
            'canonical' => $canonical,
            'hreflang' => $hreflang,
            'custom' => array_values($custom),
            'breadcrumb' => $breadcrumb,
            'scripts' => $scripts !== '' ? $scripts : null,
        ];
    }
}
