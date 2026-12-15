<?php

namespace App\Http\Controllers;

use App\Models\WebVital;
use App\Services\SxoManager;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * POST /sxo/vitals – receives the LCP / INP / CLS beacon sent by public/assets/js/sxo-vitals.js.
 * Accepts only pages that have "Monitor Core Web Vitals" switched on, validates every number and stores nothing personal.
 */
class VitalsController extends Controller
{
    private const LIMITS = ['lcp' => 60000, 'inp' => 60000, 'cls' => 10];

    public function __invoke(Request $request, SxoManager $sxo): Response
    {
        try {
            $data = json_decode((string) $request->getContent(), true);
            if (! is_array($data)) {
                return response()->noContent(400);
            }
            $path = is_string($data['path'] ?? null) ? mb_strtolower(substr($data['path'], 0, 191)) : '';
            $device = ($data['device'] ?? '') === 'mobile' ? 'mobile' : 'desktop';
            if ($path === '' || ! $sxo->accepts($path) || ! is_array($data['m'] ?? null)) {
                return response()->noContent(204);
            }

            $rows = [];
            foreach (self::LIMITS as $metric => $max) {
                $v = $data['m'][$metric] ?? null;
                if (is_int($v) || is_float($v)) {
                    if ($v >= 0 && $v <= $max) {
                        $rows[] = ['page_path' => $path, 'metric' => $metric, 'device' => $device, 'value' => round($v, 4), 'created_at' => now()];
                    }
                }
            }
            if ($rows) {
                WebVital::insert($rows);
                if (random_int(1, 200) === 1) {
                    WebVital::where('created_at', '<', now()->subDays(90))->delete();
                }
            }
        } catch (\Throwable) {
            // never bother the visitor
        }

        return response()->noContent();
    }
}
