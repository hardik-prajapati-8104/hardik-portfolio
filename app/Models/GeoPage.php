<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Generative Engine Optimization (GEO) content for one public page, managed in Admin → GEO Management.
 * It describes the page's topic, entity, facts, evidence and sources so generative AI search can understand and cite it.
 * No field or markup guarantees a citation – App\Services\GeoManager only prints honest schema.org data.
 */
class GeoPage extends Model
{
    public const CACHE_KEY = 'site.geo_pages.v1';

    protected $fillable = [
        'page_name', 'page_path', 'primary_topic', 'entity_name', 'entity_type', 'brand_identity', 'topic_authority',
        'content_summary', 'ai_overview_summary', 'key_facts', 'unique_insights', 'supporting_evidence', 'statistics',
        'trusted_sources', 'reference_urls', 'related_entities', 'contextual_keywords', 'semantic_topics',
        'expert_author', 'citation_statements', 'content_freshness_date', 'last_verified_date', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'key_facts' => 'array', 'unique_insights' => 'array', 'supporting_evidence' => 'array', 'statistics' => 'array',
            'trusted_sources' => 'array', 'reference_urls' => 'array', 'related_entities' => 'array',
            'contextual_keywords' => 'array', 'semantic_topics' => 'array', 'citation_statements' => 'array',
            'content_freshness_date' => 'date', 'last_verified_date' => 'date', 'is_active' => 'boolean',
        ];
    }

    /** key => [label, schema.org type] */
    public const ENTITY_TYPES = [
        'person' => ['Person', 'Person'],
        'organization' => ['Organization', 'Organization'],
        'local_business' => ['Local business', 'LocalBusiness'],
        'brand' => ['Brand', 'Brand'],
        'product' => ['Product', 'Product'],
        'service' => ['Service', 'Service'],
        'software' => ['Software / app', 'SoftwareApplication'],
        'creative_work' => ['Article / creative work', 'CreativeWork'],
        'topic' => ['Topic / concept', 'Thing'],
    ];

    public const AUTHORITY = [
        'first_hand' => 'First-hand experience – I did / built / tested it',
        'expert' => 'Subject-matter expert',
        'professional' => 'Professional practitioner',
        'editorial' => 'Editorial – researched from sources',
        'curator' => 'Curator – summarises other sources',
    ];

    public static function entityOptions(): array
    {
        return array_map(fn ($t) => $t[0], self::ENTITY_TYPES);
    }

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }

    public static function wordCount(?string $text): int
    {
        $text = trim(strip_tags((string) $text));

        return $text === '' ? 0 : count(preg_split('/\s+/u', $text));
    }

    public function isStale(): bool
    {
        return $this->last_verified_date && $this->last_verified_date->lt(now()->subYear());
    }

    /** 0–100 completeness score + what is still missing. */
    public function health(): array
    {
        $checks = [
            'Primary topic' => filled($this->primary_topic),
            'Entity name & type' => filled($this->entity_name) && filled($this->entity_type),
            'AI overview summary' => filled($this->ai_overview_summary),
            '3+ key facts' => count($this->key_facts ?? []) >= 3,
            'Unique insight' => count($this->unique_insights ?? []) >= 1,
            'Evidence or statistics' => count($this->supporting_evidence ?? []) + count($this->statistics ?? []) >= 1,
            '2+ sources / references' => count($this->trusted_sources ?? []) + count($this->reference_urls ?? []) >= 2,
            'Expert author info' => filled($this->expert_author),
            'Verified within 12 months' => $this->last_verified_date && ! $this->isStale(),
        ];
        $issues = array_keys(array_filter($checks, fn ($ok) => ! $ok));

        return ['score' => (int) round(100 * (count($checks) - count($issues)) / count($checks)), 'issues' => $issues];
    }
}
