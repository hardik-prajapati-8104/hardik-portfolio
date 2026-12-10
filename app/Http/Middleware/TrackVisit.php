<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Counts unique visitors of the public website (one row per visitor per day).
 * Only the visitor's hashed IP + user-agent is stored - never the raw IP.
 */
class TrackVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && ! $request->ajax() && ! $this->isBot($request)) {
            $hash = hash('sha256', $request->ip().'|'.$request->userAgent().'|'.config('app.key'));

            SiteVisit::query()->insertOrIgnore([
                'visitor_hash' => $hash,
                'visited_on' => now()->toDateString(),
                'path' => mb_substr('/'.ltrim($request->path(), '/'), 0, 255),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $next($request);
    }

    private function isBot(Request $request): bool
    {
        return (bool) preg_match('/bot|crawl|spider|slurp|curl|wget|monitor/i', (string) $request->userAgent());
    }
}
