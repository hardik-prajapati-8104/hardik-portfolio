@extends('layouts.admin')
@php
    $v = fn (string $k, $d = null) => old($k, $llmo->{$k} ?? $d);
    $flag = fn (string $k) => (bool) old($k, $llmo->{$k} ?? \App\Models\LlmoSetting::DEFAULTS[$k] ?? false);
    $verified = old('last_content_verification', optional($llmo->last_content_verification)->format('Y-m-d'));
    $policy = (array) old('bot_policy', $llmo->bot_policy ?? []);
    $tabHasError = fn (array $keys) => collect($keys)->contains(fn ($k) => $errors->has($k) || $errors->has($k.'.*'));
    $categoryBadge = ['training' => 'badge-soft-danger', 'search' => 'badge-soft-primary', 'user' => 'badge-soft-warning', 'web' => 'badge-soft-secondary'];
    $maxHits = max(1, (int) $stats->max('hits'));
@endphp
@section('title', 'LLMO Management')
@section('crumbs')<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    <a class="btn btn-light btn-sm border" href="{{ route('llms') }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-text me-1"></i> llms.txt</a>
    <a class="btn btn-light btn-sm border" href="{{ route('robots') }}" target="_blank" rel="noopener"><i class="bi bi-robot me-1"></i> robots.txt</a>
    <a class="btn btn-light btn-sm border" href="{{ route('sitemap') }}" target="_blank" rel="noopener"><i class="bi bi-diagram-3 me-1"></i> Sitemap</a>
@endsection

