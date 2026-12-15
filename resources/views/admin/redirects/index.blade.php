@extends('layouts.admin')
@section('title', 'Redirect Management')
@section('crumbs')<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    <div class="d-flex flex-wrap gap-2">
        @can('redirects.view')<a class="btn btn-light border btn-sm" data-no-ajax href="{{ route('admin.redirects.export') }}"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV</a>@endcan
        @can('redirects.create')
            <button class="btn btn-light border btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#rd-import"><i class="bi bi-upload me-1"></i> Import CSV</button>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.redirects.create') }}"><i class="bi bi-plus-lg me-1"></i> Add redirect</a>
        @endcan
    </div>
@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/redirect.css') }}?v={{ @filemtime(public_path('assets/backend/css/redirect.css')) ?: 1 }}">

<div class="seo-stats" data-aos="fade-up">
    <div class="seo-stat"><i class="bi bi-signpost-split"></i><div><b>{{ $stats['total'] }}</b><span>Redirects</span></div></div>
    <div class="seo-stat"><i class="bi bi-lightning-charge"></i><div><b>{{ $stats['live'] }}</b><span>Live</span></div></div>
    <div class="seo-stat"><i class="bi bi-cursor"></i><div><b>{{ number_format($stats['hits']) }}</b><span>Total hits</span></div></div>
    <div class="seo-stat {{ $stats['expired'] ? 'warn' : '' }}"><i class="bi bi-hourglass-bottom"></i><div><b>{{ $stats['expired'] }}</b><span>Expired</span></div></div>
</div>

@if(session('import_errors'))
    <div class="alert alert-warning small" data-aos="fade-up"><strong>Import notes</strong>
        <ul class="mb-0 mt-1">@foreach(session('import_errors') as $m)<li>{{ $m }}</li>@endforeach</ul></div>
@endif
@if($errors->has('csv'))<div class="alert alert-danger small">{{ $errors->first('csv') }}</div>@endif

@if(count($issues))
    <div class="alert alert-danger small" data-aos="fade-up">
        <strong><i class="bi bi-exclamation-octagon me-1"></i> {{ count($issues) }} redirect {{ count($issues) === 1 ? 'problem' : 'problems' }} found</strong> – chains slow visitors and search engines, loops break the page. Edit the redirects below so each one points straight at the final URL.
        <ul class="mb-0 mt-1">@foreach($issues as $m)<li>{{ $m }}</li>@endforeach</ul>
    </div>
@endif

@can('redirects.create')
<div class="collapse" id="rd-import">
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('admin.redirects.import') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-5"><label class="form-label" for="rd_csv">CSV file</label><input class="form-control" type="file" name="csv" id="rd_csv" accept=".csv,text/csv" required>
                <div class="form-text">Header row needed (source_url and destination_url at least). Up to 1,000 rows, 2 MB. Every row goes through the same safety checks as the form. <a data-no-ajax href="{{ route('admin.redirects.export', ['template' => 1]) }}">Download the template</a>.</div></div>
            <div class="col-md-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="dry_run" value="1" id="rd_dry" checked><label class="form-check-label" for="rd_dry">Validate only (don't save anything)</label></div>
                <div class="form-text">A dry run can't see chains between rows of the same file – import for real to check those.</div></div>
            <div class="col-md-3 text-md-end"><button class="btn btn-primary" type="submit"><i class="bi bi-upload me-1"></i> Run import</button></div>
        </form>
    </div></div>
</div>
@endcan

