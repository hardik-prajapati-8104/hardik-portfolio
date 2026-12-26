<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * News items managed from Admin → News. The description is sanitised when it is saved (App\Support\HtmlSanitizer).
 * Start / end date are the display window: News::live() only returns active items inside it.
 */
class News extends Model
{
    protected $table = 'news';

    protected $fillable = [
        'name', 'slug', 'image', 'image_alt', 'short_description', 'start_date', 'end_date', 'company_name', 'analyst_view',
        'description', 'meta_title', 'meta_description', 'keyword', 'ld_json', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'start_date' => 'date', 'end_date' => 'date'];
    }

    protected static function booted(): void
    {
        // The slug is generated once and then kept, so published URLs never change on rename.
        static::creating(function (News $news) {
            if (blank($news->slug)) {
                $news->slug = static::uniqueSlug((string) $news->name);
            }
        });
    }

    public function banners()
    {
        return $this->hasMany(Banner::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Active and inside its start / end date window. */
    public function scopeLive(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', $today))
            ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $today));
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($name), 150, '') ?: 'news';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }

    public function getImageAltTextAttribute(): string
    {
        return filled($this->image_alt) ? $this->image_alt : (string) $this->name;
    }

    /** JSON-LD ready to print inside <script type="application/ld+json"> (re-encoded so "</script>" can never break out). */
    public function getLdJsonSafeAttribute(): ?string
    {
        if (blank($this->ld_json)) {
            return null;
        }
        $decoded = json_decode($this->ld_json, true);

        return is_array($decoded) ? json_encode($decoded, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null;
    }
}
