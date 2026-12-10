<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ActivityLogController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:activity-logs.view', only: ['index']),
            new Middleware('can:activity-logs.delete', only: ['purge']),
        ];
    }

    public function index(Request $request): View
    {
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'action' => ['nullable', Rule::in(array_keys(ActivityLog::ICONS))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $logs = ActivityLog::with('user:id,name')
            ->when($f['q'] ?? null, fn ($q, $t) => $q->where('description', 'like', '%'.addcslashes($t, '%_\\').'%'))
            ->when($f['user_id'] ?? null, fn ($q, $id) => $q->where('user_id', $id))
            ->when($f['action'] ?? null, fn ($q, $a) => $q->where(fn ($w) => $w->where('action', $a)->orWhere('action', 'like', $a.'.%')))
            ->when($f['from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($f['to'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.activity-logs.index', [
            'logs' => $logs, 'filters' => $f, 'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /** Remove entries older than N days. */
    public function purge(Request $request): RedirectResponse
    {
        $data = $request->validate(['days' => ['required', Rule::in([30, 60, 90, 180, 365])]]);
        $deleted = ActivityLog::where('created_at', '<', now()->subDays((int) $data['days']))->delete();
        ActivityLog::record('deleted.activity-logs', "Purged {$deleted} activity log entries older than {$data['days']} days");

        return back()->with('success', "{$deleted} old log entries removed.");
    }
}
