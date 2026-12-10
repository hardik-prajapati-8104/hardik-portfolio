<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\SiteVisit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    private const VERSION_KEY = 'dashboard.version';

    /** Invalidate every cached dashboard figure (called when contacts change). */
    public static function bust(): void
    {
        Cache::forever(self::VERSION_KEY, (string) microtime(true));
    }

    private function key(string $name): string
    {
        return 'dashboard.'.Cache::get(self::VERSION_KEY, '0').'.'.$name;
    }

    /** The four headline cards with month-over-month trend. */
    public function stats(): array
    {
        return Cache::remember($this->key('stats'), 300, function () {
            $thisMonth = [now()->startOfMonth(), now()->endOfMonth()];
            $lastMonth = [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()];

            $contacts = fn (?string $status, array $range) => Contact::query()
                ->when($status, fn ($q) => $q->where('status', $status))
                ->whereBetween('created_at', $range)->count();

            $visits = fn (array $range) => SiteVisit::whereBetween('visited_on', [$range[0]->toDateString(), $range[1]->toDateString()])->count();

            return [
                'visitors' => $this->card(SiteVisit::count(), $visits($thisMonth), $visits($lastMonth)),
                'total' => $this->card(Contact::count(), $contacts(null, $thisMonth), $contacts(null, $lastMonth)),
                'pending' => $this->card(Contact::where('status', 'pending')->count(), $contacts('pending', $thisMonth), $contacts('pending', $lastMonth)),
                'completed' => $this->card(Contact::where('status', 'completed')->count(), $contacts('completed', $thisMonth), $contacts('completed', $lastMonth)),
            ];
        });
    }

    private function card(int $total, int $current, int $previous): array
    {
        $change = $previous === 0 ? ($current > 0 ? 100 : 0) : (int) round((($current - $previous) / $previous) * 100);

        return ['value' => $total, 'change' => $change, 'this_month' => $current];
    }

    /** Status breakdown for the "Contact Enquiries Overview" card. */
    public function overview(): array
    {
        return Cache::remember($this->key('overview'), 300, function () {
            $counts = Contact::select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c', 'status');
            $total = max(1, (int) $counts->sum());
            $rows = [];
            foreach (Contact::STATUSES as $key => $label) {
                $c = (int) ($counts[$key] ?? 0);
                $rows[] = ['key' => $key, 'label' => $label, 'count' => $c, 'percent' => round($c / $total * 100, 1)];
            }

            return ['total' => (int) $counts->sum(), 'rows' => $rows];
        });
    }

    /** Enquiries per month of a given year (12 values) + list of years that have data. */
    public function monthly(int $year): array
    {
        return Cache::remember($this->key("monthly.$year"), 300, function () use ($year) {
            $monthExpr = DB::connection()->getDriverName() === 'sqlite'
                ? "CAST(strftime('%m', created_at) AS INTEGER)"
                : 'MONTH(created_at)';

            $rows = Contact::selectRaw("$monthExpr as m, count(*) as total, sum(case when status = 'completed' then 1 else 0 end) as done")
                ->whereBetween('created_at', [Carbon::create($year)->startOfYear(), Carbon::create($year)->endOfYear()])
                ->groupBy('m')->get()->keyBy('m');

            $total = $done = [];
            for ($m = 1; $m <= 12; $m++) {
                $total[] = (int) ($rows[$m]->total ?? 0);
                $done[] = (int) ($rows[$m]->done ?? 0);
            }

            return [
                'year' => $year,
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'total' => $total,
                'completed' => $done,
                'sum' => array_sum($total),
            ];
        });
    }

    /** Distinct years that have enquiries (always includes the current one). */
    public function years(): array
    {
        return Cache::remember($this->key('years'), 300, function () {
            $yearExpr = DB::connection()->getDriverName() === 'sqlite' ? "CAST(strftime('%Y', created_at) AS INTEGER)" : 'YEAR(created_at)';
            $years = Contact::selectRaw("distinct $yearExpr as y")->pluck('y')->map(fn ($y) => (int) $y)->push((int) now()->year)->unique()->sortDesc()->values();

            return $years->take(5)->sort()->values()->all();
        });
    }
}
