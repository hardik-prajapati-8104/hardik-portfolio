<?php

namespace App\Services;

/**
 * Pure matching logic for redirect rules (no database). A rule is the array from SeoRedirect::toRule():
 * id, name, source, dest, type, match (exact|wildcard|regex), preserve, cs (case sensitive), exp (Y-m-d|null).
 */
class Redirector
{
    /** Paths no redirect may ever capture. */
    public const PROTECTED = ['/', '/admin', '/admin/login', '/admin/dashboard', '/login', '/up', '/sitemap.xml', '/robots.txt', '/llms.txt', '/sxo/vitals'];

    public static function normalizePath(string $p): string
    {
        $p = preg_replace('/[?#].*$/s', '', $p) ?? '';

        return '/'.trim($p, '/');
    }

    public static function isProtected(string $path): bool
    {
        $path = strtolower(self::normalizePath($path));

        return in_array($path, self::PROTECTED, true) || str_starts_with($path, '/admin/');
    }

    /** The PCRE for a wildcard / regex rule (delimiter is a control character that validation never lets through). */
    public static function pattern(array $rule): ?string
    {
        $flags = ($rule['cs'] ?? false) ? 'u' : 'iu';
        if (($rule['match'] ?? '') === 'wildcard') {
            return "\x01^".str_replace('\*', '(.*)', preg_quote($rule['source'], "\x01"))."$\x01s".$flags;
        }
        if (($rule['match'] ?? '') === 'regex') {
            return "\x01^(?:".$rule['source'].")$\x01".$flags;
        }

        return null;
    }

    public static function groupCount(array $rule): int
    {
        $mt = $rule['match'] ?? 'exact';
        if ($mt === 'exact') {
            return 0;
        }
        $body = $mt === 'wildcard' ? str_replace('\*', '(.*)', preg_quote($rule['source'], "\x01")) : $rule['source'];
        $m = [];
        // "(?:body)|" always matches the empty string, so $m lists every capture group of the rule
        if (@preg_match("\x01(?:".$body.")|\x01u", '', $m, PREG_UNMATCHED_AS_NULL) === false) {
            return 0;
        }

        return max(0, count($m) - 1);
    }

    /** @return array|null captures (index 0 = whole path) when the rule matches $path, otherwise null */
    public static function matches(array $rule, string $path): ?array
    {
        $path = self::normalizePath($path);
        $mt = $rule['match'] ?? 'exact';
        if ($mt === 'exact') {
            $ok = ($rule['cs'] ?? false) ? $path === $rule['source'] : mb_strtolower($path) === mb_strtolower($rule['source']);

            return $ok ? [$path] : null;
        }
        $re = self::pattern($rule);
        if ($re === null) {
            return null;
        }
        $m = [];
        $r = @preg_match($re, $path, $m);   // false (error / backtrack limit) is treated as "no match"

        return $r === 1 ? $m : null;
    }

    /** Is the destination a site path (as opposed to an absolute http(s) URL)? */
    public static function isInternal(string $dest): bool
    {
        return str_starts_with($dest, '/');
    }

    /**
     * The final Location for a matched rule, or null when it is unsafe. $query is the request query string.
     * Internal results are always a single-slash site path (never "//host"); external results must be an allowed host.
     */
    public static function target(array $rule, array $captures, ?string $query = null): ?string
    {
        $dest = (string) $rule['dest'];
        if (str_contains($dest, '$')) {
            $dest = preg_replace_callback('/\$\{?(\d{1,2})\}?/', fn ($m) => $captures[(int) $m[1]] ?? '', $dest);
        }
        if ($dest === '' || preg_match('/[\x00-\x20\x7f\\\\]/', $dest)) {
            return null;
        }
        if (str_starts_with($dest, '/')) {
            $dest = '/'.ltrim($dest, '/');              // "//evil.com" can never survive
        } else {
            $p = parse_url($dest);
            $host = strtolower($p['host'] ?? '');
            if (! $p || ! in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true) || $host === '' || isset($p['user']) || isset($p['pass'])
                || ! in_array($host, RedirectGuard::allowedHosts(), true)) {
                return null;
            }
        }
        if (($rule['preserve'] ?? false) && $query !== null && $query !== '') {
            [$base, $frag] = array_pad(explode('#', $dest, 2), 2, null);
            $base .= (str_contains($base, '?') ? '&' : '?').$query;
            $dest = $base.($frag !== null ? '#'.$frag : '');
        }

        return $dest;
    }

    /** The path a rule would send $path to (query / fragment removed), or null for external or unsafe targets. */
    public static function nextPath(array $rule, array $captures): ?string
    {
        $t = self::target(['preserve' => false] + $rule, $captures);

        return ($t !== null && str_starts_with($t, '/')) ? self::normalizePath($t) : null;
    }

    /** A representative request path for a rule's source (null for regex). */
    public static function sample(array $rule): ?string
    {
        return match ($rule['match'] ?? 'exact') {
            'exact' => $rule['source'],
            'wildcard' => str_replace('*', 'x', $rule['source']),
            default => null,
        };
    }

    /** First rule (exact, then wildcard, then regex) that matches $path. @return array{0: array, 1: array}|null [rule, captures] */
    public static function find(array $rules, string $path): ?array
    {
        foreach (['exact', 'wildcard', 'regex'] as $mt) {
            foreach ($rules as $r) {
                if (($r['match'] ?? 'exact') === $mt && ($c = self::matches($r, $path)) !== null) {
                    return [$r, $c];
                }
            }
        }

        return null;
    }

    /** Is the rule past its expiry date? */
    public static function expired(array $rule): bool
    {
        return ! empty($rule['exp']) && $rule['exp'] < date('Y-m-d');
    }
}
