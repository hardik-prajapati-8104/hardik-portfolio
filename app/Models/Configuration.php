<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Key / value site settings managed from Admin → Configuration.
 *
 * Read a value anywhere in the app:  Configuration::get('CONTACT_EMAIL', 'fallback@example.com')
 */
class Configuration extends Model
{
    public const CACHE_KEY = 'site.configurations';

    protected $fillable = ['name', 'key', 'value'];

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }

    /**
     * All settings as ['KEY' => 'value'], cached until a row changes.
     *
     * @return array<string, string|null>
     */
    public static function allKeyed(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = static::allKeyed();

        return array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== '' ? $all[$key] : $default;
    }
}
