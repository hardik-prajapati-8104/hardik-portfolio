<?php

namespace App\Http\Controllers;

use App\Models\SeoPage;
use Illuminate\Http\Request;

/**
 * Route::fallback handler. It only runs when no other route matched, so it can never shadow a real page.
 * If the URL equals the "SEO Slug" of a page it permanently (301) redirects to that page; otherwise a normal 404.
 */
class SeoAliasController extends Controller
{
    public function __invoke(Request $request)
    {
        $slug = strtolower(trim($request->path(), '/'));

        if ($slug !== '' && ! str_contains($slug, '/')) {
            try {
                $page = SeoPage::where('seo_slug', $slug)->where('is_active', true)
                    ->where('page_path', '!=', SeoPage::DEFAULT_PATH)->first();
            } catch (\Throwable) {
                $page = null;
            }

            if ($page) {
                return redirect()->to($page->page_path === '/' ? url('/') : url($page->page_path), 301);
            }
        }

        abort(404);
    }
}
