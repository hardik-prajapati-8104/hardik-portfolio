<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Search Experience Optimization (SXO) plan + audit for one public page, managed in Admin → SXO Management.
 * Core Web Vitals are NOT typed in: they are measured in real visitors' browsers and summarised per page (75th percentile).
 */
class SxoPage extends Model
{
    public const CACHE_KEY = 'site.sxo_pages.v1';

    protected $fillable = [
        'page_name', 'page_path', 'page_experience_score', 'target_page_speed', 'cwv_target', 'mobile_status', 'desktop_status',
        'page_readability', 'content_readability_score', 'heading_structure', 'internal_links', 'related_links', 'cta_text',
        'cta_destination', 'primary_goal', 'secondary_goal', 'user_journey', 'image_alt_text', 'accessibility_notes',
        'breadcrumb_navigation', 'table_of_contents', 'lazy_loading', 'mobile_friendly_content', 'monitor_vitals', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'internal_links' => 'array', 'related_links' => 'array', 'image_alt_text' => 'array',
            'target_page_speed' => 'float',
            'breadcrumb_navigation' => 'boolean', 'table_of_contents' => 'boolean', 'lazy_loading' => 'boolean',
            'mobile_friendly_content' => 'boolean', 'monitor_vitals' => 'boolean', 'is_active' => 'boolean',
        ];
    }

    /** metric => [good limit, poor limit, unit, short name, full name] (Google's thresholds, judged at the 75th percentile) */
    public const VITALS = [
        'lcp' => [2500, 4000, 'ms', 'LCP', 'Largest Contentful Paint'],
        'inp' => [200, 500, 'ms', 'INP', 'Interaction to Next Paint'],
        'cls' => [0.1, 0.25, '', 'CLS', 'Cumulative Layout Shift'],
    ];

    public const CWV_TARGETS = [
        'good' => 'Pass all three (LCP, INP, CLS = Good)',
        'lcp_cls' => 'Pass LCP and CLS first',
        'gradual' => 'Improve gradually (no hard target)',
    ];

    public const STATUSES = ['not_started' => 'Not started', 'in_progress' => 'In progress', 'needs_review' => 'Needs review', 'optimized' => 'Optimized'];

    public const READABILITY = [
        'very_easy' => 'Very easy (score 90–100)', 'easy' => 'Easy (70–89)', 'standard' => 'Standard (50–69)',
        'difficult' => 'Difficult (30–49)', 'very_difficult' => 'Very difficult (0–29)',
    ];

    public const HEADINGS = [
        'unaudited' => 'Not audited yet', 'good' => 'Good – one H1, logical order', 'needs_work' => 'Needs work',
        'missing_h1' => 'Missing H1', 'multiple_h1' => 'Multiple H1 tags', 'skipped_levels' => 'Skipped heading levels',
    ];

    public const GOALS = [
        'contact_form' => 'Contact form submission', 'call' => 'Phone call', 'email' => 'Email enquiry', 'whatsapp' => 'WhatsApp chat',
        'quote_request' => 'Quote request', 'book_call' => 'Book a call / meeting', 'view_portfolio' => 'View portfolio / work',
        'download_resume' => 'Download resume', 'newsletter' => 'Newsletter sign-up', 'purchase' => 'Purchase', 'read_more' => 'Read more content',
    ];

    public const TOGGLES = [
        'breadcrumb_navigation' => 'Breadcrumb navigation', 'table_of_contents' => 'Table of contents',
        'lazy_loading' => 'Lazy loading (images below the fold)', 'mobile_friendly_content' => 'Mobile-friendly content',
    ];

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }

    public static function rate(string $metric, ?float $p75): ?string
    {
        if ($p75 === null || ! isset(self::VITALS[$metric])) {
            return null;
        }
        [$good, $poor] = self::VITALS[$metric];

        return $p75 <= $good ? 'good' : ($p75 <= $poor ? 'ni' : 'poor');
    }

    public static function percentile(array $values, float $p = 0.75): ?float
    {
        if (! $values) {
            return null;
        }
        sort($values);
        $i = (int) ceil($p * count($values)) - 1;

        return (float) $values[max(0, min(count($values) - 1, $i))];
    }

    /** 0–100 completeness / quality score from the plan and audit fields (not from Core Web Vitals). */
    public function health(): array
    {
        $checks = [
            'Page experience score ≥ 90' => ($this->page_experience_score ?? 0) >= 90,
            'Target page speed ≤ 2.5 s' => $this->target_page_speed !== null && $this->target_page_speed <= 2.5,
            'Core Web Vitals target set' => filled($this->cwv_target),
            'Mobile optimized' => $this->mobile_status === 'optimized',
            'Desktop optimized' => $this->desktop_status === 'optimized',
            'Readability score ≥ 60' => ($this->content_readability_score ?? 0) >= 60,
            'Heading structure good' => $this->heading_structure === 'good',
            '3+ internal links' => count($this->internal_links ?? []) >= 3,
            'Call to action (text + destination)' => filled($this->cta_text) && filled($this->cta_destination),
            'Primary conversion goal' => filled($this->primary_goal),
            'User journey described' => filled($this->user_journey),
            'Image alt text planned' => count($this->image_alt_text ?? []) >= 1,
            'Accessibility notes' => filled($this->accessibility_notes),
        ];
        $issues = array_keys(array_filter($checks, fn ($ok) => ! $ok));

        return ['score' => (int) round(100 * (count($checks) - count($issues)) / count($checks)), 'issues' => $issues];
    }
}
