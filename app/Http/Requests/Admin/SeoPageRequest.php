<?php

namespace App\Http\Requests\Admin;

use App\Models\SeoPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SeoPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // permissions are enforced by the controller middleware / policy
    }

    private function seoPage(): ?SeoPage
    {
        $m = $this->route('seoPage');

        return $m instanceof SeoPage ? $m : null;
    }

    protected function prepareForValidation(): void
    {
        $text = function (string $key) {
            $v = $this->input($key);

            return is_string($v) && trim($v) !== '' ? trim(preg_replace('/\s+/u', ' ', $v)) : null;
        };
        $int = fn (string $key) => ($v = $this->input($key)) === null || $v === '' ? null : $v;
        $tags = function (string $key) {
            $seen = [];
            foreach ((array) $this->input($key, []) as $t) {
                $t = is_string($t) ? trim(preg_replace('/\s+/u', ' ', str_replace(',', ' ', $t))) : '';
                if ($t !== '' && ! isset($seen[mb_strtolower($t)])) {
                    $seen[mb_strtolower($t)] = $t;
                }
            }

            return array_values($seen);
        };

        $path = $this->seoPage()?->isDefault() ? SeoPage::DEFAULT_PATH : $this->normalizePath((string) $this->input('page_path'));

        $meta = collect((array) $this->input('custom_meta_tags', []))
            ->map(fn ($r) => is_array($r) ? ['type' => trim((string) ($r['type'] ?? 'name')), 'key' => trim((string) ($r['key'] ?? '')), 'content' => trim((string) ($r['content'] ?? ''))] : null)
            ->filter(fn ($r) => $r && ($r['key'] !== '' || $r['content'] !== ''))
            ->values()->all();

        $hreflang = collect((array) $this->input('hreflang', []))
            ->map(fn ($r) => is_array($r) ? ['lang' => trim((string) ($r['lang'] ?? '')), 'url' => trim((string) ($r['url'] ?? ''))] : null)
            ->filter(fn ($r) => $r && ($r['lang'] !== '' || $r['url'] !== ''))
            ->values()->all();

        $slug = $text('seo_slug');

        $this->merge([
            'page_name' => $text('page_name'),
            'page_path' => $path,
            'seo_title' => $text('seo_title'),
            'meta_description' => $text('meta_description'),
            'meta_keywords' => $tags('meta_keywords'),
            'focus_keyword' => $text('focus_keyword'),
            'secondary_keywords' => $tags('secondary_keywords'),
            'search_intent' => $text('search_intent'),
            'canonical_url' => $text('canonical_url'),
            'canonical_override' => $text('canonical_override'),
            'meta_robots' => array_values(array_unique(array_filter((array) $this->input('meta_robots', []), 'is_string'))),
            'meta_author' => $text('meta_author'),
            'meta_publisher' => $text('meta_publisher'),
            'meta_language' => $text('meta_language'),
            'meta_copyright' => $text('meta_copyright'),
            'breadcrumb_title' => $text('breadcrumb_title'),
            'seo_slug' => $slug ? trim(strtolower($slug), '/') : null,
            'custom_meta_tags' => $meta,
            'hreflang' => $hreflang,
            'max_snippet' => $int('max_snippet'),
            'max_video_preview' => $int('max_video_preview'),
            'max_image_preview' => $text('max_image_preview'),
            'head_scripts' => is_string($this->input('head_scripts')) && trim($this->input('head_scripts')) !== '' ? str_replace("\r\n", "\n", trim($this->input('head_scripts'))) : null,
            'sitemap_include' => $this->boolean('sitemap_include'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    private function normalizePath(string $path): string
    {
        $path = strtolower(trim(preg_replace('/[?#].*$/', '', trim($path))));
        $path = '/'.trim($path, '/');

        return $path === '' ? '/' : $path;
    }

    public function rules(): array
    {
        $current = $this->seoPage();
        $robots = array_keys(SeoPage::ROBOTS);
        $langs = array_keys(SeoPage::LANGUAGES);
        $url = ['nullable', 'string', 'max:500', 'url:http,https'];

        return [
            'page_name' => ['required', 'string', 'max:120'],
            'page_path' => [
                'required', 'string', 'max:191',
                Rule::unique('seo_pages', 'page_path')->ignore($current?->id),
                function (string $attribute, mixed $value, \Closure $fail) use ($current) {
                    if ($current?->isDefault()) {
                        return;
                    }
                    if ($value === SeoPage::DEFAULT_PATH || ! preg_match('#^/[a-z0-9\-_./]*$#', $value)) {
                        $fail('The page path must start with "/" and use only letters, numbers, "-", "_", "." and "/" (for example /about).');
                    }
                },
            ],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['array', 'max:50'],
            'meta_keywords.*' => ['string', 'max:80'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'secondary_keywords' => ['array', 'max:50'],
            'secondary_keywords.*' => ['string', 'max:80'],
            'search_intent' => ['nullable', Rule::in(array_keys(SeoPage::INTENTS))],
            'canonical_url' => $url,
            'canonical_override' => $url,
            'meta_robots' => ['array'],
            'meta_robots.*' => [Rule::in($robots)],
            'meta_author' => ['nullable', 'string', 'max:120'],
            'meta_publisher' => ['nullable', 'string', 'max:120'],
            'meta_language' => ['nullable', Rule::in($langs)],
            'meta_copyright' => ['nullable', 'string', 'max:160'],
            'breadcrumb_title' => ['nullable', 'string', 'max:120'],
            'seo_slug' => [
                'nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('seo_pages', 'seo_slug')->ignore($current?->id),
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (in_array($value, SeoPage::reservedSlugs(), true)) {
                        $fail('That slug is already used by the website (e.g. /'.$value.'). Choose another one.');
                    }
                },
            ],
            'custom_meta_tags' => ['array', 'max:30'],
            'custom_meta_tags.*.type' => ['required', Rule::in(array_keys(SeoPage::META_TAG_TYPES))],
            'custom_meta_tags.*.key' => ['required', 'string', 'max:80', 'regex:/^[A-Za-z0-9_.:\-]+$/'],
            'custom_meta_tags.*.content' => ['required', 'string', 'max:500'],
            'head_scripts' => ['nullable', 'string', 'max:20000', function (string $attribute, mixed $value, \Closure $fail) {
                if (preg_match('#</?\s*(head|body|html)\b#i', (string) $value)) {
                    $fail('Head scripts must not contain <html>, <head> or <body> tags – only the snippets themselves (script, style, meta, link).');
                }
            }],
            'max_snippet' => ['nullable', 'integer', 'min:-1', 'max:10000'],
            'max_image_preview' => ['nullable', Rule::in(array_keys(SeoPage::IMAGE_PREVIEW))],
            'max_video_preview' => ['nullable', 'integer', 'min:-1', 'max:3600'],
            'pagination_canonical' => ['required', Rule::in(array_keys(SeoPage::PAGINATION))],
            'hreflang' => ['array', 'max:30'],
            'hreflang.*.lang' => ['required', Rule::in(array_merge($langs, ['x-default']))],
            'hreflang.*.url' => ['required', 'string', 'max:500', 'url:http,https'],
            'sitemap_include' => ['boolean'],
            'sitemap_priority' => ['required', 'numeric', 'between:0,1'],
            'sitemap_changefreq' => ['required', Rule::in(SeoPage::CHANGEFREQ)],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'page_name' => 'page name', 'page_path' => 'page path', 'seo_title' => 'SEO title',
            'meta_description' => 'meta description', 'meta_keywords' => 'meta keywords', 'meta_keywords.*' => 'meta keyword',
            'focus_keyword' => 'focus keyword', 'secondary_keywords' => 'secondary keywords', 'secondary_keywords.*' => 'secondary keyword',
            'search_intent' => 'search intent', 'canonical_url' => 'canonical URL', 'canonical_override' => 'canonical URL override',
            'meta_robots' => 'meta robots', 'meta_author' => 'meta author', 'meta_publisher' => 'meta publisher',
            'meta_language' => 'meta language', 'meta_copyright' => 'meta copyright', 'breadcrumb_title' => 'breadcrumb title',
            'seo_slug' => 'SEO slug', 'custom_meta_tags.*.key' => 'meta tag name', 'custom_meta_tags.*.content' => 'meta tag content',
            'head_scripts' => 'custom head scripts', 'max_snippet' => 'max snippet', 'max_image_preview' => 'max image preview',
            'max_video_preview' => 'max video preview', 'pagination_canonical' => 'pagination canonical',
            'hreflang.*.lang' => 'hreflang language', 'hreflang.*.url' => 'hreflang URL',
            'sitemap_priority' => 'sitemap priority', 'sitemap_changefreq' => 'sitemap change frequency',
        ];
    }
}
