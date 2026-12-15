@extends('layouts.admin')
@php
    $editing = $redirect->exists;
    $v = fn (string $k, $d = null) => old($k, $redirect->{$k} ?? $d);
    $heading = $editing ? 'Edit redirect' : 'Add redirect';
    $match = $v('match_type', 'exact');
@endphp
@section('title', $heading)
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.redirects.index') }}">Redirect Management</a></li>@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/redirect.css') }}?v={{ @filemtime(public_path('assets/backend/css/redirect.css')) ?: 1 }}">

<form method="POST" class="seo-form redirect-form" data-redirect-form novalidate data-check-url="{{ route('admin.redirects.check') }}"
      action="{{ $editing ? route('admin.redirects.update', $redirect) : route('admin.redirects.store') }}">
    @csrf @if($editing) @method('PUT') @endif
    @if($editing)<input type="hidden" name="redirect_id" value="{{ $redirect->id }}">@endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header"><div><h5>{{ $heading }}</h5><small class="text-muted">Send visitors and search engines from an old URL to the right one.</small></div></div>
                <div class="card-body">
                    <div class="row g-3">
                        <x-form.input name="redirect_name" label="Redirect Name" :value="$v('redirect_name')" :required="true" maxlength="150" placeholder="e.g. Old about page" help="Only used inside the admin." />

                        <x-form.select name="match_type" label="Match Type" :options="\App\Models\SeoRedirect::MATCH_TYPES" :value="$match" :required="true" data-match col="col-md-4" />
                        <div class="col-md-8">
                            <label for="f_source_url" class="form-label">Source URL <span class="text-red">*</span></label>
                            <input type="text" name="source_url" id="f_source_url" value="{{ $v('source_url') }}" maxlength="300" autocomplete="off" spellcheck="false" data-source
                                   class="form-control font-monospace @error('source_url') is-invalid @enderror" placeholder="/old-about">
                            @error('source_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text" data-source-help></div>
                        </div>

                        <div class="col-12">
                            <label for="f_destination_url" class="form-label">Destination URL <span class="text-red">*</span></label>
                            <input type="text" name="destination_url" id="f_destination_url" value="{{ $v('destination_url') }}" maxlength="500" autocomplete="off" spellcheck="false" data-destination
                                   class="form-control font-monospace @error('destination_url') is-invalid @enderror" placeholder="/about">
                            @error('destination_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">A site path like <code>/about</code>, or a full <code>https://</code> URL to an approved host. Use the final URL – never another redirect.</div>
                        </div>

                        <x-form.select name="redirect_type" label="Redirect Type" :options="\App\Models\SeoRedirect::TYPES" :value="$v('redirect_type', 301)" :required="true" col="col-md-4" help="301/308 are permanent (cached by browsers); 302/307 are temporary." />
                        <x-form.select name="redirect_status" label="Redirect Status" :options="\App\Models\SeoRedirect::STATUSES" :value="$v('redirect_status', 'active')" :required="true" col="col-md-4" help="Only Active redirects run." />
                        <x-form.input type="date" name="expires_at" label="Expiry Date" :value="old('expires_at', $redirect->expires_at?->format('Y-m-d'))" col="col-md-4" help="Optional. The redirect stops on this date." />

                        <div class="col-12">
                            <div class="rd-toggles">
                                @foreach([
                                    'is_enabled' => ['Redirect Enabled', true, 'Switch off to pause without deleting.'],
                                    'preserve_query' => ['Preserve Query Parameters', true, 'Adds ?utm=… etc. from the old URL to the new one.'],
                                    'case_sensitive' => ['Case sensitive', false, '/About and /about are different when on.'],
                                ] as $name => [$label, $default, $hint])
                                    <div>
                                        <input type="hidden" name="{{ $name }}" value="0">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" id="sw_{{ $name }}" name="{{ $name }}" value="1" @checked(old($name, $redirect->{$name} ?? $default))>
                                            <label class="form-check-label" for="sw_{{ $name }}">{{ $label }}</label>
                                        </div>
                                        <div class="form-text mt-0">{{ $hint }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <x-form.textarea name="notes" label="Notes" :value="$v('notes')" :rows="3" maxlength="2000" placeholder="Why this redirect exists, who asked for it…" />
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.redirects.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                        <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="seo-side">
                <div class="card">
                    <div class="card-header"><h5>Check &amp; test</h5></div>
                    <div class="card-body">
                        <label for="rd_test" class="form-label">Test a URL</label>
                        <input type="text" id="rd_test" name="test_url" class="form-control font-monospace" placeholder="/old-blog/my-post?utm=x" autocomplete="off" spellcheck="false">
                        <button type="button" class="btn btn-sm btn-primary mt-2" data-check><i class="bi bi-shield-check me-1"></i> Check redirect</button>
                        <div class="rd-result mt-3" data-result aria-live="polite"></div>
                    </div>
                </div>
                <div class="card mt-3">
                    <div class="card-header"><h5>Safety rules</h5></div>
                    <div class="card-body small text-muted">
                        <ul class="mb-0 ps-3">
                            <li>No redirect to itself, no loops, no chains – the form refuses them.</li>
                            <li>Home, admin and login URLs can't be redirected.</li>
                            <li>External destinations only to approved hosts (<code>REDIRECT_ALLOWED_HOSTS</code> in <code>.env</code>), over https.</li>
                            <li>Matching ignores a trailing slash and the query string.</li>
                            <li>Order of matching: exact, then wildcard, then regex.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
