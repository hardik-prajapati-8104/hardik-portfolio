<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContactDetailRequest;
use App\Models\ActivityLog;
use App\Models\ContactDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Single "current" website contact-details record (created on first save). */
class ContactDetailController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:contact-details.view', only: ['edit']),
            new Middleware('can:contact-details.edit', except: ['edit']),
        ];
    }

    public function edit(): View
    {
        return view('admin.contact-details.edit', ['detail' => ContactDetail::latest('id')->first()]);
    }

    public function update(ContactDetailRequest $request): RedirectResponse
    {
        $detail = ContactDetail::latest('id')->first() ?? new ContactDetail;
        $isNew = ! $detail->exists;
        $data = $request->safe()->except('company_logo');

        if ($request->hasFile('company_logo')) {
            if ($detail->company_logo) {
                Storage::disk('public')->delete($detail->company_logo);
            }
            $data['company_logo'] = $request->file('company_logo')->store('logos', 'public');
        } elseif ($request->boolean('remove_logo') && $detail->company_logo) {
            Storage::disk('public')->delete($detail->company_logo);
            $data['company_logo'] = null;
        }

        $detail->fill($data)->save();
        ActivityLog::record($isNew ? 'created.contact-details' : 'updated.contact-details', ($isNew ? 'Added' : 'Updated').' website contact details', $detail);

        return redirect()->route('admin.contact-details.edit')->with('success', 'Contact details saved. The website footer now shows the new information.');
    }

    public function toggle(): RedirectResponse
    {
        $detail = ContactDetail::latest('id')->firstOrFail();
        $detail->update(['is_active' => ! $detail->is_active]);
        ActivityLog::record('updated.contact-details', 'Contact details '.($detail->is_active ? 'activated' : 'deactivated'), $detail);

        return back()->with('success', 'Contact details '.($detail->is_active ? 'activated' : 'deactivated').'.');
    }
}
