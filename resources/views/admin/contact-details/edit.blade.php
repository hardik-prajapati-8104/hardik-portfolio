@extends('layouts.admin')
@section('title', 'Contact Details')
@section('actions')
    @if($detail)
        @can('contact-details.edit')
        <form method="POST" action="{{ route('admin.contact-details.toggle') }}" data-confirm="{{ $detail->is_active ? 'Deactivate' : 'Activate' }} contact details?" data-confirm-text="{{ $detail->is_active ? 'The website footer and contact page will stop showing them.' : 'They will appear on the website again.' }}" data-confirm-type="primary" data-no-lock>
            @csrf @method('PATCH')
            <button class="btn btn-sm {{ $detail->is_active ? 'btn-light' : 'btn-primary' }}" type="submit"><i class="bi bi-power me-1"></i> {{ $detail->is_active ? 'Deactivate' : 'Activate' }}</button>
        </form>
        @endcan
    @endif
@endsection

@section('content')
@php($canEdit = auth()->user()->can('contact-details.edit'))
<form method="POST" action="{{ route('admin.contact-details.update') }}" enctype="multipart/form-data" novalidate>
    @csrf @method('PUT')
    <fieldset @disabled(!$canEdit)>
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card mb-4" data-aos="fade-up">
                <div class="card-header"><h5>Company &amp; contact</h5>@if($detail)<span class="badge {{ $detail->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $detail->is_active ? 'Active on website' : 'Inactive' }}</span>@endif</div>
                <div class="card-body row g-3">
                    <x-form.input name="company_name" label="Company name" :value="$detail?->company_name" :required="true" col="col-md-12" />
                    <x-form.input name="email" label="Email address" type="email" :value="$detail?->email" col="col-md-6" />
                    <x-form.input name="alternative_email" label="Alternative email" type="email" :value="$detail?->alternative_email" col="col-md-6" />
                    <x-form.input name="phone" label="Primary phone number" type="tel" :value="$detail?->phone" col="col-md-6" />
                    <x-form.input name="whatsapp" label="WhatsApp number" type="tel" :value="$detail?->whatsapp" col="col-md-6" />
                    <x-form.textarea name="address" label="Office address" :value="$detail?->address" :rows="3" />
                    <x-form.input name="google_maps_url" label="Google Maps URL" type="url" :value="$detail?->google_maps_url" col="col-md-6" />
                    <x-form.input name="website_url" label="Website URL" type="url" :value="$detail?->website_url" col="col-md-6" />
                    <x-form.textarea name="footer_description" label="Footer description" :value="$detail?->footer_description" :rows="3" maxlength="1000" help="Shown in the website footer and hero section." />
                </div>
            </div>
            <div class="card" data-aos="fade-up">
                <div class="card-header"><h5>Social media</h5></div>
                <div class="card-body row g-3">
                    <x-form.input name="facebook_url" label="Facebook URL" type="url" :value="$detail?->facebook_url" col="col-md-6" placeholder="https://facebook.com/…" />
                    <x-form.input name="instagram_url" label="Instagram URL" type="url" :value="$detail?->instagram_url" col="col-md-6" placeholder="https://instagram.com/…" />
                    <x-form.input name="linkedin_url" label="LinkedIn URL" type="url" :value="$detail?->linkedin_url" col="col-md-6" placeholder="https://linkedin.com/…" />
                    <x-form.input name="youtube_url" label="YouTube URL" type="url" :value="$detail?->youtube_url" col="col-md-6" placeholder="https://youtube.com/…" />
                    <x-form.input name="twitter_url" label="Twitter / X URL" type="url" :value="$detail?->twitter_url" col="col-md-6" placeholder="https://x.com/…" />
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card mb-4" data-aos="fade-up" data-aos-delay="80">
                <div class="card-header"><h5>Company logo</h5></div>
                <div class="card-body">
                    <div class="preview-box mb-3">
                        <img id="logoPreview" src="{{ $detail?->logo_url }}" alt="Logo preview" class="{{ $detail?->logo_url ? '' : 'd-none' }}">
                        <span id="logoEmpty" class="text-muted small {{ $detail?->logo_url ? 'd-none' : '' }}"><i class="bi bi-image fs-2 d-block text-center"></i>No logo</span>
                    </div>
                    <input type="file" name="company_logo" class="form-control @error('company_logo') is-invalid @enderror" accept="image/png,image/jpeg,image/webp" data-preview="#logoPreview" data-preview-empty="#logoEmpty">
                    @error('company_logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">PNG, JPG or WebP · max 2 MB. Shown in the sidebar and login page.</div>
                    @if($detail?->company_logo)<div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="remove_logo"><label class="form-check-label" for="remove_logo">Remove current logo</label></div>@endif
                </div>
            </div>
            <div class="card mb-4" data-aos="fade-up" data-aos-delay="120">
                <div class="card-body"><x-form.switch name="is_active" label="Active (show on website)" :checked="$detail?->is_active ?? true" /></div>
            </div>
            @if($canEdit)
                <button class="btn btn-primary w-100 py-2" type="submit"><i class="bi bi-save me-1"></i> {{ $detail ? 'Update contact details' : 'Save contact details' }}</button>
            @endif
        </div>
    </div>
    </fieldset>
</form>
@endsection
