<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/**
 * Per-page SEO settings managed from Admin → SEO Management.
 *
 * One row per public page (matched by URL path, e.g. "/about"). The special row "*" holds the
 * site-wide defaults that fill in anything a page leaves empty. App\Services\SeoManager turns the
 * matching rows into the <head> tags printed by resources/views/frontend/elements/seo.blade.php.
 */
class SeoPage extends Model
{
    public const CACHE_KEY = 'site.seo_pages.v1';
    public const DEFAULT_PATH = '*';

    protected $fillable = [
        'page_name', 'page_path', 'seo_title', 'meta_description', 'meta_keywords', 'focus_keyword',
        'secondary_keywords', 'search_intent', 'canonical_url', 'meta_robots', 'meta_author', 'meta_publisher',
        'meta_language', 'meta_copyright', 'breadcrumb_title', 'seo_slug', 'custom_meta_tags', 'head_scripts',
        'max_snippet', 'max_image_preview', 'max_video_preview', 'canonical_override', 'pagination_canonical',
        'hreflang', 'sitemap_include', 'sitemap_priority', 'sitemap_changefreq', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'meta_keywords' => 'array',
            'secondary_keywords' => 'array',
            'meta_robots' => 'array',
            'custom_meta_tags' => 'array',
            'hreflang' => 'array',
            'max_snippet' => 'integer',
            'max_video_preview' => 'integer',
            'sitemap_include' => 'boolean',
            'sitemap_priority' => 'float',
            'is_active' => 'boolean',
        ];
    }

    /* ------------------------------------------------------------ option lists (shared by form, validation, output) */

    public const INTENTS = [
        'informational' => 'Informational – the visitor wants to learn',
        'navigational' => 'Navigational – the visitor looks for a specific site/page',
        'commercial' => 'Commercial – the visitor compares options before buying',
        'transactional' => 'Transactional – the visitor is ready to act / buy / hire',
    ];

    public const ROBOTS = [
        'index' => 'Index',
        'noindex' => 'NoIndex',
        'follow' => 'Follow',
        'nofollow' => 'NoFollow',
        'noarchive' => 'NoArchive',
        'nosnippet' => 'NoSnippet',
        'noimageindex' => 'NoImageIndex',
        'notranslate' => 'NoTranslate',
    ];

    public const LANGUAGES = [
        'en' => 'English', 'en-US' => 'English (United States)', 'en-GB' => 'English (United Kingdom)', 'en-IN' => 'English (India)',
        'hi' => 'Hindi', 'gu' => 'Gujarati', 'mr' => 'Marathi', 'bn' => 'Bengali', 'ta' => 'Tamil', 'te' => 'Telugu',
        'kn' => 'Kannada', 'ml' => 'Malayalam', 'pa' => 'Punjabi', 'ur' => 'Urdu', 'ar' => 'Arabic',
        'es' => 'Spanish', 'fr' => 'French', 'de' => 'German', 'it' => 'Italian', 'pt' => 'Portuguese', 'pt-BR' => 'Portuguese (Brazil)',
        'nl' => 'Dutch', 'ru' => 'Russian', 'tr' => 'Turkish', 'id' => 'Indonesian', 'ja' => 'Japanese', 'ko' => 'Korean',
        'zh-CN' => 'Chinese (Simplified)', 'zh-TW' => 'Chinese (Traditional)',
    ];

    public const CHANGEFREQ = ['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'];
    public const IMAGE_PREVIEW = ['none' => 'None', 'standard' => 'Standard', 'large' => 'Large'];
    public const PAGINATION = ['self' => 'Each page points to itself (recommended)', 'first' => 'All pages point to page 1'];
    public const META_TAG_TYPES = ['name' => 'name', 'property' => 'property', 'http-equiv' => 'http-equiv', 'itemprop' => 'itemprop'];

    /** Sitemap priorities "1.0" … "0.0" */
    public static function priorities(): array
    {
        $out = [];
        for ($n = 10; $n >= 0; $n--) {
            $out[number_format($n / 10, 1)] = number_format($n / 10, 1);
        }

        return $out;
    }

    /* ------------------------------------------------------------------------------------------- cache */

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }

    public function isDefault(): bool
    {
        return $this->page_path === self::DEFAULT_PATH;
    }

    public function getHasNoindexAttribute(): bool
    {
        return in_array('noindex', $this->meta_robots ?? [], true);
    }

    /**
     * Build the content of <meta name="robots"> from the saved directives + the "max-*" settings.
     * Returns null when nothing is configured (the tag is then left out and search engines use their defaults).
     */
    public static function robotsContent(?array $directives, $maxSnippet = null, ?string $imagePreview = null, $maxVideo = null): ?string
    {
        $d = array_values(array_unique(array_filter((array) $directives)));

        if (! $d && $maxSnippet === null && ! $imagePreview && $maxVideo === null) {
            return null;
        }

        $out = [in_array('noindex', $d, true) ? 'noindex' : 'index', in_array('nofollow', $d, true) ? 'nofollow' : 'follow'];

        foreach (['noarchive', 'nosnippet', 'noimageindex', 'notranslate'] as $extra) {
            if (in_array($extra, $d, true)) {
                $out[] = $extra;
            }
        }
        if ($maxSnippet !== null && ! in_array('nosnippet', $d, true)) {
            $out[] = 'max-snippet:'.(int) $maxSnippet;
        }
        if ($imagePreview && isset(self::IMAGE_PREVIEW[$imagePreview])) {
            $out[] = 'max-image-preview:'.$imagePreview;
        }
        if ($maxVideo !== null) {
            $out[] = 'max-video-preview:'.(int) $maxVideo;
        }

        return implode(', ', $out);
    }

    /** Public pages (GET routes without parameters) that can receive SEO settings. [path => label] */
    public static function knownPages(): array
    {
        $pages = [];
        foreach (Route::getRoutes()->getRoutes() as $route) {
            $uri = $route->uri();
            if (! in_array('GET', $route->methods(), true) || str_contains($uri, '{') || $route->getName() === null) {
                continue;
            }
            if (preg_match('#^(admin|_|up$|storage|sitemap)#', $uri) || preg_match('/\.(xml|txt)$/', $uri)) {
                continue;
            }
            $path = $uri === '/' ? '/' : '/'.ltrim($uri, '/');
            $pages[$path] = ucwords(str_replace(['-', '_', '.'], ' ', $route->getName() === 'home' ? 'Home' : $route->getName()));
        }
        ksort($pages);

        return $pages;
    }

    /** First URL segment of every registered route – a SEO slug must not collide with these. */
    public static function reservedSlugs(): array
    {
        $reserved = ['admin', 'storage', 'public', 'sitemap', 'robots', 'up', 'login', 'logout', 'api'];
        foreach (Route::getRoutes()->getRoutes() as $route) {
            $first = explode('/', trim($route->uri(), '/'))[0] ?? '';
            if ($first !== '' && ! str_contains($first, '{')) {
                $reserved[] = strtolower($first);
            }
        }

        return array_values(array_unique($reserved));
    }

    /** 0–100 quick health score for the list screen (title, description, focus keyword, keywords). */
    public function health(): array
    {
        $issues = [];
        $tl = mb_strlen((string) $this->seo_title);
        $dl = mb_strlen((string) $this->meta_description);

        if ($tl === 0) { $issues[] = 'No SEO title'; } elseif ($tl < 30 || $tl > 60) { $issues[] = 'Title should be 30–60 characters'; }
        if ($dl === 0) { $issues[] = 'No meta description'; } elseif ($dl < 70 || $dl > 160) { $issues[] = 'Description should be 70–160 characters'; }
        if (! $this->isDefault() && blank($this->focus_keyword)) { $issues[] = 'No focus keyword'; }

        $total = $this->isDefault() ? 2 : 3;

        return ['score' => (int) round(100 * ($total - count($issues)) / $total), 'issues' => $issues];
    }
}
