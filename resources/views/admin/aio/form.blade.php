@extends('layouts.admin')
@php
    $editing = $aio->exists;
    $v = fn (string $k, $d = null) => old($k, $aio->{$k} ?? $d);
    $tabHasError = fn (array $keys) => collect($keys)->contains(fn ($k) => $errors->has($k) || $errors->has($k.'.*'));
    $heading = $editing ? 'Edit AIO – '.$aio->page_name : 'Add AIO page';
@endphp
@section('title', $heading)
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.aio.index') }}">AIO Management</a></li>@endsection

@section('content')
{{-- Styles live inside #main so they also load when the admin swaps pages without a full reload. --}}
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/aio.css') }}?v={{ @filemtime(public_path('assets/backend/css/aio.css')) ?: 1 }}">

<form method="POST" class="seo-form aio-form" data-aio-form novalidate
      action="{{ $editing ? route('admin.aio.update', $aio) : route('admin.aio.store') }}">
    @csrf @if($editing) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header">
                    <div><h5>{{ $heading }}</h5><small class="text-muted">AI-friendly structure and machine-readable information for this page.</small></div>
                </div>
                <div class="card-body">
                    <div class="alert alert-info py-2 small"><i class="bi bi-info-circle me-1"></i> This data is printed as schema.org JSON-LD on the page and listed in <a href="{{ route('llms') }}" target="_blank" rel="noopener">/llms.txt</a>. It helps machines understand the page – <strong>it does not guarantee that any AI system will use or cite it</strong>.</div>

                    <ul class="nav seo-tabs mb-4" role="tablist">
                        @foreach([
                            'content' => ['AI Content', 'bi-cpu', ['page_name','page_path','ai_content_title','ai_content_summary','ai_overview_description','primary_ai_topic','ai_context_keywords','content_classification','content_category','content_update_frequency']],
                            'structure' => ['Structure', 'bi-list-check', ['ai_friendly_intro','key_takeaways','important_facts','machine_readable_summary']],
                            'entities' => ['Entities', 'bi-diagram-3', ['entity_description','entity_relationships','knowledge_graph_entities']],
                            'rules' => ['Instructions & Sources', 'bi-shield-check', ['ai_content_instructions','source_attribution']],
                        ] as $key => [$label, $icon, $fields])
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" type="button" data-bs-toggle="pill" data-bs-target="#aio-tab-{{ $key }}" role="tab">
                                    <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                                    @if($tabHasError($fields))<span class="seo-dot"></span>@endif
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        {{-- ---------------------------------------------------------- CONTENT --}}
                        <div class="tab-pane fade show active" id="aio-tab-content" role="tabpanel">
                            <div class="row g-3">
                                <x-form.input name="page_name" label="Page name" :value="$v('page_name')" :required="true" placeholder="e.g. Services" maxlength="120" col="col-md-5" help="Only used inside the admin." />
                                <div class="col-md-7">
                                    <label for="f_page_path" class="form-label">Page path <span class="text-red">*</span></label>
                                    <input type="text" name="page_path" id="f_page_path" list="aio-known-pages" value="{{ $v('page_path') }}" maxlength="191" placeholder="/services" autocomplete="off" spellcheck="false" data-page-path
                                           class="form-control @error('page_path') is-invalid @enderror">
                                    <datalist id="aio-known-pages">@foreach($knownPages as $path => $name)<option value="{{ $path }}">{{ $name }}</option>@endforeach</datalist>
                                    @error('page_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text">The page this information describes.</div>
                                </div>
                                <x-form.input name="ai_content_title" label="AI Content Title" :value="$v('ai_content_title')" maxlength="255" placeholder="A clear, descriptive title for machines" data-aio="title" />
                                <x-form.textarea name="ai_content_summary" label="AI Content Summary" :value="$v('ai_content_summary')" :rows="3" maxlength="2000" data-aio="summary" placeholder="What this page is and who it is for, in plain language." help="Ideal: 30–100 words. Used as the page description and in /llms.txt." />
                                <x-form.textarea name="ai_overview_description" label="AI Overview Description" :value="$v('ai_overview_description')" :rows="3" maxlength="2000" placeholder="A slightly longer overview an AI could use to describe the page." help="Printed as the page abstract." />
                                <x-form.input name="primary_ai_topic" label="Primary AI Topic" :value="$v('primary_ai_topic')" maxlength="255" placeholder="e.g. Laravel web development" data-aio="topic" />
                                <x-form.tags name="ai_context_keywords" label="AI Context Keywords" :value="$v('ai_context_keywords', [])" placeholder="Type a keyword and press Enter or comma" help="Words and phrases that give the page context." />
                                <x-form.select name="content_classification" label="Content Classification" :options="\App\Models\AioPage::CLASSIFICATIONS" :value="$v('content_classification')" placeholder="— Select —" col="col-md-4" data-aio="class" />
                                <x-form.select name="content_category" label="Content Category" :options="\App\Models\AioPage::CATEGORIES" :value="$v('content_category')" placeholder="— Select —" col="col-md-4" data-aio="category" />
                                <x-form.select name="content_update_frequency" label="Content Update Frequency" :options="\App\Models\AioPage::FREQUENCIES" :value="$v('content_update_frequency')" placeholder="— Select —" col="col-md-4" data-aio="freq" />
                                <div class="col-12">
                                    <input type="hidden" name="is_active" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_is_active" name="is_active" value="1" @checked(old('is_active', $aio->is_active ?? true))>
                                        <label class="form-check-label" for="sw_is_active">Active (print the structured data and list in /llms.txt)</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- --------------------------------------------------------- STRUCTURE --}}
                        <div class="tab-pane fade" id="aio-tab-structure" role="tabpanel">
                            <div class="row g-4">
                                <x-form.textarea name="ai_friendly_intro" label="AI-Friendly Introduction" :value="$v('ai_friendly_intro')" :rows="4" maxlength="3000" placeholder="Start with the answer: who/what this is, in two or three clear sentences." help="Stored for your content team – use it as the opening paragraph of the page." />
                                <x-form.repeater name="key_takeaways" label="Key Takeaways" add="Add takeaway" :rows="$aio->key_takeaways ?? []" help="The main points, one per row (the first 5 appear in /llms.txt)." :fields="[['type' => 'textarea', 'placeholder' => 'A key takeaway', 'max' => 500, 'grow' => 3]]" />
                                <x-form.repeater name="important_facts" label="Important Facts" add="Add fact" :rows="$aio->important_facts ?? []" help="Verifiable facts about the topic, one per row." :fields="[['placeholder' => 'e.g. Based in Ahmedabad, India', 'max' => 500, 'grow' => 3]]" />
                                <x-form.textarea name="machine_readable_summary" label="Machine Readable Summary" :value="$v('machine_readable_summary')" :rows="4" maxlength="3000" class="font-monospace" spellcheck="false" placeholder="type: service page; topic: Laravel development; audience: small businesses; location: India" help="A compact, plain, structured line or two – printed as the page's disambiguating description." />
                            </div>
                        </div>

                        {{-- ----------------------------------------------------------- ENTITIES --}}
                        <div class="tab-pane fade" id="aio-tab-entities" role="tabpanel">
                            <div class="row g-4">
                                <x-form.textarea name="entity_description" label="Entity Description" :value="$v('entity_description')" :rows="4" maxlength="2000" placeholder="Describe the main person, company, product or concept this page is about." help="Printed as the description of the primary AI topic." />
                                <x-form.repeater name="entity_relationships" label="Entity Relationships" add="Add relationship" :rows="$aio->entity_relationships ?? []" help="Subject → relation → related entity, e.g. Hardik Prajapati → founded → HP Web Studio." :fields="[
                                    ['key' => 'entity', 'placeholder' => 'Entity', 'max' => 255, 'grow' => 2],
                                    ['key' => 'relation', 'placeholder' => 'Relation (e.g. founded, works with)', 'max' => 120, 'grow' => 2],
                                    ['key' => 'related', 'placeholder' => 'Related entity', 'max' => 255, 'grow' => 2],
                                ]" />
                                <x-form.repeater name="knowledge_graph_entities" label="Knowledge Graph Entities" add="Add entity" :rows="$aio->knowledge_graph_entities ?? []" help="Named things the page is about. Add a Wikipedia / Wikidata / official profile URL to help machines identify them." :fields="[
                                    ['key' => 'name', 'placeholder' => 'Entity name', 'max' => 255, 'grow' => 2],
                                    ['key' => 'type', 'type' => 'select', 'placeholder' => 'Type', 'options' => \App\Models\AioPage::entityOptions()],
                                    ['key' => 'url', 'type' => 'url', 'placeholder' => 'Identifying URL (optional)', 'max' => 500, 'grow' => 2],
                                ]" />
                            </div>
                        </div>

                        {{-- ------------------------------------------------------------- RULES --}}
                        <div class="tab-pane fade" id="aio-tab-rules" role="tabpanel">
                            <div class="row g-4">
                                <x-form.textarea name="ai_content_instructions" label="AI Content Instructions" :value="$v('ai_content_instructions')" :rows="4" maxlength="2000" placeholder="e.g. Please attribute to Hardik Prajapati and link to this page. Prices are in INR and change yearly." help="Plain-language guidance for AI systems that read /llms.txt. It is a request, not an access control." />
                                <x-form.repeater name="source_attribution" label="Source Attribution" add="Add source" :rows="$aio->source_attribution ?? []" help="Where the information comes from. Sources with a URL are cited in the page data." :fields="[
                                    ['key' => 'name', 'placeholder' => 'Source name', 'max' => 255, 'grow' => 2],
                                    ['key' => 'url', 'type' => 'url', 'placeholder' => 'https://… (optional)', 'max' => 500, 'grow' => 2],
                                    ['key' => 'note', 'placeholder' => 'Licence / note (optional)', 'max' => 255],
                                ]" />
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.aio.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                        <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="seo-side">
                <div class="card mb-4">
                    <div class="card-header"><h5>AI summary preview</h5></div>
                    <div class="card-body">
                        <div class="aio-card">
                            <div class="aio-card-title" data-pv-title></div>
                            <div class="aio-card-text" data-pv-text></div>
                            <ul class="aio-card-list" data-pv-list></ul>
                            <div class="aio-card-meta"><span class="badge badge-soft-primary" data-pv-class></span> <span class="badge badge-soft-secondary" data-pv-category></span> <span class="badge badge-soft-secondary" data-pv-freq></span></div>
                        </div>
                        <div class="seo-meters">
                            <div><span>Summary</span><div class="seo-meter"><i data-meter="summary"></i></div><small data-count="summary">0 words</small></div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><h5>AIO checklist</h5><span class="badge" data-score>0%</span></div>
                    <div class="card-body"><ul class="seo-check" data-checklist></ul></div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
