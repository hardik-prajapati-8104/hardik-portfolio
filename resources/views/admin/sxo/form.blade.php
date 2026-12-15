@extends('layouts.admin')
@php
    $editing = $sxo->exists;
    $v = fn (string $k, $d = null) => old($k, $sxo->{$k} ?? $d);
    $flag = fn (string $k) => (bool) old($k, $sxo->{$k} ?? false);
    $tabHasError = fn (array $keys) => collect($keys)->contains(fn ($k) => $errors->has($k) || $errors->has($k.'.*'));
    $heading = $editing ? 'Edit SXO – '.$sxo->page_name : 'Add SXO page';
    $pageUrl = $editing ? ($sxo->page_path === '/' ? url('/') : url($sxo->page_path)) : null;
@endphp
@section('title', $heading)
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.sxo.index') }}">SXO Management</a></li>@endsection

@section('content')
{{-- Styles live inside #main so they also load when the admin swaps pages without a full reload. --}}
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/sxo.css') }}?v={{ @filemtime(public_path('assets/backend/css/sxo.css')) ?: 1 }}">

<form method="POST" class="seo-form sxo-form" data-sxo-form novalidate
      action="{{ $editing ? route('admin.sxo.update', $sxo) : route('admin.sxo.store') }}">
    @csrf @if($editing) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header">
                    <div><h5>{{ $heading }}</h5><small class="text-muted">Plan and audit what visitors experience after they click your search result.</small></div>
                </div>
                <div class="card-body">
                    <ul class="nav seo-tabs mb-4" role="tablist">
                        @foreach([
                            'experience' => ['Page Experience', 'bi-speedometer2', ['page_name','page_path','page_experience_score','target_page_speed','cwv_target','mobile_status','desktop_status','page_readability','content_readability_score','heading_structure']],
                            'conversion' => ['Conversion & Journey', 'bi-bullseye', ['cta_text','cta_destination','primary_goal','secondary_goal','user_journey']],
                            'links' => ['Links', 'bi-link-45deg', ['internal_links','related_links']],
                            'media' => ['Media & Accessibility', 'bi-universal-access', ['image_alt_text','accessibility_notes']],
                            'vitals' => ['Core Web Vitals', 'bi-activity', []],
                        ] as $key => [$label, $icon, $fields])
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" type="button" data-bs-toggle="pill" data-bs-target="#sxo-tab-{{ $key }}" role="tab">
                                    <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                                    @if($tabHasError($fields))<span class="seo-dot"></span>@endif
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        {{-- -------------------------------------------------------- EXPERIENCE --}}
                        <div class="tab-pane fade show active" id="sxo-tab-experience" role="tabpanel">
                            <div class="row g-3">
                                <x-form.input name="page_name" label="Page name" :value="$v('page_name')" :required="true" placeholder="e.g. Services" maxlength="120" col="col-md-5" help="Only used inside the admin." />
                                <div class="col-md-7">
                                    <label for="f_page_path" class="form-label">Page path <span class="text-red">*</span></label>
                                    <input type="text" name="page_path" id="f_page_path" list="sxo-known-pages" value="{{ $v('page_path') }}" maxlength="191" placeholder="/services" autocomplete="off" spellcheck="false" data-page-path
                                           class="form-control @error('page_path') is-invalid @enderror">
                                    <datalist id="sxo-known-pages">@foreach($knownPages as $path => $name)<option value="{{ $path }}">{{ $name }}</option>@endforeach</datalist>
                                    @error('page_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text">The page these settings belong to.</div>
                                </div>

                                <x-form.input type="number" name="page_experience_score" label="Page Experience Score" :value="$v('page_experience_score')" min="0" max="100" step="1" placeholder="0–100" data-sxo="pes" col="col-md-4" help="Overall score from PageSpeed Insights / Lighthouse (90+ is good)." />
                                <x-form.input type="number" name="target_page_speed" label="Target Page Speed (seconds)" :value="$v('target_page_speed')" min="0.1" max="30" step="0.1" placeholder="e.g. 2.0" data-sxo="speed" col="col-md-4" help="How fast the main content should appear. 2.5 s or less is good." />
                                <x-form.select name="cwv_target" label="Core Web Vitals Target" :options="\App\Models\SxoPage::CWV_TARGETS" :value="$v('cwv_target')" placeholder="— Select —" data-sxo="cwv" col="col-md-4" />
                                <x-form.select name="mobile_status" label="Mobile Optimization Status" :options="\App\Models\SxoPage::STATUSES" :value="$v('mobile_status')" placeholder="— Select —" data-sxo="mobile" col="col-md-6" />
                                <x-form.select name="desktop_status" label="Desktop Optimization Status" :options="\App\Models\SxoPage::STATUSES" :value="$v('desktop_status')" placeholder="— Select —" data-sxo="desktop" col="col-md-6" />
                                <x-form.select name="page_readability" label="Page Readability" :options="\App\Models\SxoPage::READABILITY" :value="$v('page_readability')" placeholder="— Select —" col="col-md-4" />
                                <x-form.input type="number" name="content_readability_score" label="Content Readability Score" :value="$v('content_readability_score')" min="0" max="100" step="1" placeholder="0–100" data-sxo="readability" col="col-md-4" help="Flesch reading ease: higher = easier." />
                                <x-form.select name="heading_structure" label="Heading Structure" :options="\App\Models\SxoPage::HEADINGS" :value="$v('heading_structure')" placeholder="— Select —" data-sxo="headings" col="col-md-4" />

                                <div class="col-12">
                                    <details class="sxo-calc">
                                        <summary><i class="bi bi-calculator me-1"></i> Calculate readability from your text</summary>
                                        <textarea class="form-control mt-2" rows="4" data-calc-text placeholder="Paste the page's body text (English) here…"></textarea>
                                        <div class="d-flex align-items-center gap-3 mt-2">
                                            <button type="button" class="btn btn-sm btn-light border" data-calc-run>Calculate &amp; fill the score</button>
                                            <small class="text-muted" data-calc-result></small>
                                        </div>
                                    </details>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Experience features</label>
                                    <div class="sxo-toggles">
                                        @foreach(\App\Models\SxoPage::TOGGLES as $name => $label)
                                            <div>
                                                <input type="hidden" name="{{ $name }}" value="0">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" role="switch" id="sw_{{ $name }}" name="{{ $name }}" value="1" data-sxo="{{ $name }}" @checked($flag($name))>
                                                    <label class="form-check-label" for="sw_{{ $name }}">{{ $label }}</label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="form-text">These record how the page is (or should be) built so your checklist stays accurate – they do not change the page by themselves.</div>
                                </div>
                                <div class="col-12">
                                    <input type="hidden" name="monitor_vitals" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_monitor_vitals" name="monitor_vitals" value="1" @checked(old('monitor_vitals', $sxo->monitor_vitals ?? true))>
                                        <label class="form-check-label" for="sw_monitor_vitals">Monitor Core Web Vitals on this page (real visitors)</label>
                                    </div>
                                    <input type="hidden" name="is_active" value="0">
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_is_active" name="is_active" value="1" @checked(old('is_active', $sxo->is_active ?? true))>
                                        <label class="form-check-label" for="sw_is_active">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- -------------------------------------------------------- CONVERSION --}}
                        <div class="tab-pane fade" id="sxo-tab-conversion" role="tabpanel">
                            <div class="row g-3">
                                <x-form.input name="cta_text" label="CTA Text" :value="$v('cta_text')" maxlength="120" placeholder="e.g. Get a free quote" data-sxo="cta" col="col-md-6" help="The main call-to-action button label. Specific verbs convert better than “Submit”." />
                                <x-form.input name="cta_destination" label="CTA Destination" :value="$v('cta_destination')" maxlength="500" placeholder="/contact or https://…" data-sxo="cta_dest" col="col-md-6" help="A site path or a full URL." />
                                <x-form.select name="primary_goal" label="Primary Conversion Goal" :options="\App\Models\SxoPage::GOALS" :value="$v('primary_goal')" placeholder="— Select —" data-sxo="goal" col="col-md-6" />
                                <x-form.select name="secondary_goal" label="Secondary Conversion Goal" :options="\App\Models\SxoPage::GOALS" :value="$v('secondary_goal')" placeholder="— None —" col="col-md-6" />
                                <x-form.textarea name="user_journey" label="User Journey Description" :value="$v('user_journey')" :rows="6" maxlength="3000" data-sxo="journey" placeholder="Where does the visitor come from (search query, device)? What do they need? What should they do next, step by step?" />
                            </div>
                        </div>

                        {{-- ------------------------------------------------------------- LINKS --}}
                        <div class="tab-pane fade" id="sxo-tab-links" role="tabpanel">
                            <div class="row g-4">
                                <x-form.repeater name="internal_links" label="Internal Linking Strategy" add="Add link" :rows="$sxo->internal_links ?? []" help="Links from this page to other pages: descriptive anchor text, the target, and why." :fields="[
                                    ['key' => 'anchor', 'placeholder' => 'Anchor text', 'max' => 255, 'grow' => 2],
                                    ['key' => 'target', 'placeholder' => '/target-page or https://…', 'max' => 500, 'grow' => 2],
                                    ['key' => 'note', 'placeholder' => 'Purpose (optional)', 'max' => 255],
                                ]" />
                                <x-form.repeater name="related_links" label="Related Content Links" add="Add related link" :rows="$sxo->related_links ?? []" help="Related pages shown to visitors. They are also printed as relatedLink structured data." :fields="[
                                    ['key' => 'title', 'placeholder' => 'Title', 'max' => 255, 'grow' => 2],
                                    ['key' => 'url', 'placeholder' => '/related-page or https://…', 'max' => 500, 'grow' => 2],
                                ]" />
                            </div>
                        </div>

                        {{-- ------------------------------------------------------------- MEDIA --}}
                        <div class="tab-pane fade" id="sxo-tab-media" role="tabpanel">
                            <div class="row g-4">
                                <x-form.repeater name="image_alt_text" label="Image Alt Text" add="Add image" :rows="$sxo->image_alt_text ?? []" help="Planned alt text per image: describe what the image shows, not “image of”. Use it as the reference when editing the page." :fields="[
                                    ['key' => 'image', 'placeholder' => 'Image file name or URL', 'max' => 255, 'grow' => 2],
                                    ['key' => 'alt', 'placeholder' => 'Alt text', 'max' => 255, 'grow' => 3],
                                ]" />
                                <x-form.textarea name="accessibility_notes" label="Accessibility Notes" :value="$v('accessibility_notes')" :rows="5" maxlength="3000" data-sxo="a11y" placeholder="Colour contrast, keyboard navigation, focus states, form labels, ARIA, captions…" />
                            </div>
                        </div>

                        {{-- ------------------------------------------------------------ VITALS --}}
                        <div class="tab-pane fade" id="sxo-tab-vitals" role="tabpanel">
                            @if(! $editing)
                                <div class="llmo-empty sxo-empty">Save the page first – Core Web Vitals appear here once real visitors have loaded it.</div>
                            @else
                                <p class="small text-muted mb-3">Measured in real visitors' browsers over the last {{ $days }} days (75th percentile). These are <strong>not editable</strong> – they cannot be faked and should be improved by fixing the page, not by typing a number.</p>
                                @if(empty($vitals))
                                    <div class="sxo-empty">No field data yet. @unless($sxo->monitor_vitals) Monitoring is switched off for this page. @else Data appears after the first visits. @endunless</div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle sxo-vitals">
                                            <thead><tr><th>Audience</th>@foreach(\App\Models\SxoPage::VITALS as $m => $meta)<th>{{ $meta[3] }} <small class="text-muted d-block fw-normal">≤ {{ $m === 'cls' ? $meta[0] : ($meta[0] / 1000).' s' }} good</small></th>@endforeach</tr></thead>
                                            <tbody>
                                            @foreach(['all' => 'All visitors', 'mobile' => 'Mobile', 'desktop' => 'Desktop'] as $d => $dl)
                                                <tr><th scope="row">{{ $dl }}</th>
                                                    @foreach(\App\Models\SxoPage::VITALS as $m => $meta)<td><x-vital-badge :metric="$m" :data="$vitals[$d][$m] ?? null" /></td>@endforeach
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="form-text">Hover a value for the sample size. Fewer than 10 visits is a low sample – treat it as a hint only.</div>
                                @endif
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <a class="btn btn-sm btn-light border" target="_blank" rel="noopener" href="https://pagespeed.web.dev/analysis?url={{ urlencode($pageUrl) }}"><i class="bi bi-box-arrow-up-right me-1"></i> Test in PageSpeed Insights</a>
                                    <a class="btn btn-sm btn-light border" target="_blank" rel="noopener" href="https://search.google.com/search-console/core-web-vitals"><i class="bi bi-box-arrow-up-right me-1"></i> Search Console report</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.sxo.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                        <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="seo-side">
                <div class="card">
                    <div class="card-header"><h5>SXO checklist</h5><span class="badge" data-score>0%</span></div>
                    <div class="card-body"><ul class="seo-check" data-checklist></ul></div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