<div class="card" data-aos="fade-up">
    <div class="card-header"><div><h5>Redirect Management</h5><small class="text-muted">Old URLs, changed URLs and permanent redirects. Applied to public GET and HEAD requests only.</small></div></div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:60px">#</th><th>Source URL</th><th>Destination</th><th>Type</th><th>Match</th><th>Status</th>
                    <th>Hits</th><th>Last accessed</th><th>Expires</th><th class="no-sort text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($rows as $r)
                @php
                    $state = $r->state();
                    $cls = ['live' => 'badge-soft-success', 'draft' => 'badge-soft-secondary', 'disabled' => 'badge-soft-secondary', 'archived' => 'badge-soft-secondary', 'expired' => 'badge-soft-warning'][$state];
                    $label = ['live' => 'Active', 'draft' => 'Draft', 'disabled' => 'Disabled', 'archived' => 'Archived', 'expired' => 'Expired'][$state];
                @endphp
                <tr>
                    <td>{{ $r->id }}</td>
                    <td><div class="fw-medium font-monospace small rd-wrap">{{ $r->source_url }}</div><small class="text-muted">{{ $r->redirect_name }}</small></td>
                    <td class="font-monospace small rd-wrap">{{ $r->destination_url }}</td>
                    <td data-order="{{ $r->redirect_type }}"><span class="badge {{ in_array($r->redirect_type, [301, 308]) ? 'badge-soft-primary' : 'badge-soft-info' }}">{{ $r->redirect_type }}</span></td>
                    <td><small>{{ \App\Models\SeoRedirect::MATCH_TYPES[$r->match_type] ?? $r->match_type }}</small></td>
                    <td data-order="{{ $state }}"><span class="badge {{ $cls }}">{{ $label }}</span></td>
                    <td data-order="{{ $r->hits }}">{{ number_format($r->hits) }}</td>
                    <td data-order="{{ $r->last_accessed_at?->timestamp ?? 0 }}"><small>{{ $r->last_accessed_at?->diffForHumans() ?? '—' }}</small></td>
                    <td data-order="{{ $r->expires_at?->timestamp ?? 0 }}"><small>{{ $r->expires_at?->format('d M Y') ?? '—' }}</small></td>
                    <td class="table-actions">
                        @can('update', $r)<a href="{{ route('admin.redirects.edit', $r) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>@endcan
                        @can('delete', $r)<x-delete-form :action="route('admin.redirects.destroy', $r)" title="Delete this redirect?" :text="$r->source_url.' → '.$r->destination_url" />@endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-6">
        <div class="card h-100" data-aos="fade-up">
            <div class="card-header"><div><h5>Broken links (404)</h5><small class="text-muted">Most requested missing URLs, last 30 days</small></div></div>
            <div class="card-body">
                @forelse($broken as $b)
                    <div class="rd-row">
                        <div class="min-w-0"><div class="font-monospace small rd-wrap">{{ $b->requested_path }}</div><small class="text-muted">{{ $b->total }} {{ \Illuminate\Support\Str::plural('hit', $b->total) }} · last {{ \Illuminate\Support\Carbon::parse($b->last_seen)->diffForHumans() }}</small></div>
                        @can('redirects.create')<a class="btn btn-sm btn-light border" href="{{ route('admin.redirects.create', ['source' => $b->requested_path]) }}">Create redirect</a>@endcan
                    </div>
                @empty
                    <div class="rd-empty">No broken links recorded.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100" data-aos="fade-up">
            <div class="card-header">
                <div><h5>Recent redirects</h5><small class="text-muted">Only the referring host is stored – no IP address or cookies</small></div>
                @can('redirects.delete')
                    <x-delete-form :action="route('admin.redirects.log.clear')" title="Clear the log?" text="Hit counters on the redirects stay as they are." label="Clear" class="btn btn-sm btn-light border" />
                @endcan
            </div>
            <div class="card-body">
                @forelse($recent as $l)
                    <div class="rd-row">
                        <div class="min-w-0"><div class="font-monospace small rd-wrap">{{ $l->requested_path }} → {{ $l->destination }}</div>
                            <small class="text-muted">{{ $l->status_code }} · {{ $l->created_at->diffForHumans() }}@if($l->referrer_host) · from {{ $l->referrer_host }}@endif</small></div>
                    </div>
                @empty
                    <div class="rd-empty">No redirects served yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
