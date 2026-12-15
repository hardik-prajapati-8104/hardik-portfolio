<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Answer Engine Optimization (AEO) content for one public page, managed in Admin → AEO Management.
 * App\Services\AeoManager turns the row into JSON-LD (FAQPage, HowTo, WebPage) printed in the page <head>.
 */
class AeoPage extends Model
{
    public const CACHE_KEY = 'site.aeo_pages.v1';

    protected $fillable = [
        'page_name', 'page_path', 'primary_question', 'secondary_questions', 'direct_answer', 'short_answer',
        'detailed_answer', 'faqs', 'question_intent', 'answer_format', 'featured_snippet_target',
        'voice_search_query', 'conversational_keywords', 'people_also_ask', 'how_to', 'answer_summary',
        'answer_source', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'secondary_questions' => 'array',
            'faqs' => 'array',
            'conversational_keywords' => 'array',
            'people_also_ask' => 'array',
            'how_to' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public const INTENTS = [
        'informational' => 'Informational – wants to learn something',
        'definition' => 'Definition – "what is …?"',
        'how_to' => 'How-to – wants step-by-step help',
        'comparison' => 'Comparison – "X vs Y", "best …"',
        'commercial' => 'Commercial – researching before buying',
        'transactional' => 'Transactional – ready to buy / hire',
        'navigational' => 'Navigational – looking for a specific site/page',
        'local' => 'Local – "near me", city based',
    ];

    public const FORMATS = [
        'paragraph' => 'Paragraph',
        'numbered_list' => 'Numbered List',
        'bullet_list' => 'Bullet List',
        'table' => 'Table',
        'definition' => 'Definition',
        'faq' => 'FAQ',
        'step_by_step' => 'Step-by-Step Guide',
    ];

    public const SNIPPETS = [
        'paragraph' => 'Paragraph snippet',
        'list' => 'List snippet',
        'table' => 'Table snippet',
        'video' => 'Video snippet',
        'none' => 'No specific target',
    ];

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

    /** 0–100 completeness score + the list of things still missing (for the list screen). */
    public function health(): array
    {
        $dw = self::wordCount($this->direct_answer);
        $checks = [
            'Primary question' => filled($this->primary_question) && str_ends_with(trim((string) $this->primary_question), '?'),
            'Direct answer (40–60 words)' => $dw >= 40 && $dw <= 60,
            'Short answer' => filled($this->short_answer),
            'Answer format' => filled($this->answer_format),
            'At least 3 FAQs' => count($this->faqs ?? []) >= 3,
            'Answer source' => filled($this->answer_source),
        ];
        $issues = array_keys(array_filter($checks, fn ($ok) => ! $ok));

        return ['score' => (int) round(100 * (count($checks) - count($issues)) / count($checks)), 'issues' => $issues];
    }
}
