<?php

namespace App\Http\Controllers;

use App\Models\LlmoSetting;
use App\Models\SeoPage;
use Illuminate\Http\Response;

/** /sitemap.xml – built from the pages that have "Sitemap Inclusion" switched on in Admin → SEO Management. */
class SitemapController extends Controller
{
    public function index(): Response
    {
        if (empty(LlmoSetting::settings()['sitemap_enabled'])) {
            abort(404);
        }

        $e = fn (string $v) => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        try {
            $pages = SeoPage::query()->where('is_active', true)->where('sitemap_include', true)
                ->where('page_path', '!=', SeoPage::DEFAULT_PATH)->orderBy('page_path')->get();
        } catch (\Throwable) {
            $pages = collect();
        }

        foreach ($pages as $p) {
            $loc = LlmoSetting::rebase($p->page_path === '/' ? url('/') : url($p->page_path));
            $canonical = $p->canonical_override ?: $p->canonical_url;

            // noindex pages and pages whose canonical points somewhere else do not belong in a sitemap
            if ($p->has_noindex || ($canonical && rtrim($canonical, '/') !== rtrim($loc, '/'))) {
                continue;
            }

            $xml .= "  <url>\n    <loc>{$e($loc)}</loc>\n";
            foreach ((array) $p->hreflang as $h) {
                if (filled($h['lang'] ?? null) && filled($h['url'] ?? null)) {
                    $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"{$e($h['lang'])}\" href=\"{$e($h['url'])}\"/>\n";
                }
            }
            $xml .= "    <lastmod>{$p->updated_at->toAtomString()}</lastmod>\n"
                ."    <changefreq>{$e($p->sitemap_changefreq)}</changefreq>\n"
                .'    <priority>'.number_format((float) $p->sitemap_priority, 1)."</priority>\n  </url>\n";
        }

        return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
