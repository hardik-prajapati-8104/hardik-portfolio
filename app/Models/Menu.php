<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class Menu extends Model
{
    public const CACHE_KEY = 'admin.menu.tree';

    protected $fillable = [
        'parent_id', 'name', 'icon', 'route_name', 'url', 'permission',
        'target', 'sort_order', 'is_heading', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_heading' => 'boolean', 'is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('id');
    }

    /** Resolve the final link: named route first, then raw URL, else "#". */
    public function resolveHref(): string
    {
        if ($this->route_name && Route::has($this->route_name)) {
            try {
                return route($this->route_name, [], false); // relative: the tree is cached, so no host baked in
            } catch (\Throwable) {
                // route requires parameters - fall through
            }
        }

        if ($this->url) {
            if (preg_match('#^(https?:)?//#i', $this->url) || str_starts_with($this->url, '#')) {
                return $this->url;
            }

            return '/'.ltrim($this->url, '/');
        }

        return '#';
    }

    /** Pattern used to decide whether the current request belongs to this item. */
    public function activePatterns(): array
    {
        $patterns = [];
        if ($this->route_name) {
            // admin.contacts.index -> admin.contacts.*   (but dashboard stays exact)
            $base = Str::beforeLast($this->route_name, '.');
            $patterns[] = ($base === 'admin' || $base === $this->route_name) ? $this->route_name : $base.'.*';
        }

        return $patterns;
    }
}
