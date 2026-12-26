<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

/** Public news pages: /news (list) and /news/{slug} (details, prints the item's LD JSON). */
class NewsController extends Controller
{
    public function index()
    {
        View::share('seoOverride', ['title' => 'News | '.config('app.name'), 'description' => 'Latest news and updates.', 'canonical' => route('news')]);

        return view('frontend.news', [
            'items' => News::live()->orderByDesc('start_date')->orderByDesc('id')->paginate(9),
        ]);
    }

    public function show(string $slug)
    {
        $news = News::live()->where('slug', $slug)->firstOrFail();

        View::share('seoOverride', array_filter([
            'title' => $news->meta_title ?: $news->name,
            'description' => $news->meta_description ?: Str::limit(trim(strip_tags((string) $news->short_description)), 160, ''),
            'keywords' => $news->keyword,
            'canonical' => route('news.show', $news->slug),
        ], fn ($v) => filled($v)));

        return view('frontend.news-show', ['news' => $news]);
    }
}
