<?php

namespace App\Services;

use App\Models\SchemaEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Frontend side of Schema Markup: JSON-LD for the current URL from active, non-invalid entries. Site-wide entries
 * (WebSite, Person, Organization, ProfessionalService only) are printed everywhere; every other type only on its page.
 */
class SchemaManager
{
    private ?array $rows = null;

    private function rows(): array
    {
        if ($this->rows !== null) {
            return $this->rows;
        }
        try {
            return $this->rows = Cache::remember(SchemaEntry::CACHE_KEY, 3600, function () {
                $builder = app(SchemaBuilder::class);

                return SchemaEntry::query()->where('is_active', true)->where('validation_status', '!=', 'invalid')->orderBy('id')->get()
                    ->map(fn (SchemaEntry $e) => [
                        'site' => $e->placement === 'site',
                        'path' => mb_strtolower((string) $e->page_path),
                        'json' => $builder->toJson($builder->build($e)),
                    ])->all();
            });
        } catch (\Throwable) {
            return $this->rows = [];
        }
    }

    /** @return string[] JSON strings, one per <script type="application/ld+json"> */
    public function forRequest(Request $request): array
    {
        $path = mb_strtolower('/'.trim($request->path(), '/'));
        $out = [];
        foreach ($this->rows() as $r) {
            if ($r['site'] || $r['path'] === $path) {
                $out[] = $r['json'];
            }
        }

        return $out;
    }
}
