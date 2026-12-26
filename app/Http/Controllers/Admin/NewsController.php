<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\ActivityLog;
use App\Models\News;
use App\Support\HtmlSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class NewsController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:news.view', only: ['index']),
            new Middleware('can:news.create', only: ['create', 'store']),
            new Middleware('can:news.edit', only: ['edit', 'update']),
            new Middleware('can:news.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.news.index', [
            'items' => News::select(['id', 'name', 'image', 'start_date', 'end_date', 'company_name', 'is_active', 'created_at'])->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.form', ['news' => new News(['is_active' => true])]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public'); // random hashed name, client name never used
        }

        $news = News::create($data);
        ActivityLog::record('created.news', "Created news #{$news->id} “{$news->name}”", $news);

        return redirect()->route('admin.news.index')->with('success', 'News created.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', ['news' => $news]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($news->image);
            $data['image'] = $request->file('image')->store('news', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($news->image);
            $data['image'] = null;
        }

        $news->update($data);
        ActivityLog::record('updated.news', "Updated news #{$news->id} “{$news->name}”", $news);

        return redirect()->route('admin.news.index')->with('success', 'News updated.');
    }

    public function destroy(News $news): RedirectResponse
    {
        Gate::authorize('delete', $news);

        $id = $news->id;
        $name = $news->name;
        $this->deleteImage($news->image);
        $news->delete(); // banners that pointed at it keep working: their news_id is set to null
        ActivityLog::record('deleted.news', "Deleted news #{$id} “{$name}”");

        return redirect()->route('admin.news.index')->with('success', 'News deleted.');
    }

    /** CKEditor image upload (used by the "insert image" button inside the description editor). */
    public function uploadImage(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('news.create') || $request->user()->can('news.edit'), 403);

        $request->validate(['upload' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096']]);

        $path = $request->file('upload')->store('news/content', 'public');

        return response()->json(['url' => Storage::disk('public')->url($path)]);
    }

    /** Validated fields ready for the model (image handled separately, HTML cleaned). */
    private function payload(NewsRequest $request): array
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['description'] = HtmlSanitizer::clean($data['description'] ?? '');

        return $data;
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
