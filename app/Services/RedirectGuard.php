<?php

namespace App\Services;

use App\Models\SeoRedirect;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Everything that keeps the redirect table safe: input normalisation, source / destination validation (no external open
 * redirects, no unsafe schemes, no regex that can hang the server), and detection of self-redirects, loops and chains.
 * Used by the admin form, the "check" button, the CSV import and the problem scan, so all of them follow the same rules.
 */
class RedirectGuard
{
    /** Hosts a destination may point to: this site (APP_URL) plus REDIRECT_ALLOWED_HOSTS. */
    public static function allowedHosts(): array
    {
        $own = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

        return array_values(array_unique(array_filter([$own, ...array_map('strtolower', (array) config('redirects.allowed_hosts', []))])));
    }

    /** This site's own hosts: absolute URLs to them are stored as plain site paths. */
    private static function ownHosts(): array
    {
        $hosts = [strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST))];
        try {
            $hosts[] = strtolower(request()->getHost());
        } catch (\Throwable) {
        }

        return array_values(array_filter(array_unique($hosts)));
    }

    private static function stripOwnHost(string $v): string
    {
        if (preg_match('#^https?://#i', $v)) {
            $p = parse_url($v);
            if ($p && ! isset($p['user'], $p['pass']) && in_array(strtolower($p['host'] ?? ''), self::ownHosts(), true)) {
                return ($p['path'] ?? '/').(isset($p['query']) ? '?'.$p['query'] : '').(isset($p['fragment']) ? '#'.$p['fragment'] : '');
            }
        }

        return $v;
    }

    private static function bool(mixed $v, bool $default): bool
    {
        if (is_bool($v)) {
            return $v;
        }
        if ($v === null || $v === '') {
            return $default;
        }
        $b = filter_var($v, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        return $b ?? $default;
    }

    /** Cleans raw form / CSV input into the exact shape the table stores. Never throws. */
    public static function normalizeInput(array $raw): array
    {
        $str = fn ($k) => is_string($raw[$k] ?? null) ? trim($raw[$k]) : (is_numeric($raw[$k] ?? null) ? (string) $raw[$k] : '');
        $match = strtolower($str('match_type')) ?: 'exact';
        $source = $str('source_url');
        $dest = $str('destination_url');

        $source = self::stripOwnHost($source);
        if ($match !== 'regex') {
            $source = preg_replace('/#.*$/s', '', $source);
            if ($source !== '' && ! str_starts_with($source, '/')) {
                $source = '/'.$source;
            }
            if ($source !== '' && ! str_contains($source, '?')) {
                $source = '/'.trim($source, '/');
            }
        }

        $dest = self::stripOwnHost($dest);
        if ($dest !== '' && ! str_starts_with($dest, '/') && ! preg_match('#^[a-z][a-z0-9+.\-]*:#i', $dest) && ! str_starts_with($dest, '$')) {
            $dest = '/'.$dest;
        }

        $date = $str('expires_at');
        $name = preg_replace('/\s+/u', ' ', $str('redirect_name'));

        return [
            'redirect_name' => $name !== '' ? $name : null,
            'source_url' => $source !== '' ? $source : null,
            'destination_url' => $dest !== '' ? $dest : null,
            'redirect_type' => (int) ($str('redirect_type') ?: 301),
            'redirect_status' => strtolower($str('redirect_status')) ?: 'active',
            'is_enabled' => self::bool($raw['is_enabled'] ?? null, true),
            'match_type' => $match,
            'preserve_query' => self::bool($raw['preserve_query'] ?? null, true),
            'case_sensitive' => self::bool($raw['case_sensitive'] ?? null, false),
            'notes' => ($n = $str('notes')) !== '' ? $n : null,
            'expires_at' => $date !== '' ? $date : null,
        ];
    }

    /** @return string|null error message */
    public static function validateSource(string $src, string $match): ?string
    {
        if (mb_strlen($src) > 300) {
            return 'The source URL is too long (300 characters max).';
        }
        if (preg_match('/[\x00-\x1f\x7f]/', $src)) {
            return 'The source URL contains invalid control characters.';
        }
        $rule = ['source' => $src, 'match' => $match, 'cs' => false];

        if ($match === 'regex') {
            if (mb_strlen($src) > 200) {
                return 'The regular expression is too long (200 characters max).';
            }
            if (preg_match('/\((?:[^()\\\\]|\\\\.)*[+*](?:[^()\\\\]|\\\\.)*\)\s*[+*{]/', $src)) {
                return 'This pattern has a nested quantifier (like (a+)+) that can freeze the server. Simplify it.';
            }
            $re = Redirector::pattern($rule);
            if (@preg_match($re, '/') === false) {
                return 'The regular expression is not valid.';
            }
            @preg_match($re, '/'.str_repeat('a', 4000).'!');
            if (preg_last_error() !== PREG_NO_ERROR) {
                return 'The regular expression is too complex or slow. Simplify it.';
            }
        } else {
            if (! str_starts_with($src, '/') || str_starts_with($src, '//')) {
                return 'The source URL must be a site path starting with a single “/”, like /old-about.';
            }
            if (preg_match('/[\s\\\\?#]/', $src)) {
                return 'The source URL must be a path only – no spaces, backslashes, “?” or “#”. Query strings are handled by “Preserve query parameters”.';
            }
            if ($match === 'exact' && str_contains($src, '*')) {
                return 'An exact URL cannot contain “*”. Choose “Wildcard” as the match type.';
            }
            if ($match === 'wildcard') {
                $n = substr_count($src, '*');
                if ($n < 1) {
                    return 'A wildcard source needs at least one “*”, like /blog/*.';
                }
                if ($n > 5) {
                    return 'Use at most 5 wildcards.';
                }
            }
        }

        if ($match === 'exact' && Redirector::isProtected($src)) {
            return 'This URL is protected (home, admin, login and system URLs cannot be redirected).';
        }
        foreach (Redirector::PROTECTED as $p) {
            if (Redirector::matches($rule, $p) !== null) {
                return "This source would also redirect “{$p}”, which is protected (home, admin, login and system URLs).";
            }
        }
        if (Redirector::matches($rule, '/admin/dashboard') !== null || Redirector::matches($rule, '/admin/login') !== null) {
            return 'Redirects cannot capture admin URLs.';
        }

        return null;
    }

    /** @return string|null error message */
    public static function validateDestination(string $dest, string $match, string $source): ?string
    {
        if (mb_strlen($dest) > 500) {
            return 'The destination is too long (500 characters max).';
        }
        if (preg_match('/[\x00-\x20\x7f\\\\]/', $dest)) {
            return 'The destination must not contain spaces, backslashes or control characters.';
        }
        if (str_starts_with($dest, '//')) {
            return 'Protocol-relative destinations (“//host”) are not allowed. Use a site path or a full https URL.';
        }

        if (! str_starts_with($dest, '/')) {
            if (! preg_match('#^https?://#i', $dest)) {
                return 'The destination must be a site path like /about or a full https:// URL (other schemes such as javascript: are not allowed).';
            }
            $p = parse_url($dest);
            $host = strtolower($p['host'] ?? '');
            if (! $p || $host === '') {
                return 'The destination URL is not valid.';
            }
            if (isset($p['user']) || isset($p['pass'])) {
                return 'The destination must not contain a username or password.';
            }
            if (! preg_match('/^[a-z0-9]([a-z0-9.\-]*[a-z0-9])?$/', $host) || filter_var($host, FILTER_VALIDATE_IP) || in_array($host, ['localhost'], true) || preg_match('/\.(local|internal|localhost|test|invalid)$/', $host)) {
                return 'The destination host is not allowed.';
            }
            if (! in_array($host, self::allowedHosts(), true)) {
                return "External redirects are only allowed to approved hosts. “{$host}” is not approved. Add it to REDIRECT_ALLOWED_HOSTS in .env if you trust it.";
            }
            if (strtolower($p['scheme']) !== 'https' && $host !== strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST))) {
                return 'External destinations must use https://.';
            }
            if (preg_match('#^https?://[^/]*\$#i', $dest)) {
                return 'Captured values ($1) can only be used in the path of an external URL, never in the host.';
            }
        }

        if (preg_match_all('/\$\{?(\d{1,2})\}?/', $dest, $m)) {
            if ($match === 'exact') {
                return '$1 style references only work with wildcard or regex matching.';
            }
            $groups = Redirector::groupCount(['source' => $source, 'match' => $match]);
            foreach ($m[1] as $i) {
                if ((int) $i < 1 || (int) $i > $groups) {
                    return "The destination uses \${$i}, but the source only captures {$groups} value(s).";
                }
            }
        }

        return null;
    }

    public static function rules(?int $ignoreId, array $data = []): array
    {
        $match = $data['match_type'] ?? 'exact';

        return [
            'redirect_name' => ['required', 'string', 'max:150'],
            'source_url' => ['required', 'string', 'max:300',
                fn ($a, $v, $fail) => ($e = self::validateSource((string) $v, (string) ($data['match_type'] ?? 'exact'))) ? $fail($e) : null,
                Rule::unique('seo_redirects', 'source_url')->where('match_type', $match)->where('case_sensitive', (bool) ($data['case_sensitive'] ?? false))->ignore($ignoreId)],
            'destination_url' => ['required', 'string', 'max:500',
                fn ($a, $v, $fail) => ($e = self::validateDestination((string) $v, (string) ($data['match_type'] ?? 'exact'), (string) ($data['source_url'] ?? ''))) ? $fail($e) : null],
            'redirect_type' => ['required', Rule::in(array_keys(SeoRedirect::TYPES))],
            'redirect_status' => ['required', Rule::in(array_keys(SeoRedirect::STATUSES))],
            'is_enabled' => ['boolean'],
            'match_type' => ['required', Rule::in(array_keys(SeoRedirect::MATCH_TYPES))],
            'preserve_query' => ['boolean'],
            'case_sensitive' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'expires_at' => ['nullable', 'date_format:Y-m-d'],
        ];
    }

    public static function messages(): array
    {
        return ['source_url.unique' => 'A redirect with this source URL and match type already exists.'];
    }

    /** Adds loop / chain errors to a validator once the basic field checks passed. */
    public static function addChecks(ValidatorContract $validator, ?int $ignoreId): void
    {
        $validator->after(function (ValidatorContract $v) use ($ignoreId) {
            if ($v->errors()->hasAny(['source_url', 'destination_url', 'match_type'])) {
                return;
            }
            foreach (self::check($v->getData(), $ignoreId) as $msg) {
                $v->errors()->add('destination_url', $msg);
            }
        });
    }

    /** Validates one normalised row with every rule (used by the CSV import). */
    public static function validate(array $data, ?int $ignoreId = null): ValidatorContract
    {
        $v = Validator::make($data, self::rules($ignoreId, $data), self::messages());
        self::addChecks($v, $ignoreId);

        return $v;
    }

    /** Live rules except $ignoreId. */
    private static function liveRules(?int $ignoreId): array
    {
        return SeoRedirect::query()->where('redirect_status', 'active')->where('is_enabled', true)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->get()
            ->filter(fn (SeoRedirect $r) => ! $r->isExpired())->map->toRule()->values()->all();
    }

    /**
     * Self-redirects, loops and chains the candidate would create against the live rules.
     * @return string[]
     */
    public static function check(array $data, ?int $ignoreId, ?array $live = null): array
    {
        $cand = ['id' => 0, 'name' => 'this redirect', 'source' => (string) $data['source_url'], 'dest' => (string) $data['destination_url'],
            'type' => (int) ($data['redirect_type'] ?? 301), 'match' => (string) $data['match_type'], 'preserve' => false, 'cs' => (bool) ($data['case_sensitive'] ?? false), 'exp' => null];
        $errors = [];
        $others = $live ?? self::liveRules($ignoreId);

        // 1. forward: where does the destination go?
        $destPath = Redirector::nextPath($cand, array_fill(0, 10, 'x'));
        if ($destPath !== null) {
            if (Redirector::matches($cand, $destPath) !== null) {
                $errors[] = $destPath === Redirector::normalizePath($cand['source'])
                    ? 'The destination is the same as the source – a redirect cannot point to itself.'
                    : 'Redirect loop: the destination matches this redirect\'s own source pattern, so it would redirect again and again.';
            }
            if ($hit = Redirector::find($others, $destPath)) {
                [$r, $c] = $hit;
                $final = Redirector::nextPath($r, $c);
                $back = $final !== null && Redirector::matches($cand, $final) !== null;
                $errors[] = $back
                    ? "Redirect loop: {$cand['dest']} is redirected back here by “{$r['name']}” ({$r['source']})."
                    : "Redirect chain: the destination {$destPath} is already redirected by “{$r['name']}” ({$r['source']} → {$r['dest']}). Point this redirect straight at the final URL.";
            }
        }

        // 2. backward: does an existing redirect already end at this source?
        foreach ($others as $r) {
            $end = Redirector::nextPath($r, array_fill(0, 10, 'x'));
            if ($end !== null && Redirector::matches($cand, $end) !== null) {
                $errors[] = "Redirect chain: “{$r['name']}” ({$r['source']} → {$r['dest']}) already redirects to this source. Edit it to point at {$cand['dest']} first.";
                break;
            }
        }

        return array_values(array_unique($errors));
    }

    /**
     * Problems among saved live redirects (shown on the list page): chains and loops.
     * @return string[]
     */
    public static function audit(): array
    {
        $rules = self::liveRules(null);
        $issues = [];
        foreach ($rules as $r) {
            $dp = Redirector::nextPath($r, array_fill(0, 10, 'x'));
            if ($dp === null) {
                continue;
            }
            if (Redirector::matches($r, $dp) !== null) {
                $issues[] = "“{$r['name']}” ({$r['source']}) redirects to itself or loops.";
                continue;
            }
            $others = array_values(array_filter($rules, fn ($o) => $o['id'] !== $r['id']));
            if ($hit = Redirector::find($others, $dp)) {
                [$q, $c] = $hit;
                $back = ($e = Redirector::nextPath($q, $c)) !== null && Redirector::matches($r, $e) !== null;
                $issues[] = ($back ? 'Loop' : 'Chain')." – “{$r['name']}” ({$r['source']} → {$r['dest']}) leads into “{$q['name']}” ({$q['source']} → {$q['dest']}).";
            }
        }

        return array_slice(array_values(array_unique($issues)), 0, 25);
    }
}
