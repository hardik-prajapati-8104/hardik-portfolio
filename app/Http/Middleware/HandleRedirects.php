<?php

namespace App\Http\Middleware;

use App\Models\SeoRedirect;
use App\Models\SeoRedirectLog;
use App\Services\RedirectManager;
use App\Services\Redirector;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the redirects from Admin → Redirect Management to public GET / HEAD requests and, after the response is sent,
 * counts the hit and logs it (also logs 404 "broken links"). Never touches admin, login or system URLs, and can never
 * break a page: any failure simply lets the request continue.
 */
class HandleRedirects
{
    private const STATIC = '#\.(css|js|map|png|jpe?g|gif|svg|webp|avif|ico|woff2?|ttf|eot|pdf|txt|xml|json|mp4|webm|zip)$#i';

    private function eligible(Request $request): bool
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return false;
        }
        $path = Redirector::normalizePath('/'.$request->path());

        return ! Redirector::isProtected($path) && ! preg_match('#^/(public|storage|build|assets|vendor|_ignition|livewire)(/|$)#', $path);
    }

    public function handle(Request $request, Closure $next): Response
    {
        try {
            if ($this->eligible($request) && ($hit = app(RedirectManager::class)->match('/'.$request->path()))) {
                [$rule, $captures] = $hit;
                $target = Redirector::target($rule, $captures, $request->getQueryString());
                $here = Redirector::normalizePath('/'.$request->path());

                // safety net: never redirect a URL to itself, and drop anything that is not provably safe
                if ($target !== null && ! (str_starts_with($target, '/') && Redirector::normalizePath($target) === $here)) {
                    $request->attributes->set('seo_redirect', ['id' => $rule['id'], 'to' => $target, 'type' => $rule['type']]);

                    return redirect()->to($target, (int) $rule['type'])->header('X-Redirect-By', 'Redirect Manager');
                }
            }
        } catch (\Throwable) {
            // fall through to the normal page
        }

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            $hit = $request->attributes->get('seo_redirect');
            $path = mb_substr('/'.trim($request->path(), '/'), 0, 255);
            $ref = $request->headers->get('referer');
            $refHost = $ref ? mb_substr((string) parse_url($ref, PHP_URL_HOST), 0, 190) : null;

            if ($hit) {
                SeoRedirect::query()->whereKey($hit['id'])->update(['hits' => DB::raw('hits + 1'), 'last_accessed_at' => now()]);
                SeoRedirectLog::create(['redirect_id' => $hit['id'], 'requested_path' => $path, 'destination' => mb_substr($hit['to'], 0, 500),
                    'status_code' => $hit['type'], 'referrer_host' => $refHost ?: null, 'created_at' => now()]);
            } elseif ($response->getStatusCode() === 404 && $this->eligible($request) && ! preg_match(self::STATIC, $path)
                && Cache::add('redirect404:'.md5(mb_strtolower($path)), 1, 300)) {
                SeoRedirectLog::create(['redirect_id' => null, 'requested_path' => $path, 'status_code' => 404, 'referrer_host' => $refHost ?: null, 'created_at' => now()]);
            } else {
                return;
            }

            if (random_int(1, 200) === 1) {
                SeoRedirectLog::where('created_at', '<', now()->subDays((int) config('redirects.log_days', 90)))->delete();
            }
        } catch (\Throwable) {
            // logging must never affect the site
        }
    }
}
