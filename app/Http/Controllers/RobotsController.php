<?php

namespace App\Http\Controllers;

use App\Models\LlmoSetting;
use App\Services\LlmoManager;
use Illuminate\Http\Response;

/** /robots.txt when no static public/robots.txt file exists (a real file is served by the web server first). */
class RobotsController extends Controller
{
    public function __invoke(LlmoManager $llmo): Response
    {
        $s = LlmoSetting::settings();

        return response($s['robots_enabled'] ? $llmo->robotsTxt($s) : "User-agent: *\nDisallow:\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
