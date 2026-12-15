<?php

namespace App\Http\Controllers;

use App\Models\AioPage;
use App\Models\LlmoSetting;
use App\Services\AioManager;
use Illuminate\Http\Response;

/**
 * /llms.txt – a plain-text, Markdown index of the pages that have AIO content (summary, key takeaways, update frequency,
 * attribution and your instructions for AI systems). llms.txt is an emerging convention, not a standard every AI
 * engine reads, so treat it as a courtesy and not as a ranking or citation lever.
 */
class LlmsController extends Controller
{
    public function __invoke(AioManager $aio): Response
    {
        $settings = LlmoSetting::settings();
        if (empty($settings['llms_enabled'])) {
            abort(404);
        }
        // a hand-written llms.txt (Admin → LLMO Management → llms.txt) replaces the generated one
        if (filled($settings['llms_txt_content'] ?? null)) {
            return response(str_replace("\r\n", "\n", $settings['llms_txt_content']), 200, ['Content-Type' => 'text/plain; charset=UTF-8', 'X-Robots-Tag' => 'noindex']);
        }

        $p = [AioManager::class, 'plain'];
        $rows = $aio->rows();
        $home = $rows['/'] ?? null;

        $out = '# '.config('app.name', 'Website')."\n\n";
        if ($home && filled($home['ai_content_summary'] ?? null)) {
            $out .= '> '.$p($home['ai_content_summary'])."\n\n";
        }
        $out .= "## Pages\n\n";

        foreach ($rows as $r) {
            $url = $r['page_path'] === '/' ? url('/') : url($r['page_path']);
            $title = $p($r['ai_content_title'] ?? '') ?: $p($r['page_name']);
            $line = "- [{$title}]({$url})";
            if (filled($r['ai_content_summary'] ?? null)) {
                $line .= ': '.$p($r['ai_content_summary']);
            }
            $out .= $line."\n";

            $meta = array_filter([
                'Type' => AioPage::CLASSIFICATIONS[$r['content_classification'] ?? ''] ?? null,
                'Category' => AioPage::CATEGORIES[$r['content_category'] ?? ''] ?? null,
                'Updated' => AioPage::FREQUENCIES[$r['content_update_frequency'] ?? ''] ?? null,
            ]);
            if ($meta) {
                $out .= '  - '.implode(' · ', array_map(fn ($k, $v) => "{$k}: {$v}", array_keys($meta), $meta))."\n";
            }
            foreach (array_slice((array) ($r['key_takeaways'] ?? []), 0, 5) as $t) {
                if ($p($t) !== '') { $out .= '  - '.$p($t)."\n"; }
            }
            if (filled($r['ai_content_instructions'] ?? null)) {
                $out .= '  - Instructions: '.$p($r['ai_content_instructions'])."\n";
            }
            $src = array_filter(array_map(fn ($s) => $p($s['name'] ?? ''), (array) ($r['source_attribution'] ?? [])));
            if ($src) {
                $out .= '  - Sources: '.implode(', ', $src)."\n";
            }
        }

        return response($out, 200, ['Content-Type' => 'text/plain; charset=UTF-8', 'X-Robots-Tag' => 'noindex']);
    }
}
