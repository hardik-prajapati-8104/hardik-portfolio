<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogRequest;
use App\Models\ActivityLog;
use App\Models\Blog;
use App\Support\HtmlSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:blogs.view', only: ['index']),
            new Middleware('can:blogs.create', only: ['create', 'store']),
            new Middleware('can:blogs.edit', only: ['edit', 'update']),
            new Middleware('can:blogs.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.blogs.index', [
            'blogs' => Blog::select(['id', 'name', 'image', 'is_active', 'created_at'])->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.form', [
            'blog' => new Blog(['is_active' => true]),
            'editing' => false,
        ]);
    }

    public function store(BlogRequest $request): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public'); // random hashed name, client name never used
        }

        $blog = Blog::create($data);
        ActivityLog::record('created.blog', "Created blog #{$blog->id} “{$blog->name}”", $blog);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created.');
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.form', [
            'blog' => $blog,
            'editing' => true,
        ]);
    }

    public function update(BlogRequest $request, Blog $blog): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($blog->image);
            $data['image'] = $request->file('image')->store('blogs', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($blog->image);
            $data['image'] = null;
        }

        $blog->update($data);
        ActivityLog::record('updated.blog', "Updated blog #{$blog->id} “{$blog->name}”", $blog);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        Gate::authorize('delete', $blog);

        $id = $blog->id;
        $name = $blog->name;
        $this->deleteImage($blog->image);
        $blog->delete();
        ActivityLog::record('deleted.blog', "Deleted blog #{$id} “{$name}”");

        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted.');
    }

    /** CKEditor image upload (used by the "insert image" button inside the description editor). */
    public function uploadImage(Request $request): JsonResponse
    {
        abort_unless($request->user()->can('blogs.create') || $request->user()->can('blogs.edit'), 403);

        $request->validate(['upload' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096']]);

        $path = $request->file('upload')->store('blogs/content', 'public');

        return response()->json(['url' => Storage::disk('public')->url($path)]);
    }

    /** Validated fields ready for the model (image handled separately, HTML cleaned). */
    private function payload(BlogRequest $request): array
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
