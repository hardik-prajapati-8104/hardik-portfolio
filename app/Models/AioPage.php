<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Artificial Intelligence Optimization (AIO) content for one public page, managed in Admin → AIO Management:
 * AI-friendly structure and machine-readable information. App\Services\AioManager prints schema.org JSON-LD and
 * App\Http\Controllers\LlmsController serves /llms.txt. Neither is a guarantee that any AI system will use the page.
 */
class AioPage extends Model
{
    public const CACHE_KEY = 'site.aio_pages.v1';

    protected $fillable = [
        'page_name', 'page_path', 'ai_content_title', 'ai_content_summary', 'ai_overview_description', 'primary_ai_topic',
        'ai_context_keywords', 'entity_description', 'entity_relationships', 'knowledge_graph_entities',
        'content_classification', 'content_category', 'ai_friendly_intro', 'key_takeaways', 'important_facts',
        'ai_content_instructions', 'source_attribution', 'content_update_frequency', 'machine_readable_summary', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'ai_context_keywords' => 'array', 'entity_relationships' => 'array', 'knowledge_graph_entities' => 'array',
            'key_takeaways' => 'array', 'important_facts' => 'array', 'source_attribution' => 'array', 'is_active' => 'boolean',
        ];
    }

    public const CLASSIFICATIONS = [
        'educational' => 'Educational', 'informational' => 'Informational', 'commercial' => 'Commercial', 'technical' => 'Technical',
        'professional' => 'Professional', 'tutorial' => 'Tutorial', 'portfolio' => 'Portfolio', 'service_description' => 'Service Description',
    ];

    public const CATEGORIES = [
        'web_development' => 'Web Development', 'web_design' => 'Web Design / UI-UX', 'seo_marketing' => 'SEO & Digital Marketing',
        'ecommerce' => 'E-commerce', 'software' => 'Software & Apps', 'technology' => 'Technology', 'business' => 'Business & Consulting',
        'education' => 'Education & Training', 'portfolio' => 'Portfolio & Case Studies', 'about' => 'About / Company', 'general' => 'General',
    ];

    public const FREQUENCIES = [
        'daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'yearly' => 'Yearly', 'rarely' => 'Rarely / static',
    ];

    /** key => [label, schema.org type] */
    public const ENTITY_TYPES = [
        'person' => ['Person', 'Person'], 'organization' => ['Organization', 'Organization'], 'place' => ['Place', 'Place'],
        'product' => ['Product', 'Product'], 'service' => ['Service', 'Service'], 'brand' => ['Brand', 'Brand'],
        'event' => ['Event', 'Event'], 'software' => ['Software / app', 'SoftwareApplication'],
        'work' => ['Article / creative work', 'CreativeWork'], 'concept' => ['Concept / topic', 'Thing'],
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

    public function health(): array
    {
        $checks = [
            'AI content title' => filled($this->ai_content_title),
            'AI content summary' => filled($this->ai_content_summary),
            'Primary AI topic' => filled($this->primary_ai_topic),
            '3+ context keywords' => count($this->ai_context_keywords ?? []) >= 3,
            'Classification & category' => filled($this->content_classification) && filled($this->content_category),
            '3+ key takeaways' => count($this->key_takeaways ?? []) >= 3,
            '3+ important facts' => count($this->important_facts ?? []) >= 3,
            'Entity description' => filled($this->entity_description),
            'Knowledge graph entity' => count($this->knowledge_graph_entities ?? []) >= 1,
            'Source attribution' => count($this->source_attribution ?? []) >= 1,
            'Machine readable summary' => filled($this->machine_readable_summary),
        ];
        $issues = array_keys(array_filter($checks, fn ($ok) => ! $ok));

        return ['score' => (int) round(100 * (count($checks) - count($issues)) / count($checks)), 'issues' => $issues];
    }
}
