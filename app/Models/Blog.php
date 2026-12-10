<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Blog posts managed from Admin → Blogs.
 *
 * Show them on the website with:  Blog::published()->latest()->get()
 * The description is sanitised when it is saved (see App\Support\HtmlSanitizer).
 */
class Blog extends Model
{
    protected $fillable = [
        'name', 'slug', 'image', 'short_description', 'analyst_view', 'description',
        'meta_title', 'meta_description', 'keyword', 'ld_json', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        // The slug is generated once and then kept, so published URLs never change on rename.
        static::creating(function (Blog $blog) {
            if (blank($blog->slug)) {
                $blog->slug = static::uniqueSlug((string) $blog->name);
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($name), 150, '') ?: 'blog';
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

    /** JSON-LD ready to print inside <script type="application/ld+json"> (re-encoded so "</script>" can never break out). */
    public function getLdJsonSafeAttribute(): ?string
    {
        if (blank($this->ld_json)) {
            return null;
        }
        $decoded = json_decode($this->ld_json, true);

        return $decoded === null ? null : json_encode($decoded, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
