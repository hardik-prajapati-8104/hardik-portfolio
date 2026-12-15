<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SchemaEntryRequest;
use App\Http\Requests\Admin\SchemaPreviewRequest;
use App\Models\ActivityLog;
use App\Models\SchemaEntry;
use App\Models\SeoPage;
use App\Services\SchemaBuilder;
use App\Services\SchemaValidator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class SchemaController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:schema.view', only: ['index']),
            new Middleware('can:schema.create', only: ['create', 'store']),
            new Middleware('can:schema.edit', only: ['edit', 'update', 'revalidate', 'preview']),
            new Middleware('can:schema.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        $entries = SchemaEntry::query()->orderBy('schema_type')->orderBy('page_path')->get();

        return view('admin.schema.index', [
            'entries' => $entries,
            'stats' => [
                'total' => $entries->count(),
                'active' => $entries->where('is_active', true)->count(),
                'valid' => $entries->whereIn('validation_status', ['valid', 'warnings'])->count(),
                'invalid' => $entries->where('validation_status', 'invalid')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.schema.form', $this->formData(new SchemaEntry(['placement' => 'page', 'schema_type' => 'WebPage', 'is_active' => true])));
    }

    public function store(SchemaEntryRequest $request): RedirectResponse
    {
        $entry = SchemaEntry::create($request->validated());
        ActivityLog::record('created.schema', "Created {$entry->schema_type} schema “{$entry->schema_name}”", $entry);

        return redirect()->route('admin.schema.index')->with('success', 'Schema saved ('.SchemaEntry::STATUSES[$entry->validation_status].').');
    }

    public function edit(SchemaEntry $schemaEntry): View
    {
        return view('admin.schema.form', $this->formData($schemaEntry));
    }

    public function update(SchemaEntryRequest $request, SchemaEntry $schemaEntry): RedirectResponse
    {
        $schemaEntry->update($request->validated());
        ActivityLog::record('updated.schema', "Updated {$schemaEntry->schema_type} schema “{$schemaEntry->schema_name}”", $schemaEntry);

        return redirect()->route('admin.schema.index')->with('success', 'Schema updated ('.SchemaEntry::STATUSES[$schemaEntry->validation_status].').');
    }

    public function destroy(SchemaEntry $schemaEntry): RedirectResponse
    {
        $label = "{$schemaEntry->schema_type} “{$schemaEntry->schema_name}”";
        $schemaEntry->delete();
        ActivityLog::record('deleted.schema', "Deleted schema {$label}");

        return redirect()->route('admin.schema.index')->with('success', 'Schema deleted.');
    }

    /** Re-run validation on every entry (e.g. after changing pages or the site URL). */
    public function revalidate(): RedirectResponse
    {
        $n = 0;
        SchemaEntry::query()->each(function (SchemaEntry $e) use (&$n) {
            $e->save();
            $n++;
        });

        return redirect()->route('admin.schema.index')->with('success', "Validated {$n} schema ".($n === 1 ? 'entry' : 'entries').'.');
    }

    /** Live preview + validation of the (possibly unsaved) form. */
    public function preview(SchemaPreviewRequest $request, SchemaBuilder $builder, SchemaValidator $validator): JsonResponse
    {
        $entry = new SchemaEntry($request->only(SchemaEntry::FIELDS));
        $r = $validator->check($entry);

        return response()->json([
            'json' => $builder->toJson($r['node'], true),
            'status' => $r['status'],
            'label' => SchemaEntry::STATUSES[$r['status']],
            'errors' => $r['errors'], 'warnings' => $r['warnings'], 'notes' => $r['notes'],
        ]);
    }

    private function formData(SchemaEntry $entry): array
    {
        return [
            'entry' => $entry,
            'knownPages' => SeoPage::knownPages(),
            'builtJson' => $entry->exists ? app(SchemaBuilder::class)->toJson(app(SchemaBuilder::class)->build($entry), true) : null,
        ];
    }
}