@section('content')
{{-- Styles live inside #main so they also load when the admin swaps pages without a full reload. --}}
<link rel="stylesheet" href="{{ url('public/assets/backend/lib/codemirror/codemirror.min.css') }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/llmo.css') }}?v={{ @filemtime(public_path('assets/backend/css/llmo.css')) ?: 1 }}">

<form method="POST" action="{{ route('admin.llmo.update') }}" class="seo-form llmo-form" data-llmo-form data-pages="{{ json_encode($pages) }}" novalidate>
    @csrf @method('PUT')

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card" data-aos="fade-up">
                <div class="card-header">
                    <div><h5>LLMO Management</h5><small class="text-muted">Organise your information so language models can interpret your website, understand your expertise and find the right content.</small></div>
                </div>
                <div class="card-body">
                    <div class="alert alert-info py-2 small"><i class="bi bi-info-circle me-1"></i> <strong>LLMO does not guarantee inclusion in ChatGPT, Gemini, Claude or other AI answers.</strong> These settings improve content clarity and accessibility – not guaranteed indexing or citations.</div>

                    <ul class="nav seo-tabs mb-4" role="tablist">
                        @foreach([
                            'brand' => ['Brand & Author', 'bi-person-badge', ['llm_content_summary','brand_identity','brand_description','about_author','author_credentials','official_website','content_attribution','last_content_verification']],
                            'topics' => ['Expertise & Topics', 'bi-tags', ['professional_expertise','technical_skills','industry_expertise','core_topics','related_topics']],
                            'entity' => ['Entity, FAQ & Sources', 'bi-diagram-2', ['entity_definition','entity_relationships','faqs','professional_profiles','reference_sources']],
                            'llms' => ['llms.txt', 'bi-file-earmark-text', ['llms_txt_content']],
                            'robots' => ['robots.txt & AI bots', 'bi-robot', ['robots_disallow','ai_crawler_instructions','bot_policy']],
                            'tech' => ['Technical', 'bi-gear', ['identity_type','structured_data_scope']],
                            'monitor' => ['Crawler monitoring', 'bi-activity', []],
                        ] as $key => [$label, $icon, $fields])
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" type="button" data-bs-toggle="pill" data-bs-target="#llmo-tab-{{ $key }}" role="tab">
                                    <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                                    @if($tabHasError($fields))<span class="seo-dot"></span>@endif
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        {{-- ------------------------------------------------------------ BRAND --}}
                        <div class="tab-pane fade show active" id="llmo-tab-brand" role="tabpanel">
                            <div class="row g-3">
                                <x-form.textarea name="llm_content_summary" label="LLM Content Summary" :value="$v('llm_content_summary')" :rows="3" maxlength="2000" data-llmo="summary" placeholder="Who you are, what the website offers and who it is for – in plain language." help="The first thing a language model should know about this website. Ideal: 40–100 words." />
                                <x-form.input name="brand_identity" label="Brand Identity" :value="$v('brand_identity')" maxlength="255" placeholder="e.g. Hardik Prajapati" data-llmo="brand" col="col-md-6" help="The name you want to be known by." />
                                <x-form.input type="url" name="official_website" label="Official Website" :value="$v('official_website')" maxlength="500" placeholder="https://example.com" data-llmo="site" col="col-md-6" help="Your main, canonical website address." />
                                <x-form.textarea name="brand_description" label="Brand Description" :value="$v('brand_description')" :rows="3" maxlength="2000" data-llmo="brand_desc" placeholder="What your brand does, in two or three factual sentences." />
                                <x-form.textarea name="about_author" label="About the Author" :value="$v('about_author')" :rows="4" maxlength="4000" data-llmo="author" placeholder="A short professional bio: background, experience, what you build." />
                                <x-form.textarea name="author_credentials" label="Author Credentials" :value="$v('author_credentials')" :rows="3" maxlength="3000" data-llmo="credentials" placeholder="Degrees, certifications, years of experience, notable clients or projects." help="Only list credentials you can prove." />
                                <x-form.input name="content_attribution" label="Content Attribution" :value="$v('content_attribution')" maxlength="255" placeholder="e.g. Content by Hardik Prajapati – please link back when quoting." col="col-md-8" help="How you would like your content to be credited." />
                                <x-form.input type="date" name="last_content_verification" label="Last Content Verification" :value="$verified" :max="now()->format('Y-m-d')" data-llmo="verified" col="col-md-4" help="When you last checked that the content is accurate." />
                            </div>
                        </div>

                        {{-- ----------------------------------------------------------- TOPICS --}}
                        <div class="tab-pane fade" id="llmo-tab-topics" role="tabpanel">
                            <div class="row g-3">
                                <x-form.tags name="professional_expertise" label="Professional Expertise" :value="$v('professional_expertise', [])" placeholder="e.g. Web development, API design" help="What you are professionally good at. Press Enter or comma after each." />
                                <x-form.tags name="technical_skills" label="Technical Skills" :value="$v('technical_skills', [])" placeholder="e.g. Laravel, PHP, MySQL, JavaScript" help="Languages, frameworks, tools." />
                                <x-form.tags name="industry_expertise" label="Industry Expertise" :value="$v('industry_expertise', [])" placeholder="e.g. E-commerce, Education, Real estate" help="Industries you have worked in." />
                                <x-form.tags name="core_topics" label="Core Topics" :value="$v('core_topics', [])" placeholder="The subjects this website is mainly about" help="3 to 8 topics work best." />
                                <x-form.tags name="related_topics" label="Related Topics" :value="$v('related_topics', [])" placeholder="Neighbouring subjects" help="Adjacent topics that give context." />
                            </div>
                        </div>

                        {{-- ----------------------------------------------------------- ENTITY --}}
                        <div class="tab-pane fade" id="llmo-tab-entity" role="tabpanel">
                            <div class="row g-4">
                                <x-form.textarea name="entity_definition" label="Entity Definition" :value="$v('entity_definition')" :rows="3" maxlength="2000" data-llmo="entity" placeholder="“Hardik Prajapati is a freelance full-stack developer based in India who builds Laravel websites for small businesses.”" help="One clear sentence or two that define who/what the brand is." />
                                <x-form.repeater name="entity_relationships" label="Entity Relationships" add="Add relationship" :rows="$llmo->entity_relationships ?? []" help="Subject → relation → related entity, e.g. Hardik Prajapati → founded → HP Web Studio." :fields="[
                                    ['key' => 'entity', 'placeholder' => 'Entity', 'max' => 255, 'grow' => 2],
                                    ['key' => 'relation', 'placeholder' => 'Relation (e.g. founded, works with)', 'max' => 120, 'grow' => 2],
                                    ['key' => 'related', 'placeholder' => 'Related entity', 'max' => 255, 'grow' => 2],
                                ]" />
                                <x-form.repeater name="faqs" label="Frequently Asked Questions" add="Add FAQ" :rows="$llmo->faqs ?? []" help="Real questions about you or your services, with short factual answers (used in the llms.txt draft)." :fields="[
                                    ['key' => 'question', 'placeholder' => 'Question', 'max' => 255, 'grow' => 2],
                                    ['key' => 'answer', 'type' => 'textarea', 'placeholder' => 'Answer', 'max' => 2000, 'grow' => 3],
                                ]" />
                                <x-form.repeater name="professional_profiles" label="Professional Profiles" add="Add profile" :rows="$llmo->professional_profiles ?? []" help="Your official profiles – printed as sameAs links in the structured data." :fields="[
                                    ['key' => 'platform', 'type' => 'select', 'placeholder' => 'Platform', 'options' => \App\Models\LlmoSetting::PLATFORMS],
                                    ['key' => 'url', 'type' => 'url', 'placeholder' => 'https://…', 'max' => 500, 'grow' => 3],
                                ]" />
                                <x-form.repeater name="reference_sources" label="Reference Sources" add="Add source" :rows="$llmo->reference_sources ?? []" help="Authoritative pages that back up your claims." :fields="[
                                    ['key' => 'name', 'placeholder' => 'Source name', 'max' => 255, 'grow' => 2],
                                    ['key' => 'url', 'type' => 'url', 'placeholder' => 'https://… (optional)', 'max' => 500, 'grow' => 2],
                                    ['key' => 'note', 'placeholder' => 'Note (optional)', 'max' => 255],
                                ]" />
                            </div>
                        </div>

                        {{-- ------------------------------------------------------------ LLMS.TXT --}}
                        <div class="tab-pane fade" id="llmo-tab-llms" role="tabpanel">
                            <div class="row g-3">
                                @if($staticLlms)
                                    <div class="col-12"><div class="alert alert-warning py-2 mb-0"><i class="bi bi-exclamation-triangle me-1"></i> A static <code>public/llms.txt</code> file exists and is served by the web server before this setting. Rename or delete that file to use the content below.</div></div>
                                @endif
                                <div class="col-12">
                                    <input type="hidden" name="llms_enabled" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_llms_enabled" name="llms_enabled" value="1" @checked($flag('llms_enabled'))>
                                        <label class="form-check-label" for="sw_llms_enabled">Publish <a href="{{ route('llms') }}" target="_blank" rel="noopener">/llms.txt</a></label>
                                    </div>
                                    <div class="form-text">llms.txt is a proposed convention: a plain-text Markdown guide to your site for language models. Not every AI system reads it.</div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label for="f_llms_txt_content" class="form-label mb-0">llms.txt Content</label>
                                        <button type="button" class="btn btn-sm btn-light border" data-generate-llms><i class="bi bi-magic me-1"></i> Generate draft from my settings</button>
                                    </div>
                                    <textarea name="llms_txt_content" id="f_llms_txt_content" rows="14" spellcheck="false" data-code-editor="llms" class="form-control font-monospace @error('llms_txt_content') is-invalid @enderror" placeholder="# Brand name&#10;&gt; One-line summary&#10;&#10;## Pages&#10;- [Home](https://example.com/): what it covers">{{ $v('llms_txt_content') }}</textarea>
                                    @error('llms_txt_content')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    <div class="form-text"><strong>Leave empty</strong> to publish an automatic version built from AIO Management. Anything written here is served exactly as typed.</div>
                                </div>
                            </div>
                        </div>

                        {{-- ------------------------------------------------------------- ROBOTS --}}
                        <div class="tab-pane fade" id="llmo-tab-robots" role="tabpanel">
                            <div class="row g-3">
                                @if($staticRobots)
                                    <div class="col-12"><div class="alert alert-info py-2 mb-0"><i class="bi bi-info-circle me-1"></i> <code>public/robots.txt</code> exists. When you save with “Manage robots.txt” on, the file is rewritten from these settings.</div></div>
                                @endif
                                <div class="col-12">
                                    <input type="hidden" name="robots_enabled" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_robots_enabled" name="robots_enabled" value="1" @checked($flag('robots_enabled'))>
                                        <label class="form-check-label" for="sw_robots_enabled">Manage robots.txt</label>
                                    </div>
                                    <input type="hidden" name="robots_include_sitemap" value="0">
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_robots_include_sitemap" name="robots_include_sitemap" value="1" @checked($flag('robots_include_sitemap'))>
                                        <label class="form-check-label" for="sw_robots_include_sitemap">Add a <code>Sitemap:</code> line</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="f_robots_disallow" class="form-label">Blocked paths (all crawlers)</label>
                                    <textarea name="robots_disallow" id="f_robots_disallow" rows="3" spellcheck="false" class="form-control font-monospace @error('robots_disallow') is-invalid @enderror" placeholder="/admin&#10;/private/">{{ $v('robots_disallow') }}</textarea>
                                    @error('robots_disallow')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    <div class="form-text">One path per line, each starting with “/”. Leave empty to allow everything.</div>
                                </div>

                                <div class="col-12">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                        <label class="form-label mb-0">AI Bot Access Policy</label>
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Presets">
                                            <button type="button" class="btn btn-light border" data-preset="default">Default</button>
                                            <button type="button" class="btn btn-light border" data-preset="allow">Allow all</button>
                                            <button type="button" class="btn btn-light border" data-preset="block-training">Block AI training</button>
                                            <button type="button" class="btn btn-light border" data-preset="block-all">Block all AI</button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle llmo-bots">
                                            <thead><tr><th>Crawler</th><th>Purpose</th><th class="text-center">Default</th><th class="text-center">Allow</th><th class="text-center">Block</th></tr></thead>
                                            <tbody>
                                            @foreach(\App\Models\LlmoSetting::BOTS as $token => [$label, $operator, $category])
                                                @php
                                                    $cur = $policy[$token] ?? '';
                                                @endphp
                                                <tr data-bot data-category="{{ $category }}">
                                                    <td><code>{{ $label }}</code><div class="small text-muted">{{ $operator }}</div></td>
                                                    <td><span class="badge {{ $categoryBadge[$category] }}">{{ \App\Models\LlmoSetting::CATEGORY_LABELS[$category] }}</span></td>
                                                    <td class="text-center"><input class="form-check-input" type="radio" name="bot_policy[{{ $token }}]" value="" @checked($cur === '') aria-label="Default for {{ $label }}"></td>
                                                    <td class="text-center"><input class="form-check-input" type="radio" name="bot_policy[{{ $token }}]" value="allow" @checked($cur === 'allow') aria-label="Allow {{ $label }}"></td>
                                                    <td class="text-center"><input class="form-check-input" type="radio" name="bot_policy[{{ $token }}]" value="block" @checked($cur === 'block') aria-label="Block {{ $label }}"></td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="form-text">“Default” prints nothing for that crawler (it follows the rules for all crawlers). robots.txt is a request that well-behaved crawlers honour – it is not access control. Blocking AI <em>search</em> bots can reduce your visibility in those products.</div>
                                </div>

                                <div class="col-12">
                                    <label for="f_ai_crawler_instructions" class="form-label">Custom AI Crawler Instructions</label>
                                    <textarea name="ai_crawler_instructions" id="f_ai_crawler_instructions" rows="8" spellcheck="false" data-code-editor="robots" class="form-control font-monospace @error('ai_crawler_instructions') is-invalid @enderror" placeholder="User-agent: GPTBot&#10;Disallow: /private/&#10;&#10;# Crawl-delay: 10">{{ $v('ai_crawler_instructions') }}</textarea>
                                    @error('ai_crawler_instructions')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    <div class="form-text">Extra robots.txt lines added after the generated rules. Only User-agent, Allow, Disallow, Crawl-delay and Sitemap lines (or # comments) are accepted.</div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">robots.txt preview <small class="text-muted">(last saved settings)</small></label>
                                    <pre class="llmo-preview">{{ $robotsPreview }}</pre>
                                </div>
                            </div>
                        </div>

                        {{-- -------------------------------------------------------------- TECH --}}
                        <div class="tab-pane fade" id="llmo-tab-tech" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-12">
                                    <h6 class="mb-2">XML sitemap</h6>
                                    <input type="hidden" name="sitemap_enabled" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_sitemap_enabled" name="sitemap_enabled" value="1" @checked($flag('sitemap_enabled'))>
                                        <label class="form-check-label" for="sw_sitemap_enabled">Publish <a href="{{ route('sitemap') }}" target="_blank" rel="noopener">/sitemap.xml</a> <span class="text-muted">– {{ $sitemapUrls }} {{ \Illuminate\Support\Str::plural('page', $sitemapUrls) }} included</span></label>
                                    </div>
                                    <div class="form-text">Choose which pages are listed in SEO Management → Sitemap.</div>
                                    @if($staticSitemap)<div class="alert alert-warning py-2 mt-2 mb-0"><i class="bi bi-exclamation-triangle me-1"></i> A static <code>public/sitemap.xml</code> exists and is served instead.</div>@endif
                                </div>
                                <div class="col-12">
                                    <h6 class="mb-2">Canonical URLs</h6>
                                    <input type="hidden" name="force_canonical_host" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_force_canonical_host" name="force_canonical_host" value="1" @checked($flag('force_canonical_host'))>
                                        <label class="form-check-label" for="sw_force_canonical_host">Always use the Official Website as the canonical address</label>
                                    </div>
                                    <div class="form-text">Canonical links and sitemap addresses use the scheme and host of your Official Website (for example always <code>https://www.…</code>), so duplicates on other hosts are not indexed separately. Needs the Official Website field to be filled. Page-specific canonical URLs set in SEO Management are not changed.</div>
                                </div>
                                <div class="col-12">
                                    <h6 class="mb-2">Structured data</h6>
                                    <input type="hidden" name="structured_data_enabled" value="0">
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_structured_data_enabled" name="structured_data_enabled" value="1" @checked($flag('structured_data_enabled'))>
                                        <label class="form-check-label" for="sw_structured_data_enabled">Print brand / author JSON-LD (Person or Organization + WebSite)</label>
                                    </div>
                                    <div class="row g-3">
                                        <x-form.select name="identity_type" label="Identity type" :options="\App\Models\LlmoSetting::IDENTITY_TYPES" :value="$v('identity_type', 'person')" :required="true" col="col-md-6" />
                                        <x-form.select name="structured_data_scope" label="Where to print it" :options="\App\Models\LlmoSetting::SCOPES" :value="$v('structured_data_scope', 'home')" :required="true" col="col-md-6" />
                                    </div>
                                    <div class="form-text mt-2">Uses Brand Identity, Official Website, Brand Description, Professional Profiles (sameAs) and your expertise tags (knowsAbout). Page-level data from SEO, AEO, GEO and AIO is printed separately.</div>
                                </div>
                            </div>
                        </div>

                        {{-- ----------------------------------------------------------- MONITOR --}}
                        <div class="tab-pane fade" id="llmo-tab-monitor" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <input type="hidden" name="monitor_crawlers" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="sw_monitor_crawlers" name="monitor_crawlers" value="1" @checked($flag('monitor_crawlers'))>
                                        <label class="form-check-label" for="sw_monitor_crawlers">Record visits by search and AI crawlers</label>
                                    </div>
                                    <div class="form-text">Stores the crawler name, page, status code and time – no IP address. Based on the self-declared user agent, which can be faked; entries are deleted after 90 days. A static robots.txt or sitemap.xml served directly by the web server is not counted.</div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0">Last 30 days</h6>
                                        @if($stats->isNotEmpty() || $recent->isNotEmpty())
                                            <button type="submit" form="llmo-clear-form" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Delete the whole crawler access log?')"><i class="bi bi-trash me-1"></i> Clear log</button>
                                        @endif
                                    </div>
                                    @if($stats->isEmpty())
                                        <div class="llmo-empty">No crawler visits recorded yet.</div>
                                    @else
                                        <div class="table-responsive">
                                            <table class="table table-sm align-middle">
                                                <thead><tr><th>Crawler</th><th>Type</th><th>Policy</th><th style="width:30%">Visits</th><th>Last seen</th></tr></thead>
                                                <tbody>
                                                @foreach($stats as $row)
                                                    @php
                                                        $meta = \App\Models\LlmoSetting::BOTS[$row->bot] ?? null;
                                                        $cat = $meta[2] ?? 'web';
                                                        $pol = $policy[$row->bot] ?? '';
                                                    @endphp
                                                    <tr>
                                                        <td><code>{{ $meta[0] ?? $row->bot }}</code></td>
                                                        <td><span class="badge {{ $categoryBadge[$cat] }}">{{ \App\Models\LlmoSetting::CATEGORY_LABELS[$cat] }}</span></td>
                                                        <td>@if($meta)<span class="badge {{ $pol === 'block' ? 'badge-soft-danger' : ($pol === 'allow' ? 'badge-soft-success' : 'badge-soft-secondary') }}">{{ $pol === 'block' ? 'Blocked' : ($pol === 'allow' ? 'Allowed' : 'Default') }}</span>@else<span class="text-muted">—</span>@endif</td>
                                                        <td><div class="llmo-bar"><i style="width: {{ max(3, round($row->hits / $maxHits * 100)) }}%"></i></div><small>{{ number_format($row->hits) }}</small></td>
                                                        <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($row->last_seen)->diffForHumans() }}</td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                                @if($recent->isNotEmpty())
                                    <div class="col-12">
                                        <h6 class="mb-2">Latest visits</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm align-middle">
                                                <thead><tr><th>When</th><th>Crawler</th><th>Page</th><th>Status</th></tr></thead>
                                                <tbody>
                                                @foreach($recent as $hit)
                                                    <tr>
                                                        <td class="text-nowrap">{{ $hit->created_at->format('Y-m-d H:i') }}</td>
                                                        <td><code>{{ $hit->bot }}</code></td>
                                                        <td class="font-monospace small">{{ \Illuminate\Support\Str::limit($hit->path, 60) }}</td>
                                                        <td><span class="badge {{ $hit->status >= 400 ? 'badge-soft-danger' : ($hit->status >= 300 ? 'badge-soft-warning' : 'badge-soft-success') }}">{{ $hit->status }}</span></td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-center gap-2">
                        <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Save settings</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="seo-side">
                <div class="card mb-4">
                    <div class="card-header"><h5>LLMO checklist</h5><span class="badge" data-score>{{ $health['score'] }}%</span></div>
                    <div class="card-body"><ul class="seo-check" data-checklist></ul></div>
                </div>
                <div class="card">
                    <div class="card-header"><h5>Status</h5></div>
                    <div class="card-body">
                        <ul class="llmo-status">
                            <li><i class="bi {{ $llmo->robots_enabled ?? true ? 'bi-check-circle-fill ok' : 'bi-dash-circle' }}"></i> robots.txt {{ ($llmo->robots_enabled ?? true) ? 'managed' : 'not managed' }}</li>
                            <li><i class="bi {{ $llmo->llms_enabled ?? true ? 'bi-check-circle-fill ok' : 'bi-dash-circle' }}"></i> llms.txt {{ filled($llmo->llms_txt_content) ? '(custom content)' : '(generated from AIO)' }}</li>
                            <li><i class="bi {{ $llmo->sitemap_enabled ?? true ? 'bi-check-circle-fill ok' : 'bi-dash-circle' }}"></i> XML sitemap – {{ $sitemapUrls }} pages</li>
                            <li><i class="bi {{ $llmo->force_canonical_host ? 'bi-check-circle-fill ok' : 'bi-dash-circle' }}"></i> Canonical host {{ $llmo->force_canonical_host ? 'forced' : 'follows the request' }}</li>
                            <li><i class="bi {{ $llmo->structured_data_enabled ?? true ? 'bi-check-circle-fill ok' : 'bi-dash-circle' }}"></i> Structured data {{ ($llmo->structured_data_enabled ?? true) ? 'on' : 'off' }}</li>
                            <li><i class="bi {{ $llmo->monitor_crawlers ?? true ? 'bi-check-circle-fill ok' : 'bi-dash-circle' }}"></i> Crawler monitoring {{ ($llmo->monitor_crawlers ?? true) ? 'on' : 'off' }}</li>
                        </ul>
                        <small class="text-muted">Reflects the last saved settings.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<form id="llmo-clear-form" method="POST" action="{{ route('admin.llmo.crawler-log.clear') }}" hidden>@csrf @method('DELETE')</form>
@endsection
