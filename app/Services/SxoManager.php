<?php

namespace App\Services;

use App\Models\SxoPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Frontend side of SXO: the real-user Core Web Vitals collector (only on pages with "Monitor Core Web Vitals" on) and
 * a small WebPage JSON-LD with the page's related links. Never throws.
 */
class SxoManager
{
    private ?array $rows = null;

    /** @return array<string, array> active rows keyed by lowercased page_path */
    public function rows(): array
    {
        if ($this->rows !== null) {
            return $this->rows;
        }
        try {
            return $this->rows = Cache::remember(SxoPage::CACHE_KEY, 3600, fn () => SxoPage::query()->where('is_active', true)->get()
                ->mapWithKeys(fn (SxoPage $p) => [mb_strtolower($p->page_path) => $p->toArray()])->all());
        } catch (\Throwable) {
            return $this->rows = [];
        }
    }

    public static function pathOf(Request $request): string
    {
        return '/'.trim($request->path(), '/');
    }

    /** @return array{monitor: bool, path: string, endpoint: string, jsonld: string[]} */
    public function forRequest(Request $request): array
    {
        $path = self::pathOf($request);
        $row = $this->rows()[mb_strtolower($path)] ?? null;
        $out = ['monitor' => false, 'path' => $path, 'endpoint' => url('/sxo/vitals'), 'jsonld' => []];
        if (! $row) {
            return $out;
        }
        $out['monitor'] = (bool) ($row['monitor_vitals'] ?? false);

        $links = [];
        foreach ((array) ($row['related_links'] ?? []) as $l) {
            $u = trim((string) ($l['url'] ?? ''));
            if (str_starts_with($u, '/') && ! str_starts_with($u, '//')) {
                $u = url($u);
            }
            if (preg_match('#^https?://[^\s<>"\']+$#i', $u)) {
                $links[$u] = $u;
            }
        }
        if ($links) {
            $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
            $out['jsonld'][] = json_encode(['@context' => 'https://schema.org', '@type' => 'WebPage', 'url' => url($path === '/' ? '/' : $path), 'relatedLink' => array_values($links)], $flags);
        }

        return $out;
    }

    /** May a vitals beacon for this path be stored? */
    public function accepts(string $path): bool
    {
        $row = $this->rows()[mb_strtolower($path)] ?? null;

        return (bool) ($row['monitor_vitals'] ?? false);
    }
}
