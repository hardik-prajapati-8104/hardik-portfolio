<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Site-wide Large Language Model Optimization (LLMO) settings – a single row managed in Admin → LLMO Management.
 * These settings improve clarity and accessibility for AI systems; they do not guarantee inclusion in or citation by any AI answer.
 */
class LlmoSetting extends Model
{
    public const CACHE_KEY = 'site.llmo.v1';

    protected $fillable = [
        'llm_content_summary', 'brand_identity', 'brand_description', 'about_author', 'professional_expertise', 'technical_skills',
        'industry_expertise', 'core_topics', 'related_topics', 'entity_definition', 'entity_relationships', 'faqs', 'author_credentials',
        'official_website', 'professional_profiles', 'reference_sources', 'content_attribution', 'last_content_verification',
        'llms_txt_content', 'ai_crawler_instructions', 'llms_enabled', 'robots_enabled', 'robots_disallow', 'robots_include_sitemap',
        'bot_policy', 'sitemap_enabled', 'force_canonical_host', 'structured_data_enabled', 'identity_type', 'structured_data_scope',
        'monitor_crawlers',
    ];

    public const DEFAULTS = [
        'llms_enabled' => true, 'robots_enabled' => true, 'robots_disallow' => '/admin', 'robots_include_sitemap' => true,
        'sitemap_enabled' => true, 'force_canonical_host' => false, 'structured_data_enabled' => true, 'identity_type' => 'person',
        'structured_data_scope' => 'home', 'monitor_crawlers' => true,
    ];

    protected function casts(): array
    {
        return [
            'professional_expertise' => 'array', 'technical_skills' => 'array', 'industry_expertise' => 'array', 'core_topics' => 'array',
            'related_topics' => 'array', 'entity_relationships' => 'array', 'faqs' => 'array', 'professional_profiles' => 'array',
            'reference_sources' => 'array', 'bot_policy' => 'array', 'last_content_verification' => 'date:Y-m-d',
            'llms_enabled' => 'boolean', 'robots_enabled' => 'boolean', 'robots_include_sitemap' => 'boolean', 'sitemap_enabled' => 'boolean',
            'force_canonical_host' => 'boolean', 'structured_data_enabled' => 'boolean', 'monitor_crawlers' => 'boolean',
        ];
    }

    /** token => [label, operator, category (training|search|user), seen in the user agent?] – used for the robots.txt policy. */
    public const BOTS = [
        'GPTBot' => ['GPTBot', 'OpenAI', 'training', true],
        'OAI-SearchBot' => ['OAI-SearchBot', 'OpenAI', 'search', true],
        'ChatGPT-User' => ['ChatGPT-User', 'OpenAI', 'user', true],
        'ClaudeBot' => ['ClaudeBot', 'Anthropic', 'training', true],
        'Claude-SearchBot' => ['Claude-SearchBot', 'Anthropic', 'search', true],
        'Claude-User' => ['Claude-User', 'Anthropic', 'user', true],
        'Google-Extended' => ['Google-Extended', 'Google (Gemini training)', 'training', false],
        'PerplexityBot' => ['PerplexityBot', 'Perplexity', 'search', true],
        'Perplexity-User' => ['Perplexity-User', 'Perplexity', 'user', true],
        'Applebot-Extended' => ['Applebot-Extended', 'Apple (AI training)', 'training', false],
        'meta-externalagent' => ['Meta-ExternalAgent', 'Meta', 'training', true],
        'Amazonbot' => ['Amazonbot', 'Amazon', 'search', true],
        'Bytespider' => ['Bytespider', 'ByteDance', 'training', true],
        'CCBot' => ['CCBot', 'Common Crawl', 'training', true],
        'DuckAssistBot' => ['DuckAssistBot', 'DuckDuckGo', 'user', true],
        'MistralAI-User' => ['MistralAI-User', 'Mistral', 'user', true],
        'Diffbot' => ['Diffbot', 'Diffbot', 'training', true],
    ];

    /** Ordinary search crawlers – monitored only (no policy switch: blocking them removes you from search). */
    public const SEARCH_BOTS = [
        'Googlebot' => 'Googlebot', 'Bingbot' => 'Bingbot', 'Applebot' => 'Applebot', 'DuckDuckBot' => 'DuckDuckBot',
        'YandexBot' => 'YandexBot', 'Baiduspider' => 'Baiduspider',
    ];

