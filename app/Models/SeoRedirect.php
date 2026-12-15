<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** One managed redirect (Admin → Redirect Management). Applied by App\Http\Middleware\HandleRedirects. */
class SeoRedirect extends Model
{
    protected $table = 'seo_redirects';

    public const CACHE_KEY = 'site.seo_redirects.v1';

    public const TYPES = [
        301 => '301 – Permanent Redirect',
        302 => '302 – Temporary Redirect',
        307 => '307 – Temporary Redirect',
        308 => '308 – Permanent Redirect',
    ];

    public const STATUSES = ['active' => 'Active', 'draft' => 'Draft', 'archived' => 'Archived'];

    public const MATCH_TYPES = [
        'exact' => 'Exact URL',
        'wildcard' => 'Wildcard (*)',
        'regex' => 'Regular expression',
    ];

    protected $fillable = [
        'redirect_name', 'source_url', 'destination_url', 'redirect_type', 'redirect_status', 'is_enabled', 'match_type',
        'preserve_query', 'case_sensitive', 'notes', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'redirect_type' => 'integer', 'is_enabled' => 'boolean', 'preserve_query' => 'boolean', 'case_sensitive' => 'boolean',
            'expires_at' => 'date', 'last_accessed_at' => 'datetime', 'hits' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }

    public function logs()
    {
        return $this->hasMany(SeoRedirectLog::class, 'redirect_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->endOfDay()->isPast();
    }

    public function isLive(): bool
    {
        return $this->is_enabled && $this->redirect_status === 'active' && ! $this->isExpired();
    }

    /** live | expired | disabled | draft | archived */
    public function state(): string
    {
        return match (true) {
            $this->redirect_status === 'archived' => 'archived',
            $this->redirect_status === 'draft' => 'draft',
            ! $this->is_enabled => 'disabled',
            $this->isExpired() => 'expired',
            default => 'live',
        };
    }

    /** The plain array the matcher works with. */
    public function toRule(): array
    {
        return [
            'id' => $this->id, 'name' => $this->redirect_name, 'source' => $this->source_url, 'dest' => $this->destination_url,
            'type' => $this->redirect_type, 'match' => $this->match_type, 'preserve' => (bool) $this->preserve_query,
            'cs' => (bool) $this->case_sensitive, 'exp' => $this->expires_at?->format('Y-m-d'),
        ];
    }
}
