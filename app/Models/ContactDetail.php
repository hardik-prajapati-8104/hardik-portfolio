<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ContactDetail extends Model
{
    // Cache the identifier rather than the Eloquent object so stale serialized
    // models from a previous deployment cannot return as __PHP_Incomplete_Class.
    public const CACHE_KEY = 'site.contact_details.id.v1';

    protected $fillable = [
        'company_name', 'company_logo', 'email', 'alternative_email', 'phone', 'whatsapp',
        'address', 'google_maps_url', 'website_url', 'facebook_url', 'instagram_url',
        'linkedin_url', 'youtube_url', 'twitter_url', 'footer_description', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }

    /**
     * The active record used by the public site (footer, contact page).
     * Cached; the cache is flushed whenever the record changes.
     */
    public static function current(): ?self
    {
        $id = Cache::remember(
            self::CACHE_KEY,
            3600,
            fn () => static::where('is_active', true)->latest('id')->value('id'),
        );

        return $id === null ? null : static::find($id);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->company_logo ? Storage::disk('public')->url($this->company_logo) : null;
    }

    /** Social links as [label => [icon, url]] containing only filled-in ones. */
    public function socialLinks(): array
    {
        $map = [
            'Facebook' => ['bi-facebook', $this->facebook_url],
            'Instagram' => ['bi-instagram', $this->instagram_url],
            'LinkedIn' => ['bi-linkedin', $this->linkedin_url],
            'YouTube' => ['bi-youtube', $this->youtube_url],
            'Twitter / X' => ['bi-twitter-x', $this->twitter_url],
        ];

        return array_filter($map, fn ($v) => ! empty($v[1]));
    }
}