    public const CATEGORY_LABELS = ['training' => 'AI training', 'search' => 'AI search', 'user' => 'User-triggered', 'web' => 'Web search'];

    public const PLATFORMS = [
        'linkedin' => 'LinkedIn', 'github' => 'GitHub', 'x' => 'X / Twitter', 'facebook' => 'Facebook', 'instagram' => 'Instagram',
        'youtube' => 'YouTube', 'behance' => 'Behance', 'dribbble' => 'Dribbble', 'medium' => 'Medium', 'stackoverflow' => 'Stack Overflow',
        'upwork' => 'Upwork', 'fiverr' => 'Fiverr', 'wikipedia' => 'Wikipedia / Wikidata', 'other' => 'Other',
    ];

    public const IDENTITY_TYPES = ['person' => 'Person (personal brand / freelancer)', 'organization' => 'Organization (company / studio)'];
    public const SCOPES = ['home' => 'Home page only (recommended)', 'all' => 'Every page'];

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }

    /** Settings as an array with defaults filled in. Never throws (works before the migration has run). */
    public static function settings(): array
    {
        try {
            $row = Cache::rememberForever(self::CACHE_KEY, fn () => optional(self::query()->first())->toArray() ?? []);
        } catch (\Throwable) {
            $row = [];
        }

        return array_merge(self::DEFAULTS, array_filter($row, fn ($v) => $v !== null));
    }

    /** Which known crawler does this user agent belong to? Returns [token, label, category] or null. */
    public static function detectBot(?string $userAgent): ?array
    {
        if (! $userAgent) {
            return null;
        }
        $known = [];
        foreach (self::BOTS as $token => $m) {
            if ($m[3]) {
                $known[$token] = [$m[0], $m[2]];
            }
        }
        foreach (self::SEARCH_BOTS as $token => $label) {
            $known[$token] = [$label, 'web'];
        }
        uksort($known, fn ($a, $b) => strlen($b) <=> strlen($a));

        foreach ($known as $token => [$label, $category]) {
            if (stripos($userAgent, $token) !== false) {
                return [$token, $label, $category];
            }
        }

        return null;
    }

    /** Replace scheme + host of $url with the official website's when "force canonical host" is on. */
    public static function rebase(string $url): string
    {
        $s = self::settings();
        if (empty($s['force_canonical_host']) || empty($s['official_website'])) {
            return $url;
        }
        $o = parse_url($s['official_website']);
        $u = parse_url($url);
        if (! $o || empty($o['host']) || empty($o['scheme']) || ! $u) {
            return $url;
        }
        $base = $o['scheme'].'://'.$o['host'].(isset($o['port']) ? ':'.$o['port'] : '');

        return $base.($u['path'] ?? '').(isset($u['query']) ? '?'.$u['query'] : '');
    }

    public function health(): array
    {
        $checks = [
            'LLM content summary' => filled($this->llm_content_summary),
            'Brand identity & description' => filled($this->brand_identity) && filled($this->brand_description),
            'Official website' => filled($this->official_website),
            'About the author & credentials' => filled($this->about_author) && filled($this->author_credentials),
            'Expertise tags (5+)' => count($this->professional_expertise ?? []) + count($this->technical_skills ?? []) + count($this->industry_expertise ?? []) >= 5,
            'Core topics (3+)' => count($this->core_topics ?? []) >= 3,
            'Entity definition' => filled($this->entity_definition),
            '3+ FAQs' => count($this->faqs ?? []) >= 3,
            '2+ professional profiles' => count($this->professional_profiles ?? []) >= 2,
            'Reference sources' => count($this->reference_sources ?? []) >= 1,
            'Verified in the last 12 months' => $this->last_content_verification && $this->last_content_verification->gte(now()->subYear()),
        ];
        $issues = array_keys(array_filter($checks, fn ($ok) => ! $ok));

        return ['score' => (int) round(100 * (count($checks) - count($issues)) / count($checks)), 'issues' => $issues, 'checks' => $checks];
    }
}
