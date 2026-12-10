<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Contact;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class DashboardController extends Controller implements HasMiddleware
{
    public function __construct(private DashboardService $dashboard) {}

    public static function middleware(): array
    {
        return [new Middleware('can:dashboard.view')];
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $years = $this->dashboard->years();
        $year = (int) now()->year;

        return view('admin.dashboard.index', [
            'stats' => $this->dashboard->stats(),
            'overview' => $this->dashboard->overview(),
            'years' => $years,
            'year' => $year,
            'monthly' => $this->dashboard->monthly($year),
            // eager loading keeps these lists at one query each
            'recentContacts' => $user->can('contacts.view')
                ? Contact::latest()->limit(8)->get(['id', 'name', 'email', 'subject', 'status', 'created_at'])
                : collect(),
            'activities' => ActivityLog::with('user:id,name')->latest()->limit(8)->get(),
            'notifications' => $user->notifications()->latest()->limit(5)->get(),
        ]);
    }

    public function chart(Request $request): JsonResponse
    {
        $year = (int) $request->integer('year', now()->year);
        abort_unless($year >= 2000 && $year <= (int) now()->year + 1, 422, 'Invalid year.');

        return response()->json($this->dashboard->monthly($year));
    }
}
