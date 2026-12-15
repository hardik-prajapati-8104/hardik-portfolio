@extends('layouts.admin')
@php
    $editing = $entry->exists;
    $v = fn (string $k, $d = null) => old($k, $entry->{$k} ?? $d);
    $date = fn (string $k) => old($k, $entry->{$k}?->format('Y-m-d'));
    $tabHasError = fn (array $keys) => collect($keys)->contains(fn ($k) => $errors->has($k) || $errors->has($k.'.*'));
    $heading = $editing ? 'Edit schema – '.$entry->schema_name : 'Add schema';
    $type = old('schema_type', $entry->schema_type ?: 'WebPage');
    $placement = old('placement', $entry->placement ?: 'page');
    $msgs = $entry->validation_messages ?? [];
    $stCls = ['valid' => 'badge-soft-success', 'warnings' => 'badge-soft-warning', 'invalid' => 'badge-soft-danger', 'pending' => 'badge-soft-secondary'];
@endphp
@section('title', $heading)
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.schema.index') }}">Schema Markup</a></li>@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/schema.css') }}?v={{ @filemtime(public_path('assets/backend/css/schema.css')) ?: 1 }}">

<form method="POST" class="seo-form schema-form" data-schema-form novalidate data-preview-url="{{ route('admin.schema.preview') }}"
      action="{{ $editing ? route('admin.schema.update', $entry) : route('admin.schema.store') }}">
    @csrf @if($editing) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header"><div><h5>{{ $heading }}</h5><small class="text-muted">Generate, edit and validate one JSON-LD block.</small></div></div>
                <div class="card-body">
                    <ul class="nav seo-tabs mb-4" role="tablist">
                        @foreach([
                            'basics' => ['Basics', 'bi-card-heading', ['schema_name','schema_type','placement','page_path','schema_description','schema_url','schema_id']],
                            'details' => ['Details', 'bi-person-badge', ['author_name','publisher_name','image_url','date_published','date_modified','same_as']],
                            'content' => ['Type content', 'bi-list-check', ['faq_items','howto_steps','breadcrumb_items']],
                            'advanced' => ['Advanced', 'bi-code-slash', ['additional_properties','custom_jsonld','custom_only']],
                            'preview' => ['Preview & validation', 'bi-shield-check', []],
                        ] as $key => [$label, $icon, $fields])
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" type="button" data-bs-toggle="pill" data-bs-target="#sch-tab-{{ $key }}" role="tab" @if($key === 'preview') data-preview-tab @endif>
                                    <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                                    @if($tabHasError($fields))<span class="seo-dot"></span>@endif
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        {{-- ------------------------------------------------------------ BASICS --}}
                        <div class="tab-pane fade show active" id="sch-tab-basics" role="tabpanel">
                            <div class="row g-3">
                                <x-form.input name="schema_name" label="Schema Name" :value="$v('schema_name')" :required="true" maxlength="150" placeholder="e.g. About page profile" col="col-md-6" help="Used as the name (or headline for articles)." />
                                <div class="col-md-6">
                                    <label for="f_schema_type" class="form-label">Schema Type <span class="text-red">*</span></label>
                                    <select name="schema_type" id="f_schema_type" data-schema-type class="form-select @error('schema_type') is-invalid @enderror">
                                        @foreach(\App\Models\SchemaEntry::TYPES as $t => [$purpose, $siteOk])
                                            <option value="{{ $t }}" data-purpose="{{ $purpose }}" data-site="{{ $siteOk ? 1 : 0 }}" @selected($type === $t)>{{ $t }} – {{ $purpose }}</option>
                                        @endforeach
                                    </select>
                                    @error('schema_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text" data-type-hint></div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Where should it appear? <span class="text-red">*</span></label>
                                    <div class="schema-placement">
                                        <label class="form-check"><input class="form-check-input" type="radio" name="placement" value="page" @checked($placement === 'page')> <span>One page</span></label>
                                        <label class="form-check" data-site-option><input class="form-check-input" type="radio" name="placement" value="site" @checked($placement === 'site')> <span>All pages (site-wide)</span></label>
                                    </div>
                                    @error('placement')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    <div class="form-text">Do not add every schema type to every page. Only WebSite, Person, Organization and ProfessionalService can be site-wide.</div>
                                </div>
                                <div class="col-12" data-path-box>
                                    <label for="f_page_path" class="form-label">Page <span class="text-red">*</span></label>
                                    <input type="text" name="page_path" id="f_page_path" list="schema-known-pages" value="{{ $v('page_path') }}" maxlength="191" placeholder="/about" autocomplete="off" spellcheck="false" data-page-path
                                           class="form-control @error('page_path') is-invalid @enderror">
                                    <datalist id="schema-known-pages">@foreach($knownPages as $path => $name)<option value="{{ $path }}">{{ $name }}</option>@endforeach</datalist>
                                    @error('page_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <x-form.textarea name="schema_description" label="Schema Description" :value="$v('schema_description')" :rows="3" maxlength="2000" help="One or two plain sentences describing the entity or page." />
                                <x-form.input name="schema_url" label="Schema URL" :value="$v('schema_url')" maxlength="500" placeholder="/about or https://…" col="col-md-6" help="The canonical URL this markup describes." />
                                <x-form.input name="schema_id" label="Schema ID (@id)" :value="$v('schema_id')" maxlength="500" placeholder="#person or https://example.com/#person" col="col-md-6" help="A stable identifier so other markup can reference this entity." />
                            </div>
                        </div>

                        {{-- ----------------------------------------------------------- DETAILS --}}
                        <div class="tab-pane fade" id="sch-tab-details" role="tabpanel">
                            <div class="row g-3">
                                <x-form.input name="author_name" label="Author Name" :value="$v('author_name')" maxlength="150" placeholder="Hardik Prajapati" col="col-md-6" />
                                <x-form.input name="publisher_name" label="Publisher Name" :value="$v('publisher_name')" maxlength="150" placeholder="Your brand or company" col="col-md-6" />
                                <x-form.input name="image_url" label="Image URL" :value="$v('image_url')" maxlength="500" placeholder="/public/assets/img/photo.jpg or https://…" help="Use a real, crawlable image (at least 1200 px wide for articles)." />
                                <x-form.input type="date" name="date_published" label="Date Published" :value="$date('date_published')" col="col-md-6" />
                                <x-form.input type="date" name="date_modified" label="Date Modified" :value="$date('date_modified')" col="col-md-6" />
                                <x-form.repeater name="same_as" label="SameAs URLs" add="Add profile" :rows="$entry->same_as ?? []" help="Official profiles of the same entity (LinkedIn, GitHub, X…)." :fields="[['placeholder' => 'https://www.linkedin.com/in/…', 'max' => 500]]" />
                            </div>
                        </div>

                        {{-- ------------------------------------------------------ TYPE CONTENT --}}
                        <div class="tab-pane fade" id="sch-tab-content" role="tabpanel">
                            <div class="sxo-empty schema-none" data-type-panel-none>The <strong data-type-name></strong> type needs nothing extra here. Use the Basics and Details tabs.</div>
                            <div data-type-panel="BreadcrumbList">
                                <x-form.repeater name="breadcrumb_items" label="Breadcrumb items" add="Add level" :rows="$entry->breadcrumb_items ?? []" help="In order, from Home to the current page. The last item may have no URL." :fields="[
                                    ['key' => 'name', 'placeholder' => 'Name', 'max' => 150],
                                    ['key' => 'url', 'placeholder' => '/path or https://…', 'max' => 500, 'grow' => 2],
                                ]" />
                            </div>
                            <div data-type-panel="FAQPage">
                                <x-form.repeater name="faq_items" label="Questions and answers" add="Add question" :rows="$entry->faq_items ?? []" help="Only mark up Q&A that is visible on the page." :fields="[
                                    ['key' => 'question', 'placeholder' => 'Question', 'max' => 300, 'grow' => 2],
                                    ['key' => 'answer', 'type' => 'textarea', 'placeholder' => 'Answer (plain text)', 'max' => 3000, 'grow' => 3],
                                ]" />
                            </div>
                            <div data-type-panel="HowTo">
                                <x-form.repeater name="howto_steps" label="Steps" add="Add step" :rows="$entry->howto_steps ?? []" help="In order. Each step needs instructions." :fields="[
                                    ['key' => 'name', 'placeholder' => 'Step title (optional)', 'max' => 200],
                                    ['key' => 'text', 'type' => 'textarea', 'placeholder' => 'Instructions', 'max' => 2000, 'grow' => 3],
                                ]" />
                            </div>
                        </div>

                        {{-- ----------------------------------------------------------- ADVANCED --}}
                        <div class="tab-pane fade" id="sch-tab-advanced" role="tabpanel">
                            <div class="row g-4">
                                <x-form.repeater name="additional_properties" label="Additional Properties" add="Add property" :rows="$entry->additional_properties ?? []" help="Any schema.org property for this type, e.g. jobTitle, areaServed, priceRange, duration. A value starting with { or [ is read as JSON." :fields="[
                                    ['key' => 'key', 'placeholder' => 'Property (e.g. jobTitle)', 'max' => 60],
                                    ['key' => 'value', 'type' => 'textarea', 'placeholder' => 'Value', 'max' => 3000, 'grow' => 3],
                                ]" />
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="f_custom_jsonld" class="form-label mb-0">Custom JSON-LD</label>
                                        <div class="d-flex align-items-center gap-2"><small class="text-muted" data-json-state></small><button type="button" class="btn btn-sm btn-light border" data-json-format>Format</button></div>
                                    </div>
                                    <textarea name="custom_jsonld" id="f_custom_jsonld" rows="10" spellcheck="false" maxlength="60000" data-custom-json
                                              class="form-control font-monospace schema-code @error('custom_jsonld') is-invalid @enderror"
                                              placeholder='{ "@@context": "https://schema.org", "@type": "Person", "name": "…" }'>{{ $v('custom_jsonld') }}</textarea>
                                    @error('custom_jsonld')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text">Top-level keys here override the generated ones. Never needed for normal use.</div>
                                    <input type="hidden" name="custom_only" value="0">
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_custom_only" name="custom_only" value="1" @checked(old('custom_only', $entry->custom_only))>
                                        <label class="form-check-label" for="sw_custom_only">Use custom JSON-LD only (ignore the generated fields)</label>
                                    </div>
                                    @error('custom_only')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        {{-- ------------------------------------------------------------ PREVIEW --}}
                        <div class="tab-pane fade" id="sch-tab-preview" role="tabpanel">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <button type="button" class="btn btn-sm btn-primary" data-validate><i class="bi bi-shield-check me-1"></i> Validate now</button>
                                <button type="button" class="btn btn-sm btn-light border" data-copy><i class="bi bi-clipboard me-1"></i> Copy JSON-LD</button>
                                <a class="btn btn-sm btn-light border" target="_blank" rel="noopener" href="https://search.google.com/test/rich-results"><i class="bi bi-box-arrow-up-right me-1"></i> Rich Results Test</a>
                                <a class="btn btn-sm btn-light border" target="_blank" rel="noopener" href="https://validator.schema.org/"><i class="bi bi-box-arrow-up-right me-1"></i> Schema.org validator</a>
                                <span class="badge ms-auto" data-result-badge></span>
                            </div>
                            <div data-result-messages class="schema-messages mb-3"></div>
                            <pre class="schema-json" data-json-preview tabindex="0">{{ $builtJson ?? '// Click “Validate now” to generate the JSON-LD from the form.' }}</pre>
                            <div class="form-text">The preview is built from the current form values, saved or not. Saving validates again; invalid entries are stored but never printed on the site.</div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.schema.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                        <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="seo-side">
                <div class="card">
                    <div class="card-header"><h5>Status</h5>
                        <span class="badge {{ $stCls[$entry->validation_status ?: 'pending'] ?? '' }}" data-side-badge>{{ \App\Models\SchemaEntry::STATUSES[$entry->validation_status ?: 'pending'] }}</span>
                    </div>
                    <div class="card-body">
                        <input type="hidden" name="is_active" value="0">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="sw_is_active" name="is_active" value="1" @checked(old('is_active', $entry->is_active ?? true))>
                            <label class="form-check-label" for="sw_is_active">Active (print on the site)</label>
                        </div>
                        <ul class="seo-check" data-side-messages>
                            @foreach(($msgs['errors'] ?? []) as $m)<li class="todo err"><i class="bi bi-x-circle-fill"></i> {{ $m }}</li>@endforeach
                            @foreach(($msgs['warnings'] ?? []) as $m)<li class="todo"><i class="bi bi-exclamation-triangle-fill"></i> {{ $m }}</li>@endforeach
                            @if($editing && empty($msgs['errors']) && empty($msgs['warnings']))<li class="ok"><i class="bi bi-check-circle-fill"></i> No problems found.</li>@endif
                        </ul>
                        @if(! $editing)<p class="small text-muted mb-0">Open “Preview &amp; validation” to check the markup before saving.</p>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
