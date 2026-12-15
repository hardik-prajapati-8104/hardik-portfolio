<?php

namespace App\Models;

use App\Services\SchemaValidator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * One JSON-LD block managed in Admin → Schema Markup. App\Services\SchemaBuilder turns the row into JSON-LD and
 * App\Services\SchemaValidator checks it on every save (valid / warnings / invalid). Valid markup is NOT a guarantee of a
 * rich result: Google restricts eligibility for several types.
 */
class SchemaEntry extends Model
{
    public const CACHE_KEY = 'site.schema_entries.v1';

    /** type => [purpose, may be placed site-wide] */
    public const TYPES = [
        'Person' => ['Developer identity', true],
        'ProfilePage' => ['Personal profile', false],
        'WebSite' => ['Website information', true],
        'WebPage' => ['Individual page', false],
        'ProfessionalService' => ['Professional services', true],
        'Organization' => ['Business identity', true],
        'Service' => ['Service descriptions', false],
        'CreativeWork' => ['Portfolio projects', false],
        'Article' => ['Blog articles', false],
        'BreadcrumbList' => ['Navigation structure', false],
        'FAQPage' => ['Eligible FAQ content', false],
        'HowTo' => ['Instructional content', false],
        'ImageObject' => ['Image information', false],
        'VideoObject' => ['Video information', false],
    ];

    public const STATUSES = ['valid' => 'Valid', 'warnings' => 'Valid with warnings', 'invalid' => 'Invalid', 'pending' => 'Not validated'];

    public const FIELDS = [
        'schema_name', 'schema_type', 'placement', 'page_path', 'schema_description', 'schema_url', 'schema_id', 'author_name',
        'publisher_name', 'image_url', 'date_published', 'date_modified', 'same_as', 'faq_items', 'howto_steps',
        'breadcrumb_items', 'additional_properties', 'custom_jsonld', 'custom_only', 'is_active',
    ];

    protected $fillable = self::FIELDS;

    protected function casts(): array
    {
        return [
            'same_as' => 'array', 'faq_items' => 'array', 'howto_steps' => 'array', 'breadcrumb_items' => 'array',
            'additional_properties' => 'array', 'validation_messages' => 'array',
            'date_published' => 'date', 'date_modified' => 'date', 'validated_at' => 'datetime',
            'custom_only' => 'boolean', 'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Validate on every save so the stored status can never be stale.
        static::saving(function (self $m) {
            $r = app(SchemaValidator::class)->check($m);
            $m->validation_status = $r['status'];
            $m->validation_messages = ['errors' => $r['errors'], 'warnings' => $r['warnings'], 'notes' => $r['notes']];
            $m->validated_at = now();
            if ($m->placement === 'site') {
                $m->page_path = null;
            }
        });
        $flush = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }
}
