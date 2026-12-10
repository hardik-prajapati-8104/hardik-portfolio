<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\ActivityLog;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FaqController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:faqs.view', only: ['index']),
            new Middleware('can:faqs.create', only: ['create', 'store']),
            new Middleware('can:faqs.edit', only: ['edit', 'update']),
            new Middleware('can:faqs.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.faqs.index', ['faqs' => Faq::orderByDesc('id')->get()]);
    }

    public function create(): View
    {
        return view('admin.faqs.form', ['faq' => new Faq(['is_active' => true])]);
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= (int) Faq::max('sort_order') + 1;

        $faq = Faq::create($data);
        ActivityLog::record('created.faq', "Created FAQ #{$faq->id}", $faq);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ created.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', ['faq' => $faq]);
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= $faq->sort_order;

        $faq->update($data);
        ActivityLog::record('updated.faq', "Updated FAQ #{$faq->id}", $faq);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        Gate::authorize('delete', $faq);

        $id = $faq->id;
        $faq->delete();
        ActivityLog::record('deleted.faq', "Deleted FAQ #{$id}");

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted.');
    }
}
