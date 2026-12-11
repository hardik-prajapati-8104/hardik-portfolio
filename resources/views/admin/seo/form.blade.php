@extends('layouts.admin')
@php
    $editing = $seo->exists;
    $isDefault = $editing && $seo->isDefault();
    $v = fn (string $k, $d = null) => old($k, $seo->{$k} ?? $d);
    $robotsSel = (array) old('meta_robots', $seo->meta_robots ?? []);
    $meta = old('custom_meta_tags', $seo->custom_meta_tags ?? []);
    $hreflang = old('hreflang', $seo->hreflang ?? []);
    $tabHasError = fn (array $keys) => collect($keys)->contains(fn ($k) => $errors->has($k) || $errors->has($k.'.*'));
@endphp
@section('title', $isDefault ? 'Site-wide SEO defaults' : ($editing ? 'Edit SEO – '.$seo->page_name : 'Add SEO page'))
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.seo.index') }}">SEO Management</a></li>@endsection

@section('content')
{{-- Styles live inside #main so they also load when the admin swaps pages without a full reload. --}}
<link rel="stylesheet" href="{{ url('public/assets/backend/lib/codemirror/codemirror.min.css') }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">

<form method="POST" class="seo-form" data-seo-form data-site-url="{{ url('/') }}" data-default="{{ $isDefault ? 1 : 0 }}"
      action="{{ $editing ? route('admin.seo.update', $seo) : route('admin.seo.store') }}" novalidate>
    @csrf @if($editing) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header">
                    <div>
                        <h5>{{ $isDefault ? 'Site-wide SEO defaults' : ($editing ? 'Edit SEO – '.$seo->page_name : 'Add SEO page') }}</h5>
                        <small class="text-muted">
                            @if($isDefault) Used for every page that leaves a field empty. @else Anything left empty falls back to the site-wide defaults. @endif
                        </small>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="nav seo-tabs mb-4" role="tablist">
                        @foreach([
                            'basic' => ['Basic', 'bi-search', ['page_name','page_path','seo_title','meta_description','focus_keyword','search_intent','seo_slug','breadcrumb_title']],
                            'keywords' => ['Keywords', 'bi-tags', ['meta_keywords','secondary_keywords']],
                            'meta' => ['Meta info', 'bi-person-badge', ['meta_author','meta_publisher','meta_language','meta_copyright']],
                            'robots' => ['Robots', 'bi-robot', ['meta_robots','max_snippet','max_image_preview','max_video_preview']],
                            'canonical' => ['Canonical & Languages', 'bi-link-45deg', ['canonical_url','canonical_override','pagination_canonical','hreflang']],
                            'sitemap' => ['Sitemap', 'bi-diagram-3', ['sitemap_priority','sitemap_changefreq']],
                            'advanced' => ['Advanced', 'bi-code-slash', ['custom_meta_tags','head_scripts']],
                        ] as $key => [$label, $icon, $fields])
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" type="button" data-bs-toggle="pill" data-bs-target="#seo-tab-{{ $key }}" role="tab">
                                    <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                                    @if($tabHasError($fields))<span class="seo-dot" title="This tab has errors"></span>@endif
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        {{-- ---------------------------------------------------------------- BASIC --}}
                        <div class="tab-pane fade show active" id="seo-tab-basic" role="tabpanel">
                            <div class="row g-3">
                                @if($isDefault)
                                    <input type="hidden" name="page_name" value="Site-wide defaults">
                                    <input type="hidden" name="page_path" value="*">
                                    <div class="col-12"><div class="alert alert-info mb-0 py-2"><i class="bi bi-info-circle me-1"></i> These are the <strong>site-wide defaults</strong>. They apply to every page that does not set its own value.</div></div>
                                @else
                                    <x-form.input name="page_name" label="Page name" :value="$v('page_name')" :required="true" placeholder="e.g. About" maxlength="120" col="col-md-5" help="Only used inside the admin." />
                                    <div class="col-md-7">
                                        <label for="f_page_path" class="form-label">Page path <span class="text-red">*</span></label>
                                        <input type="text" name="page_path" id="f_page_path" list="seo-known-pages" value="{{ $v('page_path') }}" maxlength="191" placeholder="/about"
                                               class="form-control @error('page_path') is-invalid @enderror" data-page-path autocomplete="off" spellcheck="false">
                                        <datalist id="seo-known-pages">
                                            @foreach($knownPages as $path => $name)<option value="{{ $path }}">{{ $name }}</option>@endforeach
                                        </datalist>
                                        @error('page_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        <div class="form-text">The URL of the page, starting with “/”. Pick one from the list or type your own.</div>
                                    </div>
                                @endif

                                <x-form.input name="seo_title" label="SEO Title" :value="$v('seo_title')" placeholder="Page title shown in Google" maxlength="255" data-seo="title" help="Ideal length: 30–60 characters." />
                                <x-form.textarea name="meta_description" label="Meta Description" :value="$v('meta_description')" :rows="3" maxlength="500" placeholder="Short summary shown under the title in search results" data-seo="description" help="Ideal length: 70–160 characters." />
                                <x-form.input name="focus_keyword" label="Focus Keyword" :value="$v('focus_keyword')" placeholder="Main keyword this page should rank for" maxlength="120" data-seo="focus" col="col-md-6" />
                                <x-form.select name="search_intent" label="Search Intent" :options="\App\Models\SeoPage::INTENTS" :value="$v('search_intent')" placeholder="— Select —" col="col-md-6" />
                                @unless($isDefault)
                                    <x-form.input name="seo_slug" label="SEO Slug" :value="$v('seo_slug')" placeholder="e.g. web-developer-ahmedabad" maxlength="120" data-seo="slug" col="col-md-6" help="Optional short alias – visiting /your-slug redirects (301) to this page." />
                                @endunless
                                <x-form.input name="breadcrumb_title" label="Breadcrumb Title" :value="$v('breadcrumb_title')" placeholder="e.g. About" maxlength="120" data-seo="crumb" :col="$isDefault ? 'col-md-6' : 'col-md-6'" help="Used in the breadcrumb structured data (Home › this title)." />
                                @unless($isDefault)
                                    <div class="col-12">
                                        <input type="hidden" name="is_active" value="0">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" id="sw_is_active" name="is_active" value="1" @checked(old('is_active', $seo->is_active ?? true))>
                                            <label class="form-check-label" for="sw_is_active">Active (output these tags on the website)</label>
                                        </div>
                                    </div>
                                @endunless
                            </div>
                        </div>

                        {{-- ------------------------------------------------------------- KEYWORDS --}}
                        <div class="tab-pane fade" id="seo-tab-keywords" role="tabpanel">
                            <div class="row g-3">
                                <x-form.tags name="meta_keywords" label="Meta Keywords" :value="$v('meta_keywords', [])" help="Press Enter or comma after each keyword." />
                                <x-form.tags name="secondary_keywords" label="Secondary Keywords" :value="$v('secondary_keywords', [])" help="Supporting keywords for this page (kept for your own reference and the SEO checklist)." />
                            </div>
                        </div>

                        {{-- ------------------------------------------------------------------ META --}}
                        <div class="tab-pane fade" id="seo-tab-meta" role="tabpanel">
                            <div class="row g-3">
                                <x-form.input name="meta_author" label="Meta Author" :value="$v('meta_author')" placeholder="Hardik Prajapati" maxlength="120" col="col-md-6" />
                                <x-form.input name="meta_publisher" label="Meta Publisher" :value="$v('meta_publisher')" placeholder="Publisher / company name" maxlength="120" col="col-md-6" />
                                <x-form.select name="meta_language" label="Meta Language" :options="\App\Models\SeoPage::LANGUAGES" :value="$v('meta_language')" placeholder="— Select —" col="col-md-6" help="Also sets the lang attribute of the page." />
                                <x-form.input name="meta_copyright" label="Meta Copyright" :value="$v('meta_copyright')" :placeholder="'© '.date('Y').' Hardik Prajapati'" maxlength="160" col="col-md-6" />
                            </div>
                        </div>

                        {{-- ----------------------------------------------------------------- ROBOTS --}}
                        <div class="tab-pane fade" id="seo-tab-robots" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Quick settings</label>
                                    <div class="seo-toggles">
                                        <label class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" data-robot-toggle="index"><span class="form-check-label">Index <small>(allow search engines to list this page)</small></span></label>
                                        <label class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" data-robot-toggle="follow"><span class="form-check-label">Follow <small>(follow links on this page)</small></span></label>
                                        <label class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" data-robot-toggle="noarchive"><span class="form-check-label">No Archive <small>(no cached copy)</small></span></label>
                                        <label class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" data-robot-toggle="noimageindex"><span class="form-check-label">No Image Index <small>(don't index images)</small></span></label>
                                    </div>
                                </div>
                                <x-form.multiselect name="meta_robots" label="Meta Robots" :options="\App\Models\SeoPage::ROBOTS" :value="$robotsSel" help="Index / NoIndex and Follow / NoFollow exclude each other. Leave everything empty to use the defaults (index, follow)." />
                                <x-form.input type="number" name="max_snippet" label="Max Snippet" :value="$v('max_snippet')" min="-1" max="10000" placeholder="-1" col="col-md-4" help="Max characters in the text snippet. -1 = no limit, 0 = none." />
                                <x-form.select name="max_image_preview" label="Max Image Preview" :options="\App\Models\SeoPage::IMAGE_PREVIEW" :value="$v('max_image_preview')" placeholder="— Not set —" col="col-md-4" help="Largest image preview allowed." />
                                <x-form.input type="number" name="max_video_preview" label="Max Video Preview" :value="$v('max_video_preview')" min="-1" max="3600" placeholder="-1" col="col-md-4" help="Max seconds of video preview. -1 = no limit." />
                                <div class="col-12"><div class="seo-robots-out"><span>Output:</span> <code data-robots-output>—</code></div></div>
                            </div>
                        </div>

                        {{-- -------------------------------------------------------------- CANONICAL --}}
                        <div class="tab-pane fade" id="seo-tab-canonical" role="tabpanel">
                            <div class="row g-3">
                                <x-form.input type="url" name="canonical_url" label="Canonical URL" :value="$v('canonical_url')" placeholder="https://example.com/page" maxlength="500" col="col-md-6" help="Leave empty to use the page's own URL." />
                                <x-form.input type="url" name="canonical_override" label="Canonical URL Override" :value="$v('canonical_override')" placeholder="https://example.com/preferred-page" maxlength="500" col="col-md-6" help="Wins over the Canonical URL – use when this page duplicates another one." />
                                <x-form.select name="pagination_canonical" label="Pagination Canonical" :options="\App\Models\SeoPage::PAGINATION" :value="$v('pagination_canonical', 'self')" :required="true" col="col-md-6" />

                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label mb-0">Hreflang Languages</label>
                                        <button type="button" class="btn btn-sm btn-light border" data-repeater-add="hreflang"><i class="bi bi-plus-lg me-1"></i> Add language</button>
                                    </div>
                                    <div class="seo-repeater" data-repeater="hreflang">
                                        @foreach($hreflang as $i => $row)
                                            <div class="seo-row" data-row>
                                                <select name="hreflang[{{ $i }}][lang]" class="form-select @error('hreflang.'.$i.'.lang') is-invalid @enderror" style="max-width:240px">
                                                    <option value="">— Language —</option>
                                                    <option value="x-default" @selected(($row['lang'] ?? '') === 'x-default')>x-default (fallback)</option>
                                                    @foreach(\App\Models\SeoPage::LANGUAGES as $code => $name)<option value="{{ $code }}" @selected(($row['lang'] ?? '') === $code)>{{ $name }} ({{ $code }})</option>@endforeach
                                                </select>
                                                <input type="url" name="hreflang[{{ $i }}][url]" value="{{ $row['url'] ?? '' }}" class="form-control @error('hreflang.'.$i.'.url') is-invalid @enderror" placeholder="https://example.com/hi/page">
                                                <button type="button" class="btn btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button>
                                                @error('hreflang.'.$i.'.lang')<div class="invalid-feedback d-block w-100">{{ $message }}</div>@enderror
                                                @error('hreflang.'.$i.'.url')<div class="invalid-feedback d-block w-100">{{ $message }}</div>@enderror
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="form-text">Alternate versions of this page in other languages (also added to the sitemap).</div>
                                    <template data-template="hreflang">
                                        <div class="seo-row" data-row>
                                            <select name="hreflang[__INDEX__][lang]" class="form-select" style="max-width:240px">
                                                <option value="">— Language —</option>
                                                <option value="x-default">x-default (fallback)</option>
                                                @foreach(\App\Models\SeoPage::LANGUAGES as $code => $name)<option value="{{ $code }}">{{ $name }} ({{ $code }})</option>@endforeach
                                            </select>
                                            <input type="url" name="hreflang[__INDEX__][url]" class="form-control" placeholder="https://example.com/hi/page">
                                            <button type="button" class="btn btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- ---------------------------------------------------------------- SITEMAP --}}
                        <div class="tab-pane fade" id="seo-tab-sitemap" role="tabpanel">
                            <div class="row g-3">
                                @if($isDefault)
                                    <input type="hidden" name="sitemap_include" value="0">
                                    <div class="col-12"><div class="alert alert-info mb-0 py-2"><i class="bi bi-info-circle me-1"></i> The defaults row is never listed in the sitemap; these values are the starting point for new pages.</div></div>
                                @else
                                    <div class="col-12">
                                        <input type="hidden" name="sitemap_include" value="0">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" id="sw_sitemap_include" name="sitemap_include" value="1" @checked(old('sitemap_include', $seo->sitemap_include ?? true))>
                                            <label class="form-check-label" for="sw_sitemap_include">Sitemap Inclusion <small class="text-muted">– list this page in <a href="{{ route('sitemap') }}" target="_blank" rel="noopener">/sitemap.xml</a></small></label>
                                        </div>
                                        <div class="form-text">NoIndex pages and pages whose canonical points to another URL are skipped automatically.</div>
                                    </div>
                                @endif
                                <x-form.select name="sitemap_priority" label="Sitemap Priority" :options="\App\Models\SeoPage::priorities()" :value="number_format((float) $v('sitemap_priority', 0.5), 1)" :required="true" col="col-md-6" help="1.0 = most important page of the site." />
                                <x-form.select name="sitemap_changefreq" label="Sitemap Change Frequency" :options="array_combine(\App\Models\SeoPage::CHANGEFREQ, array_map('ucfirst', \App\Models\SeoPage::CHANGEFREQ))" :value="$v('sitemap_changefreq', 'monthly')" :required="true" col="col-md-6" help="How often the content of this page usually changes." />
                            </div>
                        </div>

                        {{-- --------------------------------------------------------------- ADVANCED --}}
                        <div class="tab-pane fade" id="seo-tab-advanced" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label mb-0">Custom Meta Tags</label>
                                        <button type="button" class="btn btn-sm btn-light border" data-repeater-add="meta"><i class="bi bi-plus-lg me-1"></i> Add meta tag</button>
                                    </div>
                                    <div class="seo-repeater" data-repeater="meta">
                                        @foreach($meta as $i => $row)
                                            <div class="seo-row" data-row>
                                                <select name="custom_meta_tags[{{ $i }}][type]" class="form-select" style="max-width:150px">
                                                    @foreach(\App\Models\SeoPage::META_TAG_TYPES as $t => $tl)<option value="{{ $t }}" @selected(($row['type'] ?? 'name') === $t)>{{ $tl }}</option>@endforeach
                                                </select>
                                                <input type="text" name="custom_meta_tags[{{ $i }}][key]" value="{{ $row['key'] ?? '' }}" class="form-control @error('custom_meta_tags.'.$i.'.key') is-invalid @enderror" placeholder="e.g. theme-color" style="max-width:240px">
                                                <input type="text" name="custom_meta_tags[{{ $i }}][content]" value="{{ $row['content'] ?? '' }}" class="form-control @error('custom_meta_tags.'.$i.'.content') is-invalid @enderror" placeholder="content">
                                                <button type="button" class="btn btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button>
                                                @error('custom_meta_tags.'.$i.'.key')<div class="invalid-feedback d-block w-100">{{ $message }}</div>@enderror
                                                @error('custom_meta_tags.'.$i.'.content')<div class="invalid-feedback d-block w-100">{{ $message }}</div>@enderror
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="form-text">Printed as <code>&lt;meta name="…" content="…"&gt;</code> (or property / http-equiv / itemprop).</div>
                                    <template data-template="meta">
                                        <div class="seo-row" data-row>
                                            <select name="custom_meta_tags[__INDEX__][type]" class="form-select" style="max-width:150px">
                                                @foreach(\App\Models\SeoPage::META_TAG_TYPES as $t => $tl)<option value="{{ $t }}">{{ $tl }}</option>@endforeach
                                            </select>
                                            <input type="text" name="custom_meta_tags[__INDEX__][key]" class="form-control" placeholder="e.g. theme-color" style="max-width:240px">
                                            <input type="text" name="custom_meta_tags[__INDEX__][content]" class="form-control" placeholder="content">
                                            <button type="button" class="btn btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </template>
                                </div>

                                <div class="col-12">
                                    <label for="f_head_scripts" class="form-label">Custom Head Scripts</label>
                                    @if(! $canScripts)
                                        <div class="alert alert-warning py-2"><i class="bi bi-lock me-1"></i> You can view these scripts but not change them (needs the “seo.scripts” permission).</div>
                                    @endif
                                    <textarea name="head_scripts" id="f_head_scripts" rows="10" spellcheck="false" data-code-editor @readonly(! $canScripts)
                                              class="form-control font-monospace @error('head_scripts') is-invalid @enderror"
                                              placeholder="<!-- e.g. Google Analytics, Search Console verification, JSON-LD -->">{{ old('head_scripts', $seo->head_scripts) }}</textarea>
                                    @error('head_scripts')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    <div class="form-text">Printed as-is inside <code>&lt;head&gt;</code>. Only add code you trust – it runs on every visit.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.seo.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                        <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ------------------------------------------------------------------ live preview --}}
        <div class="col-xl-4">
            <div class="seo-side">
                <div class="card mb-4">
                    <div class="card-header"><h5>Search preview</h5></div>
                    <div class="card-body">
                        <div class="serp" data-serp>
                            <div class="serp-url" data-serp-url></div>
                            <div class="serp-title" data-serp-title></div>
                            <div class="serp-desc" data-serp-desc></div>
                        </div>
                        <div class="seo-meters">
                            <div><span>Title</span><div class="seo-meter"><i data-meter="title"></i></div><small data-count="title">0</small></div>
                            <div><span>Description</span><div class="seo-meter"><i data-meter="description"></i></div><small data-count="description">0</small></div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><h5>SEO checklist</h5><span class="badge" data-score>0%</span></div>
                    <div class="card-body"><ul class="seo-check" data-checklist></ul></div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
