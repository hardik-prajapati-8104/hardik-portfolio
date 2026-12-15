<?php

namespace App\Services;

use App\Models\SeoRedirect;
use Illuminate\Support\Facades\Cache;

/** Runtime lookup for the HandleRedirects middleware: cached live rules, exact matches by hash, patterns by loop. */
class RedirectManager
{
    private ?array $index = null;

    private function index(): array
    {
        if ($this->index !== null) {
            return $this->index;
        }
        try {
            $rules = Cache::remember(SeoRedirect::CACHE_KEY, 3600, fn () => SeoRedirect::query()
                ->where('redirect_status', 'active')->where('is_enabled', true)->orderBy('id')->get()->map->toRule()->all());
        } catch (\Throwable) {
            $rules = [];
        }
        $idx = ['ci' => [], 'cs' => [], 'wildcard' => [], 'regex' => []];
        foreach ($rules as $r) {
            if ($r['match'] === 'exact') {
                $r['cs'] ? $idx['cs'][$r['source']] ??= $r : $idx['ci'][mb_strtolower($r['source'])] ??= $r;
            } else {
                $idx[$r['match']][] = $r;
            }
        }

        return $this->index = $idx;
    }

    /** @return array{0: array, 1: array}|null [rule, captures] */
    public function match(string $path): ?array
    {
        $path = Redirector::normalizePath($path);
        $i = $this->index();
        foreach ([$i['cs'][$path] ?? null, $i['ci'][mb_strtolower($path)] ?? null] as $r) {
            if ($r && ! Redirector::expired($r)) {
                return [$r, [$path]];
            }
        }
        foreach (['wildcard', 'regex'] as $mt) {
            foreach ($i[$mt] as $r) {
                if (! Redirector::expired($r) && ($c = Redirector::matches($r, $path)) !== null) {
                    return [$r, $c];
                }
            }
        }

        return null;
    }
}
