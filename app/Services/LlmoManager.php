<?php

namespace App\Services;

use App\Models\LlmoSetting;
use Illuminate\Http\Request;

/** robots.txt generation and the site-wide identity JSON-LD. Never throws. */
class LlmoManager
{
    /** @return string[] one path per line, always starting with "/" */
    public static function disallowPaths(?string $text): array
    {
        $out = [];
        foreach (preg_split('/\R/u', (string) $text) as $line) {
            $line = trim($line);
            if ($line !== '' && $line[0] === '/' && ! preg_match('/\s/', $line)) {
                $out[$line] = $line;
            }
        }

        return array_values($out);
    }

    public function siteBase(): string
    {
        $s = LlmoSetting::settings();

        return rtrim(filled($s['official_website'] ?? null) ? $s['official_website'] : url('/'), '/');
    }

    public function robotsTxt(?array $s = null): string
    {
        $s ??= LlmoSetting::settings();
        $paths = self::disallowPaths($s['robots_disallow'] ?? '');
        $policy = (array) ($s['bot_policy'] ?? []);

        $o = ['# robots.txt – managed in Admin → LLMO Management', ''];

        foreach (LlmoSetting::BOTS as $token => $meta) {
            $p = $policy[$token] ?? '';
            if ($p === 'block') {
                array_push($o, "User-agent: {$token}", 'Disallow: /', '');
            } elseif ($p === 'allow') {
                array_push($o, "User-agent: {$token}", 'Allow: /');
                foreach ($paths as $path) {
                    $o[] = "Disallow: {$path}";
                }
                $o[] = '';
            }
        }

        $o[] = 'User-agent: *';
        if ($paths) {
            foreach ($paths as $path) {
                $o[] = "Disallow: {$path}";
            }
        } else {
            $o[] = 'Disallow:';
        }
        $o[] = '';

        $custom = trim(str_replace("\r\n", "\n", (string) ($s['ai_crawler_instructions'] ?? '')));
        if ($custom !== '') {
            array_push($o, '# Custom AI crawler instructions', $custom, '');
        }
        if (! empty($s['robots_include_sitemap']) && ! empty($s['sitemap_enabled'])) {
            $o[] = 'Sitemap: '.$this->siteBase().'/sitemap.xml';
        }

        return rtrim(implode("\n", $o))."\n";
    }

    /** Write the generated robots.txt into public/ (a real file there is served by the web server before Laravel). */
    public function publishRobots(): bool
    {
        $file = public_path('robots.txt');
        if ((file_exists($file) && ! is_writable($file)) || (! file_exists($file) && ! is_writable(dirname($file)))) {
            return false;
        }

        return @file_put_contents($file, $this->robotsTxt(), LOCK_EX) !== false;
    }

    /** @return string[] JSON strings for <script type="application/ld+json"> */
    public function forRequest(Request $request): array
    {
        $s = LlmoSetting::settings();
        if (empty($s['structured_data_enabled']) || (($s['structured_data_scope'] ?? 'home') === 'home' && $request->path() !== '/')) {
            return [];
        }
        $plain = fn ($v) => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $v), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $isUrl = fn ($u) => is_string($u) && preg_match('#^https?://[^\s<>"\']+$#i', $u) === 1;

        $name = $plain($s['brand_identity'] ?? '');
        $site = $isUrl($s['official_website'] ?? null) ? rtrim($s['official_website'], '/').'/' : null;
        if ($name === '' && ! $site) {
            return [];
        }

        $id = ($site ?? url('/').'/').'#identity';
        $entity = ['@type' => ($s['identity_type'] ?? 'person') === 'organization' ? 'Organization' : 'Person', '@id' => $id];
        if ($name !== '') { $entity['name'] = $name; }
        if ($site) { $entity['url'] = $site; }
        $desc = $plain($s['brand_description'] ?? '') ?: $plain($s['llm_content_summary'] ?? '');
        if ($desc !== '') { $entity['description'] = $desc; }

        $same = [];
        foreach ((array) ($s['professional_profiles'] ?? []) as $p) {
            if ($isUrl($p['url'] ?? null)) { $same[$p['url']] = $p['url']; }
        }
        if ($same) { $entity['sameAs'] = array_values($same); }

        $know = [];
        foreach (['professional_expertise', 'technical_skills', 'industry_expertise', 'core_topics'] as $k) {
            foreach ((array) ($s[$k] ?? []) as $t) {
                $t = $plain($t);
                if ($t !== '') { $know[mb_strtolower($t)] = $t; }
            }
        }
        if ($know) { $entity['knowsAbout'] = array_slice(array_values($know), 0, 40); }

        $graph = [$entity];
        if ($site && $name !== '') {
            $graph[] = ['@type' => 'WebSite', 'name' => $name, 'url' => $site, 'publisher' => ['@id' => $id]];
        }
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

        return [json_encode(['@context' => 'https://schema.org', '@graph' => $graph], $flags)];
    }
}
