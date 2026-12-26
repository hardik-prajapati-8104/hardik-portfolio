<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Banners managed from Admin → Banners.
 *
 * Show them on a page with:   @include('frontend.elements.banners', ['type' => 'home'])
 * or in code:                 Banner::active()->forType('home')->get()
 */
class Banner extends Model
{
    public const TYPES = ['home' => 'Home', 'about' => 'About', 'services' => 'Services', 'work' => 'Work', 'blog' => 'Blog', 'contact' => 'Contact'];

    public const EVENTS = ['click_button' => 'Click Button', 'click_image' => 'Click Image', 'register' => 'Redirect to Register Page'];

    protected $fillable = [
        'name', 'image', 'sort_order', 'type', 'is_active', 'is_news', 'news_id', 'event_action', 'link_url', 'is_animate', 'animate_name',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_news' => 'boolean', 'is_animate' => 'boolean', 'sort_order' => 'integer'];
    }

    public function news()
    {
        return $this->belongsTo(News::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeForType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }

    /** Where a click on the banner goes: the selected news, or the link URL (null when there is nothing to open). */
    public function getHrefAttribute(): ?string
    {
        if ($this->is_news) {
            $news = $this->news;

            return ($news && $news->is_active) ? route('news.show', $news->slug) : null;
        }
        $link = trim((string) $this->link_url);
        if ($link === '') {
            return $this->event_action === 'register' ? url('/contact') : null;
        }

        return str_starts_with($link, '/') ? url($link) : $link;
    }
}
