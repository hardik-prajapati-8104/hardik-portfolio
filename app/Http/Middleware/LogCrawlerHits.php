<?php

namespace App\Http\Middleware;

use App\Models\CrawlerHit;
use App\Models\LlmoSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Records visits by self-declared search / AI crawlers (user agent only – no IP is stored). Runs after the response is
 * sent and can never break a page. The user agent can be faked, so treat the numbers as indicative.
 */
class LogCrawlerHits
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            if (! $request->isMethod('GET') || ! $request->userAgent() || str_starts_with($request->path(), 'admin')) {
                return;
            }
            if (preg_match('#^(public|storage|build|assets)/#', $request->path())) {
                return;
            }
            if (empty(LlmoSetting::settings()['monitor_crawlers'])) {
                return;
            }
            $bot = LlmoSetting::detectBot($request->userAgent());
            if (! $bot) {
                return;
            }
            CrawlerHit::create(['bot' => $bot[0], 'path' => mb_substr('/'.ltrim($request->path(), '/'), 0, 255), 'status' => $response->getStatusCode(), 'created_at' => now()]);

            if (random_int(1, 200) === 1) {
                CrawlerHit::where('created_at', '<', now()->subDays(90))->delete();
            }
        } catch (\Throwable) {
            // monitoring must never affect the site
        }
    }
}
