<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RedirectRequest;
use App\Models\ActivityLog;
use App\Models\SeoRedirect;
use App\Models\SeoRedirectLog;
use App\Services\RedirectGuard;
use App\Services\Redirector;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RedirectController extends Controller implements HasMiddleware
{
    private const CSV_COLUMNS = ['redirect_name', 'source_url', 'destination_url', 'redirect_type', 'redirect_status', 'is_enabled', 'match_type', 'preserve_query', 'case_sensitive', 'notes', 'expires_at'];
    private const IMPORT_LIMIT = 1000;

    public static function middleware(): array
    {
        return [
            new Middleware('can:redirects.view', only: ['index', 'export']),
            new Middleware('can:redirects.create', only: ['create', 'store', 'import']),
            new Middleware('can:redirects.edit', only: ['edit', 'update', 'check']),
            new Middleware('can:redirects.delete', only: ['destroy', 'clearLog']),
        ];
    }

    public function index(): View
    {
        $rows = SeoRedirect::query()->latest('id')->get();

        try {
            $broken = SeoRedirectLog::query()->whereNull('redirect_id')->where('status_code', 404)->where('created_at', '>=', now()->subDays(30))
                ->selectRaw('requested_path, count(*) as total, max(created_at) as last_seen')->groupBy('requested_path')->orderByDesc('total')->limit(10)->get();
            $recent = SeoRedirectLog::query()->whereNotNull('redirect_id')->with('redirect:id,redirect_name')->latest('created_at')->limit(10)->get();
        } catch (\Throwable) {
            $broken = $recent = collect();
        }

        return view('admin.redirects.index', [
            'rows' => $rows,
            'issues' => RedirectGuard::audit(),
            'broken' => $broken,
            'recent' => $recent,
            'stats' => [
                'total' => $rows->count(),
                'live' => $rows->filter->isLive()->count(),
                'hits' => (int) $rows->sum('hits'),
                'expired' => $rows->filter(fn (SeoRedirect $r) => $r->state() === 'expired')->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $source = (string) $request->query('source', '');
        $source = preg_match('#^/[A-Za-z0-9\-_./%~]{0,290}$#', $source) ? $source : null;

        return view('admin.redirects.form', ['redirect' => new SeoRedirect([
            'redirect_type' => 301, 'redirect_status' => 'active', 'is_enabled' => true, 'match_type' => 'exact',
            'preserve_query' => true, 'case_sensitive' => false, 'source_url' => $source,
        ])]);
    }

    public function store(RedirectRequest $request): RedirectResponse
    {
        $r = SeoRedirect::create($request->validated());
        ActivityLog::record('created.redirect', "Created redirect {$r->source_url} → {$r->destination_url} ({$r->redirect_type})", $r);

        return redirect()->route('admin.redirects.index')->with('success', 'Redirect saved.');
    }

    public function edit(SeoRedirect $seoRedirect): View
    {
        return view('admin.redirects.form', ['redirect' => $seoRedirect]);
    }

    public function update(RedirectRequest $request, SeoRedirect $seoRedirect): RedirectResponse
    {
        $seoRedirect->update($request->validated());
        ActivityLog::record('updated.redirect', "Updated redirect {$seoRedirect->source_url} → {$seoRedirect->destination_url}", $seoRedirect);

        return redirect()->route('admin.redirects.index')->with('success', 'Redirect updated.');
    }

    public function destroy(SeoRedirect $seoRedirect): RedirectResponse
    {
        $label = "{$seoRedirect->source_url} → {$seoRedirect->destination_url}";
        $seoRedirect->delete();
        ActivityLog::record('deleted.redirect', "Deleted redirect {$label}");

        return redirect()->route('admin.redirects.index')->with('success', 'Redirect deleted.');
    }

    /** Validates the unsaved form (loops, chains, unsafe URLs) and optionally tests a URL against it. */
    public function check(RedirectRequest $request): JsonResponse
    {
        $d = $request->validated();
        $rule = ['id' => 0, 'name' => $d['redirect_name'], 'source' => $d['source_url'], 'dest' => $d['destination_url'], 'type' => $d['redirect_type'],
            'match' => $d['match_type'], 'preserve' => (bool) $d['preserve_query'], 'cs' => (bool) $d['case_sensitive'], 'exp' => $d['expires_at'] ?? null];

        $out = ['ok' => true, 'warnings' => [], 'test' => null];
        $probe = trim((string) $request->input('test_url'));
        if ($probe !== '') {
            [$p, $q] = array_pad(explode('?', preg_replace('/#.*$/', '', $probe), 2), 2, null);
            $p = preg_replace('#^https?://[^/]+#i', '', $p);
            $path = Redirector::normalizePath($p);
            $caps = Redirector::matches($rule, $path);
            $out['test'] = ['path' => $path, 'matched' => $caps !== null, 'target' => $caps !== null ? Redirector::target($rule, $caps, $q) : null];
        }
        $state = (new SeoRedirect(['redirect_status' => $d['redirect_status'], 'is_enabled' => $d['is_enabled'], 'expires_at' => $d['expires_at'] ?? null]))->state();
        if ($state !== 'live') {
            $out['warnings'][] = "This redirect is not live yet (state: {$state}).";
        }
        if (in_array((int) $d['redirect_type'], [301, 308], true)) {
            $out['warnings'][] = 'Permanent redirects are cached by browsers and search engines. If you are unsure, test with a 302 first.';
        }

        return response()->json($out);
    }

    public function export(Request $request): StreamedResponse
    {
        $template = $request->boolean('template');
        ActivityLog::record('export.redirect', $template ? 'Downloaded the redirect CSV template' : 'Exported redirects to CSV');

        return response()->streamDownload(function () use ($template) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $template ? self::CSV_COLUMNS : [...self::CSV_COLUMNS, 'hits', 'last_accessed_at']);
            $safe = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;   // spreadsheet formula injection

            if ($template) {
                fputcsv($out, ['Old about page', '/old-about', '/about', 301, 'active', 1, 'exact', 1, 0, '', '']);
                fputcsv($out, ['Old blog posts', '/old-blog/*', '/blog/$1', 301, 'active', 1, 'wildcard', 1, 0, 'Wildcard keeps the rest of the URL', '']);
            } else {
                SeoRedirect::query()->orderBy('id')->chunk(500, function ($rows) use ($out, $safe) {
                    foreach ($rows as $r) {
                        fputcsv($out, array_map($safe, [
                            $r->redirect_name, $r->source_url, $r->destination_url, $r->redirect_type, $r->redirect_status, (int) $r->is_enabled, $r->match_type,
                            (int) $r->preserve_query, (int) $r->case_sensitive, $r->notes, $r->expires_at?->format('Y-m-d'), $r->hits, $r->last_accessed_at?->format('Y-m-d H:i:s'),
                        ]));
                    }
                });
            }
            fclose($out);
        }, 'redirects-'.($template ? 'template' : now()->format('Y-m-d_His')).'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['csv' => ['required', 'file', 'mimes:csv,txt', 'max:2048'], 'dry_run' => ['nullable', 'boolean']], [], ['csv' => 'CSV file']);
        $dry = $request->boolean('dry_run');

        $fh = fopen($request->file('csv')->getRealPath(), 'r');
        $first = fgets($fh);
        $delim = ($first !== false && substr_count($first, ';') > substr_count($first, ',')) ? ';' : ',';
        rewind($fh);
        $head = fgetcsv($fh, 0, $delim);
        if (! $head) {
            fclose($fh);

            return back()->withErrors(['csv' => 'The file is empty.']);
        }
        $alias = ['name' => 'redirect_name', 'source' => 'source_url', 'destination' => 'destination_url', 'dest' => 'destination_url', 'type' => 'redirect_type',
            'status' => 'redirect_status', 'enabled' => 'is_enabled', 'match' => 'match_type', 'expiry' => 'expires_at', 'expiry_date' => 'expires_at'];
        $cols = array_map(function ($h) use ($alias) {
            $h = strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h)));
            $h = str_replace([' ', '-'], '_', $h);

            return $alias[$h] ?? $h;
        }, $head);
        if (! in_array('source_url', $cols, true) || ! in_array('destination_url', $cols, true)) {
            fclose($fh);

            return back()->withErrors(['csv' => 'The first row must be a header containing at least source_url and destination_url. Download the template for an example.']);
        }

        $ok = $bad = $line = 0;
        $errors = [];
        while (($row = fgetcsv($fh, 0, $delim)) !== false) {
            $line++;
            if ($row === [null] || ! array_filter($row, fn ($c) => $c !== null && trim((string) $c) !== '')) {
                continue;
            }
            if ($ok + $bad >= self::IMPORT_LIMIT) {
                $errors[] = 'Stopped after '.self::IMPORT_LIMIT.' rows – split larger files.';
                break;
            }
            $raw = [];
            foreach ($cols as $i => $c) {
                $v = $row[$i] ?? null;
                $raw[$c] = is_string($v) ? preg_replace("/^'(?=[=+\\-@])/", '', $v) : $v;
            }
            $data = RedirectGuard::normalizeInput($raw);
            $data['redirect_name'] ??= $data['source_url'];
            $v = RedirectGuard::validate($data);
            if ($v->fails()) {
                $bad++;
                if (count($errors) < 12) {
                    $errors[] = 'Row '.($line + 1).': '.$v->errors()->first();
                }
                continue;
            }
            if (! $dry) {
                try {
                    SeoRedirect::create(collect($data)->only((new SeoRedirect)->getFillable())->all());
                } catch (\Throwable) {
                    $bad++;
                    $errors[] = 'Row '.($line + 1).': could not be saved.';
                    continue;
                }
            }
            $ok++;
        }
        fclose($fh);

        if (! $dry) {
            ActivityLog::record('import.redirect', "Imported {$ok} redirects from CSV ({$bad} skipped)");
        }
        $msg = $dry ? "Dry run: {$ok} row(s) are valid, {$bad} have problems. Nothing was saved." : "Imported {$ok} redirect(s), skipped {$bad}.";

        return redirect()->route('admin.redirects.index')->with($bad && ! $ok ? 'error' : 'success', $msg)->with('import_errors', $errors);
    }

    public function clearLog(): RedirectResponse
    {
        SeoRedirectLog::query()->delete();
        ActivityLog::record('cleared.redirect-log', 'Cleared the redirect and broken-link log');

        return redirect()->route('admin.redirects.index')->with('success', 'Log cleared.');
    }
}
