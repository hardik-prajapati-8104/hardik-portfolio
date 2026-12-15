@extends('layouts.admin')
@php
    $editing = $aeo->exists;
    $v = fn (string $k, $d = null) => old($k, $aeo->{$k} ?? $d);
    $secondary = old('secondary_questions', $aeo->secondary_questions ?? []);
    $faqs = old('faqs', $aeo->faqs ?? []);
    $paa = old('people_also_ask', $aeo->people_also_ask ?? []);
    $howTo = old('how_to', $aeo->how_to ?? []);
    $tabHasError = fn (array $keys) => collect($keys)->contains(fn ($k) => $errors->has($k) || $errors->has($k.'.*'));
    $heading = $editing ? 'Edit AEO – '.$aeo->page_name : 'Add AEO page';
@endphp
@section('title', $heading)
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.aeo.index') }}">AEO Management</a></li>@endsection

@section('content')
{{-- Styles live inside #main so they also load when the admin swaps pages without a full reload. --}}
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/aeo.css') }}?v={{ @filemtime(public_path('assets/backend/css/aeo.css')) ?: 1 }}">

<form method="POST" class="seo-form aeo-form" data-aeo-form novalidate
      action="{{ $editing ? route('admin.aeo.update', $aeo) : route('admin.aeo.store') }}">
    @csrf @if($editing) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header">
                    <div><h5>{{ $heading }}</h5><small class="text-muted">Write the answers people (and answer engines, voice assistants and AI search) are looking for on this page.</small></div>
                </div>
                <div class="card-body">
                    <ul class="nav seo-tabs mb-4" role="tablist">
                        @foreach([
                            'question' => ['Question', 'bi-question-circle', ['page_name','page_path','primary_question','secondary_questions','question_intent','voice_search_query','conversational_keywords']],
                            'answer' => ['Answer', 'bi-chat-square-text', ['direct_answer','short_answer','detailed_answer','answer_format','featured_snippet_target','answer_summary','answer_source']],
                            'faq' => ['FAQ', 'bi-patch-question', ['faqs']],
                            'paa' => ['People Also Ask', 'bi-people', ['people_also_ask']],
                            'howto' => ['How-To', 'bi-list-ol', ['how_to']],
                        ] as $key => [$label, $icon, $fields])
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" type="button" data-bs-toggle="pill" data-bs-target="#aeo-tab-{{ $key }}" role="tab">
                                    <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                                    @if($tabHasError($fields))<span class="seo-dot"></span>@endif
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        {{-- ----------------------------------------------------------- QUESTION --}}
                        <div class="tab-pane fade show active" id="aeo-tab-question" role="tabpanel">
                            <div class="row g-3">
                                <x-form.input name="page_name" label="Page name" :value="$v('page_name')" :required="true" placeholder="e.g. Services" maxlength="120" col="col-md-5" help="Only used inside the admin." />
                                <div class="col-md-7">
                                    <label for="f_page_path" class="form-label">Page path <span class="text-red">*</span></label>
                                    <input type="text" name="page_path" id="f_page_path" list="aeo-known-pages" value="{{ $v('page_path') }}" maxlength="191" placeholder="/services" autocomplete="off" spellcheck="false" data-page-path
                                           class="form-control @error('page_path') is-invalid @enderror">
                                    <datalist id="aeo-known-pages">@foreach($knownPages as $path => $name)<option value="{{ $path }}">{{ $name }}</option>@endforeach</datalist>
                                    @error('page_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text">The page these answers belong to – the structured data is printed on this URL.</div>
                                </div>

                                <x-form.input name="primary_question" label="Primary User Question" :value="$v('primary_question')" placeholder="e.g. How much does a business website cost in India?" maxlength="255" data-aeo="question" help="Write it exactly as a person would ask it. End with a question mark." />

                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label mb-0">Secondary Questions</label>
                                        <button type="button" class="btn btn-sm btn-light border" data-repeater-add="secondary"><i class="bi bi-plus-lg me-1"></i> Add question</button>
                                    </div>
                                    <div class="seo-repeater" data-repeater="secondary">
                                        @foreach($secondary as $i => $q)
                                            <div class="seo-row" data-row>
                                                <input type="text" name="secondary_questions[]" value="{{ $q }}" class="form-control @error('secondary_questions.'.$i) is-invalid @enderror" maxlength="255" placeholder="Related question">
                                                <button type="button" class="btn btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button>
                                                @error('secondary_questions.'.$i)<div class="invalid-feedback d-block w-100">{{ $message }}</div>@enderror
                                            </div>
                                        @endforeach
                                    </div>
                                    <template data-template="secondary">
                                        <div class="seo-row" data-row>
                                            <input type="text" name="secondary_questions[]" class="form-control" maxlength="255" placeholder="Related question">
                                            <button type="button" class="btn btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </template>
                                </div>

                                <x-form.select name="question_intent" label="Question Intent" :options="\App\Models\AeoPage::INTENTS" :value="$v('question_intent')" placeholder="— Select —" col="col-md-6" />
                                <x-form.input name="voice_search_query" label="Voice Search Query" :value="$v('voice_search_query')" placeholder="e.g. Hey Google, how much does a website cost?" maxlength="255" col="col-md-6" help="How someone would say it out loud (reference for your content)." />
                                <x-form.tags name="conversational_keywords" label="Conversational Keywords" :value="$v('conversational_keywords', [])" placeholder="e.g. how much does, near me, best way to" help="Natural-language phrases. Press Enter or comma after each." />
                                <div class="col-12">
                                    <input type="hidden" name="is_active" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_is_active" name="is_active" value="1" @checked(old('is_active', $aeo->is_active ?? true))>
                                        <label class="form-check-label" for="sw_is_active">Active (print the structured data on the website)</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- -------------------------------------------------------------- ANSWER --}}
                        <div class="tab-pane fade" id="aeo-tab-answer" role="tabpanel">
                            <div class="row g-3">
                                <x-form.textarea name="direct_answer" label="Direct Answer" :value="$v('direct_answer')" :rows="3" maxlength="1000" data-aeo="direct" placeholder="Answer the primary question in 40–60 words, in the first sentence if you can." help="This is the text answer engines lift. Ideal: 40–60 words." />
                                <x-form.textarea name="short_answer" label="Short Answer" :value="$v('short_answer')" :rows="2" maxlength="400" data-aeo="short" placeholder="One or two sentences (voice assistants read this)." help="Ideal: up to 30 words." />
                                <x-form.textarea name="detailed_answer" label="Detailed Answer" :value="$v('detailed_answer')" :rows="10" placeholder="Full explanation…" />
                                <x-form.select name="answer_format" label="Answer Format" :options="\App\Models\AeoPage::FORMATS" :value="$v('answer_format')" placeholder="— Select —" col="col-md-6" data-aeo="format" />
                                <x-form.select name="featured_snippet_target" label="Featured Snippet Target" :options="\App\Models\AeoPage::SNIPPETS" :value="$v('featured_snippet_target')" placeholder="— Select —" col="col-md-6" data-aeo="snippet" />
                                <x-form.textarea name="answer_summary" label="Answer Summary" :value="$v('answer_summary')" :rows="3" maxlength="600" data-aeo="summary" placeholder="A neutral summary of everything this page answers." help="Printed as the page abstract in the structured data." />
                                <x-form.input type="url" name="answer_source" label="Answer Source / Reference" :value="$v('answer_source')" placeholder="https://example.com/study-or-reference" maxlength="500" help="Optional. A trustworthy page that backs up the answer (added as a citation)." />
                            </div>
                        </div>

                        {{-- ----------------------------------------------------------------- FAQ --}}
                        <div class="tab-pane fade" id="aeo-tab-faq" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div><label class="form-label mb-0">FAQ Questions &amp; Answers</label><div class="form-text mt-0">Printed as FAQPage structured data.</div></div>
                                <button type="button" class="btn btn-sm btn-light border" data-repeater-add="faqs"><i class="bi bi-plus-lg me-1"></i> Add FAQ</button>
                            </div>
                            <div class="seo-repeater aeo-blocks" data-repeater="faqs" data-editor-rows>
                                @foreach($faqs as $i => $row)
                                    <div class="aeo-block" data-row>
                                        <div class="aeo-block-head"><span class="aeo-num"></span><button type="button" class="btn btn-sm btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button></div>
                                        <input type="text" name="faqs[{{ $i }}][question]" value="{{ $row['question'] ?? '' }}" class="form-control mb-2 @error('faqs.'.$i.'.question') is-invalid @enderror" maxlength="255" placeholder="FAQ question">
                                        @error('faqs.'.$i.'.question')<div class="invalid-feedback d-block mb-2">{{ $message }}</div>@enderror
                                        <textarea name="faqs[{{ $i }}][answer]" class="form-control" rows="4" data-faq-editor placeholder="FAQ answer">{{ $row['answer'] ?? '' }}</textarea>
                                        @error('faqs.'.$i.'.answer')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>
                                @endforeach
                            </div>
                            <template data-template="faqs">
                                <div class="aeo-block" data-row>
                                    <div class="aeo-block-head"><span class="aeo-num"></span><button type="button" class="btn btn-sm btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button></div>
                                    <input type="text" name="faqs[__INDEX__][question]" class="form-control mb-2" maxlength="255" placeholder="FAQ question">
                                    <textarea name="faqs[__INDEX__][answer]" class="form-control" rows="4" data-faq-editor placeholder="FAQ answer"></textarea>
                                </div>
                            </template>
                            <div class="aeo-empty" data-empty-for="faqs">No FAQs yet – add the questions your visitors ask most.</div>
                        </div>

                        {{-- ----------------------------------------------------- PEOPLE ALSO ASK --}}
                        <div class="tab-pane fade" id="aeo-tab-paa" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div><label class="form-label mb-0">People Also Ask Questions</label><div class="form-text mt-0">Questions Google shows under “People also ask”, with a short answer. Answered ones are added to the FAQPage data.</div></div>
                                <button type="button" class="btn btn-sm btn-light border" data-repeater-add="paa"><i class="bi bi-plus-lg me-1"></i> Add question</button>
                            </div>
                            <div class="seo-repeater aeo-blocks" data-repeater="paa">
                                @foreach($paa as $i => $row)
                                    <div class="aeo-block" data-row>
                                        <div class="aeo-block-head"><span class="aeo-num"></span><button type="button" class="btn btn-sm btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button></div>
                                        <input type="text" name="people_also_ask[{{ $i }}][question]" value="{{ $row['question'] ?? '' }}" class="form-control mb-2 @error('people_also_ask.'.$i.'.question') is-invalid @enderror" maxlength="255" placeholder="Question">
                                        @error('people_also_ask.'.$i.'.question')<div class="invalid-feedback d-block mb-2">{{ $message }}</div>@enderror
                                        <textarea name="people_also_ask[{{ $i }}][answer]" class="form-control @error('people_also_ask.'.$i.'.answer') is-invalid @enderror" rows="2" maxlength="1000" placeholder="Short answer (optional)">{{ $row['answer'] ?? '' }}</textarea>
                                        @error('people_also_ask.'.$i.'.answer')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>
                                @endforeach
                            </div>
                            <template data-template="paa">
                                <div class="aeo-block" data-row>
                                    <div class="aeo-block-head"><span class="aeo-num"></span><button type="button" class="btn btn-sm btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button></div>
                                    <input type="text" name="people_also_ask[__INDEX__][question]" class="form-control mb-2" maxlength="255" placeholder="Question">
                                    <textarea name="people_also_ask[__INDEX__][answer]" class="form-control" rows="2" maxlength="1000" placeholder="Short answer (optional)"></textarea>
                                </div>
                            </template>
                            <div class="aeo-empty" data-empty-for="paa">Nothing added yet.</div>
                        </div>

                        {{-- --------------------------------------------------------------- HOW-TO --}}
                        <div class="tab-pane fade" id="aeo-tab-howto" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div><label class="form-label mb-0">How-To Instructions</label><div class="form-text mt-0">Ordered steps – printed as HowTo structured data.</div></div>
                                <button type="button" class="btn btn-sm btn-light border" data-repeater-add="howto"><i class="bi bi-plus-lg me-1"></i> Add step</button>
                            </div>
                            <div class="seo-repeater aeo-blocks" data-repeater="howto">
                                @foreach($howTo as $i => $row)
                                    <div class="aeo-block" data-row>
                                        <div class="aeo-block-head"><span class="aeo-num"></span>
                                            <span class="ms-auto d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-light border btn-icon" data-row-up aria-label="Move up"><i class="bi bi-arrow-up"></i></button>
                                                <button type="button" class="btn btn-sm btn-light border btn-icon" data-row-down aria-label="Move down"><i class="bi bi-arrow-down"></i></button>
                                                <button type="button" class="btn btn-sm btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button>
                                            </span></div>
                                        <input type="text" name="how_to[{{ $i }}][title]" value="{{ $row['title'] ?? '' }}" class="form-control mb-2 @error('how_to.'.$i.'.title') is-invalid @enderror" maxlength="255" placeholder="Step title (optional)">
                                        <textarea name="how_to[{{ $i }}][text]" class="form-control @error('how_to.'.$i.'.text') is-invalid @enderror" rows="3" maxlength="2000" placeholder="What to do in this step">{{ $row['text'] ?? '' }}</textarea>
                                        @error('how_to.'.$i.'.text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>
                                @endforeach
                            </div>
                            <template data-template="howto">
                                <div class="aeo-block" data-row>
                                    <div class="aeo-block-head"><span class="aeo-num"></span>
                                        <span class="ms-auto d-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-light border btn-icon" data-row-up aria-label="Move up"><i class="bi bi-arrow-up"></i></button>
                                            <button type="button" class="btn btn-sm btn-light border btn-icon" data-row-down aria-label="Move down"><i class="bi bi-arrow-down"></i></button>
                                            <button type="button" class="btn btn-sm btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button>
                                        </span></div>
                                    <input type="text" name="how_to[__INDEX__][title]" class="form-control mb-2" maxlength="255" placeholder="Step title (optional)">
                                    <textarea name="how_to[__INDEX__][text]" class="form-control" rows="3" maxlength="2000" placeholder="What to do in this step"></textarea>
                                </div>
                            </template>
                            <div class="aeo-empty" data-empty-for="howto">No steps yet.</div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.aeo.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                        <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="seo-side">
                <div class="card mb-4">
                    <div class="card-header"><h5>Answer preview</h5></div>
                    <div class="card-body">
                        <div class="aeo-snippet">
                            <div class="aeo-snippet-q" data-pv-question></div>
                            <div class="aeo-snippet-a" data-pv-answer></div>
                            <ol class="aeo-snippet-list" data-pv-list hidden></ol>
                            <div class="aeo-snippet-meta"><span class="badge badge-soft-primary" data-pv-format></span> <span class="badge badge-soft-secondary" data-pv-snippet></span></div>
                        </div>
                        <div class="seo-meters">
                            <div><span>Direct</span><div class="seo-meter"><i data-meter="direct"></i></div><small data-count="direct">0 words</small></div>
                            <div><span>Short</span><div class="seo-meter"><i data-meter="short"></i></div><small data-count="short">0 words</small></div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header"><h5>AEO checklist</h5><span class="badge" data-score>0%</span></div>
                    <div class="card-body"><ul class="seo-check" data-checklist></ul></div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
