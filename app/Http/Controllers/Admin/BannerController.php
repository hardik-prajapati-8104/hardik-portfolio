<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\ActivityLog;
use App\Models\Banner;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BannerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:banners.view', only: ['index']),
            new Middleware('can:banners.create', only: ['create', 'store']),
            new Middleware('can:banners.edit', only: ['edit', 'update']),
            new Middleware('can:banners.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.banners.index', [
            'banners' => Banner::with('news:id,name')->orderBy('type')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.banners.form', $this->formData(new Banner([
            'is_active' => true, 'type' => 'home', 'event_action' => 'click_button', 'sort_order' => (int) Banner::max('sort_order') + 1,
        ])));
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['image'] = $request->file('image')->store('banners', 'public'); // random hashed name, client name never used

        $banner = Banner::create($data);
        ActivityLog::record('created.banner', "Created banner #{$banner->id} “{$banner->name}”", $banner);

        return redirect()->route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', $this->formData($banner));
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        if ($request->hasFile('image')) {
            $this->deleteImage($banner->image);
            $data['image'] = $request->file('image')->store('banners', 'public');
        }

        $banner->update($data);
        ActivityLog::record('updated.banner', "Updated banner #{$banner->id} “{$banner->name}”", $banner);

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        Gate::authorize('delete', $banner);

        $id = $banner->id;
        $name = $banner->name;
        $this->deleteImage($banner->image);
        $banner->delete();
        ActivityLog::record('deleted.banner', "Deleted banner #{$id} “{$name}”");

        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted.');
    }

    private function formData(Banner $banner): array
    {
        return [
            'banner' => $banner,
            // the news a banner can open: active items, plus the one already chosen (even if it was switched off since)
            'newsOptions' => News::query()->where('is_active', true)->orWhere('id', $banner->news_id)->orderByDesc('id')->pluck('name', 'id')->all(),
        ];
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
