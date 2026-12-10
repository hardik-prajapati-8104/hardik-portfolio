<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ConfigurationRequest;
use App\Models\ActivityLog;
use App\Models\Configuration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConfigurationController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:configurations.view', only: ['index', 'export']),
            new Middleware('can:configurations.create', only: ['create', 'store']),
            new Middleware('can:configurations.edit', only: ['edit', 'update']),
            new Middleware('can:configurations.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.configurations.index', [
            'configurations' => Configuration::orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.configurations.form', ['configuration' => new Configuration]);
    }

    public function store(ConfigurationRequest $request): RedirectResponse
    {
        $configuration = Configuration::create($request->validated());
        ActivityLog::record('created.configuration', "Created configuration \"{$configuration->key}\"", $configuration);

        return redirect()->route('admin.configurations.index')->with('success', 'Configuration added.');
    }

    public function edit(Configuration $configuration): View
    {
        return view('admin.configurations.form', ['configuration' => $configuration]);
    }

    public function update(ConfigurationRequest $request, Configuration $configuration): RedirectResponse
    {
        $configuration->update($request->validated());
        ActivityLog::record('updated.configuration', "Updated configuration \"{$configuration->key}\"", $configuration);

        return redirect()->route('admin.configurations.index')->with('success', 'Configuration updated.');
    }

    public function destroy(Configuration $configuration): RedirectResponse
    {
        Gate::authorize('delete', $configuration);

        $key = $configuration->key;
        $configuration->delete();
        ActivityLog::record('deleted.configuration', "Deleted configuration \"{$key}\"");

        return redirect()->route('admin.configurations.index')->with('success', "Configuration \"{$key}\" deleted.");
    }

    /** CSV that opens directly in Excel. */
    public function export(): StreamedResponse
    {
        ActivityLog::record('export.configuration', 'Exported configurations to CSV');

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads non-latin text correctly
            fputcsv($out, ['Sr', 'Name', 'Key', 'Value', 'Updated At']);
            foreach (Configuration::orderBy('id')->get() as $i => $c) {
                // leading = + - @ would be treated as a formula by Excel
                $value = preg_match('/^[=+\-@]/', (string) $c->value) ? "'".$c->value : $c->value;
                fputcsv($out, [$i + 1, $c->name, $c->key, $value, $c->updated_at?->format('Y-m-d H:i')]);
            }
            fclose($out);
        }, 'configurations-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
