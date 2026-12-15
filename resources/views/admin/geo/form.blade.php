@extends('layouts.admin')
@php
    $editing = $geo->exists;
    $v = fn (string $k, $d = null) => old($k, $geo->{$k} ?? $d);
    $date = fn (string $k) => old($k, optional($geo->{$k})->format('Y-m-d'));
    $tabHasError = fn (array $keys) => collect($keys)->contains(fn ($k) => $errors->has($k) || $errors->has($k.'.*'));
    $heading = $editing ? 'Edit GEO – '.$geo->page_name : 'Add GEO page';
@endphp
@section('title', $heading)
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.geo.index') }}">GEO Management</a></li>@endsection

@section('content')
{{-- Styles live inside #main so they also load when the admin swaps pages without a full reload. --}}
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/geo.css') }}?v={{ @filemtime(public_path('assets/backend/css/geo.css')) ?: 1 }}">

<form method="POST" class="seo-form geo-form" data-geo-form novalidate
      action="{{ $editing ? route('admin.geo.update', $geo) : route('admin.geo.store') }}">
    @csrf @if($editing) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header">
                    <div><h5>{{ $heading }}</h5><small class="text-muted">Generative Engine Optimization – make this page understandable, useful and citable for AI search.</small></div>
                </div>
                <div class="card-body">
                    <div class="alert alert-info py-2 small"><i class="bi bi-info-circle me-1"></i> Original information, verifiable facts, clear authorship, useful explanations and authoritative references matter most. <strong>No field or markup guarantees that an AI engine will cite your page.</strong></div>

                    <ul class="nav seo-tabs mb-4" role="tablist">
                        @foreach([
                            'topic' => ['Topic & Entity', 'bi-bullseye', ['page_name','page_path','primary_topic','entity_name','entity_type','brand_identity','topic_authority']],
                            'summary' => ['Summaries & Author', 'bi-card-text', ['content_summary','ai_overview_summary','expert_author','content_freshness_date','last_verified_date']],
                            'facts' => ['Facts & Insights', 'bi-lightbulb', ['key_facts','unique_insights','statistics','citation_statements']],
                            'sources' => ['Evidence & Sources', 'bi-patch-check', ['supporting_evidence','trusted_sources','reference_urls']],
                            'semantic' => ['Semantics', 'bi-diagram-2', ['related_entities','contextual_keywords','semantic_topics']],
                        ] as $key => [$label, $icon, $fields])
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" type="button" data-bs-toggle="pill" data-bs-target="#geo-tab-{{ $key }}" role="tab">
                                    <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                                    @if($tabHasError($fields))<span class="seo-dot"></span>@endif
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        {{-- ----------------------------------------------------------- TOPIC --}}
                        <div class="tab-pane fade show active" id="geo-tab-topic" role="tabpanel">
                            <div class="row g-3">
                                <x-form.input name="page_name" label="Page name" :value="$v('page_name')" :required="true" placeholder="e.g. About" maxlength="120" col="col-md-5" help="Only used inside the admin." />
                                <div class="col-md-7">
                                    <label for="f_page_path" class="form-label">Page path <span class="text-red">*</span></label>
                                    <input type="text" name="page_path" id="f_page_path" list="geo-known-pages" value="{{ $v('page_path') }}" maxlength="191" placeholder="/about" autocomplete="off" spellcheck="false" data-page-path
                                           class="form-control @error('page_path') is-invalid @enderror">
                                    <datalist id="geo-known-pages">@foreach($knownPages as $path => $name)<option value="{{ $path }}">{{ $name }}</option>@endforeach</datalist>
                                    @error('page_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text">The page these details describe – structured data is printed on this URL.</div>
                                </div>
                                <x-form.input name="primary_topic" label="Primary Topic" :value="$v('primary_topic')" maxlength="255" placeholder="e.g. Custom website development for small businesses" data-geo="topic" help="The one subject this page should be known for." />
                                <x-form.input name="entity_name" label="Entity Name" :value="$v('entity_name')" maxlength="255" placeholder="e.g. Hardik Prajapati" data-geo="entity" col="col-md-6" help="The person, company, product or service the page is about." />
                                <x-form.select name="entity_type" label="Entity Type" :options="\App\Models\GeoPage::entityOptions()" :value="$v('entity_type')" placeholder="— Select —" col="col-md-6" data-geo="etype" />
                                <x-form.input name="brand_identity" label="Brand / Personal Identity" :value="$v('brand_identity')" maxlength="255" placeholder="e.g. HP Web Studio" col="col-md-6" help="The name people know you by, if different from the entity name." />
                                <x-form.select name="topic_authority" label="Topic Authority" :options="\App\Models\GeoPage::AUTHORITY" :value="$v('topic_authority')" placeholder="— Select —" col="col-md-6" data-geo="authority" help="Be honest – how do you know this topic?" />
                                <div class="col-12">
                                    <input type="hidden" name="is_active" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_is_active" name="is_active" value="1" @checked(old('is_active', $geo->is_active ?? true))>
                                        <label class="form-check-label" for="sw_is_active">Active (print the structured data on the website)</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- --------------------------------------------------------- SUMMARIES --}}
                        <div class="tab-pane fade" id="geo-tab-summary" role="tabpanel">
                            <div class="row g-3">
                                <x-form.textarea name="content_summary" label="Content Summary" :value="$v('content_summary')" :rows="4" maxlength="2000" data-geo="summary" placeholder="What this page covers, in plain language." help="Printed as the page description." />
                                <x-form.textarea name="ai_overview_summary" label="AI Overview Summary" :value="$v('ai_overview_summary')" :rows="4" maxlength="1000" data-geo="overview" placeholder="A self-contained, factual summary an AI could quote (30–80 words)." help="Write it so it makes sense on its own, without the rest of the page." />
                                <x-form.textarea name="expert_author" label="Expert Author Information" :value="$v('expert_author')" :rows="4" maxlength="2000" data-geo="author" placeholder="Hardik Prajapati&#10;Full-stack developer with 10+ years building Laravel sites for small businesses…" help="First line = author name. The lines after it = credentials / short bio." />
                                <x-form.input type="date" name="content_freshness_date" label="Content Freshness Date" :value="$date('content_freshness_date')" :max="now()->format('Y-m-d')" col="col-md-6" help="When the content was last meaningfully updated." />
                                <x-form.input type="date" name="last_verified_date" label="Last Verified Date" :value="$date('last_verified_date')" :max="now()->format('Y-m-d')" col="col-md-6" data-geo="verified" help="When you last checked every fact on the page." />
                            </div>
                        </div>

                        {{-- ----------------------------------------------------------- FACTS --}}
                        <div class="tab-pane fade" id="geo-tab-facts" role="tabpanel">
                            <div class="row g-4">
                                <x-form.repeater name="key_facts" label="Key Facts" add="Add fact" :rows="$geo->key_facts ?? []" help="Short, verifiable statements (one fact each)." :fields="[['placeholder' => 'e.g. Projects are delivered in 3–6 weeks.', 'max' => 500, 'grow' => 3]]" />
                                <x-form.repeater name="unique_insights" label="Unique Insights" add="Add insight" :rows="$geo->unique_insights ?? []" help="Original observations, lessons or findings that only you can offer." :fields="[['type' => 'textarea', 'placeholder' => 'What did you learn or discover that others don’t say?', 'max' => 1000, 'grow' => 3]]" />
                                <x-form.repeater name="statistics" label="Statistics & Data" add="Add statistic" :rows="$geo->statistics ?? []" help="Numbers with a label and, ideally, where they come from." :fields="[
                                    ['key' => 'label', 'placeholder' => 'Label (e.g. Average load time)', 'max' => 255, 'grow' => 2],
                                    ['key' => 'value', 'placeholder' => 'Value (e.g. 1.2 s)', 'max' => 120],
                                    ['key' => 'source', 'type' => 'url', 'placeholder' => 'Source URL (optional)', 'max' => 500, 'grow' => 2],
                                ]" />
                                <x-form.repeater name="citation_statements" label="Citation-Worthy Statements" add="Add statement" :rows="$geo->citation_statements ?? []" help="Clear, self-contained sentences you would be happy to see quoted." :fields="[['type' => 'textarea', 'placeholder' => 'A precise, quotable sentence.', 'max' => 500, 'grow' => 3]]" />
                            </div>
                        </div>

                        {{-- --------------------------------------------------------- SOURCES --}}
                        <div class="tab-pane fade" id="geo-tab-sources" role="tabpanel">
                            <div class="row g-4">
                                <x-form.repeater name="supporting_evidence" label="Supporting Evidence" add="Add evidence" :rows="$geo->supporting_evidence ?? []" help="Case studies, results, screenshots, tests, certificates…" :fields="[
                                    ['key' => 'text', 'type' => 'textarea', 'placeholder' => 'Describe the evidence', 'max' => 1000, 'grow' => 3],
                                    ['key' => 'url', 'type' => 'url', 'placeholder' => 'Link (optional)', 'max' => 500, 'grow' => 2],
                                ]" />
                                <x-form.repeater name="trusted_sources" label="Trusted Sources" add="Add source" :rows="$geo->trusted_sources ?? []" help="Authoritative publishers or institutions you rely on – cited in the page data." :fields="[
                                    ['key' => 'name', 'placeholder' => 'Source name', 'max' => 255, 'grow' => 2],
                                    ['key' => 'url', 'type' => 'url', 'placeholder' => 'https://…', 'max' => 500, 'grow' => 3],
                                ]" />
                                <x-form.repeater name="reference_urls" label="Reference URLs" add="Add URL" :rows="$geo->reference_urls ?? []" help="Further reading that backs up the page – cited in the page data." :fields="[['type' => 'url', 'placeholder' => 'https://…', 'max' => 500, 'grow' => 3]]" />
                            </div>
                        </div>

                        {{-- -------------------------------------------------------- SEMANTICS --}}
                        <div class="tab-pane fade" id="geo-tab-semantic" role="tabpanel">
                            <div class="row g-3">
                                <x-form.tags name="related_entities" label="Related Entities" :value="$v('related_entities', [])" placeholder="e.g. Laravel, Google Search Console" help="People, tools, organisations or places connected to the page. Press Enter or comma." />
                                <x-form.tags name="contextual_keywords" label="Contextual Keywords" :value="$v('contextual_keywords', [])" placeholder="Words and phrases that give the topic context" help="Natural phrases, not keyword stuffing." />
                                <x-form.tags name="semantic_topics" label="Semantic Topics" :value="$v('semantic_topics', [])" placeholder="Broader / neighbouring topics" help="The wider subject areas this page belongs to." />
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.geo.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                        <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="seo-side">
                <div class="card mb-4">
                    <div class="card-header"><h5>AI overview preview</h5></div>
                    <div class="card-body">
                        <div class="geo-overview">
                            <div class="geo-overview-head"><i class="bi bi-stars"></i> <span data-pv-topic></span></div>
                            <div class="geo-overview-text" data-pv-text></div>
                            <ul class="geo-overview-facts" data-pv-facts></ul>
                            <div class="geo-overview-meta"><span class="badge badge-soft-primary" data-pv-entity></span> <span class="badge badge-soft-secondary" data-pv-authority></span> <span class="badge badge-soft-secondary" data-pv-sources></span></div>
                        </div>
                        <div class="seo-meters">
                            <div><span>Overview</span><div class="seo-meter"><i data-meter="overview"></i></div><small data-count="overview">0 words</small></div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><h5>GEO checklist</h5><span class="badge" data-score>0%</span></div>
                    <div class="card-body"><ul class="seo-check" data-checklist></ul></div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
