@extends('layouts.admin')
@section('title', 'Schema Markup')
@section('crumbs')<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    @can('schema.edit')
        <form method="POST" action="{{ route('admin.schema.revalidate') }}" class="d-inline">@csrf
            <button class="btn btn-light border btn-sm" type="submit"><i class="bi bi-shield-check me-1"></i> Re-validate all</button>
        </form>
    @endcan
    @can('schema.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.schema.create') }}"><i class="bi bi-plus-lg me-1"></i> Add schema</a>@endcan
@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/schema.css') }}?v={{ @filemtime(public_path('assets/backend/css/schema.css')) ?: 1 }}">

<div class="seo-stats" data-aos="fade-up">
    <div class="seo-stat"><i class="bi bi-braces"></i><div><b>{{ $stats['total'] }}</b><span>Schema entries</span></div></div>
    <div class="seo-stat"><i class="bi bi-toggle-on"></i><div><b>{{ $stats['active'] }}</b><span>Active</span></div></div>
    <div class="seo-stat"><i class="bi bi-check2-circle"></i><div><b>{{ $stats['valid'] }}</b><span>Valid</span></div></div>
    <div class="seo-stat {{ $stats['invalid'] ? 'warn' : '' }}"><i class="bi bi-exclamation-octagon"></i><div><b>{{ $stats['invalid'] }}</b><span>Invalid (not printed)</span></div></div>
</div>

<div class="alert alert-info d-flex gap-2 py-2 small" data-aos="fade-up">
    <i class="bi bi-info-circle mt-1"></i>
    <div><strong>Use the right schema on the right page.</strong> Only WebSite, Person, Organization and ProfessionalService can be site-wide; everything else belongs to one page. Invalid entries are never printed. Valid markup does not guarantee a Google rich result – eligibility is decided by Google (check the <a href="https://search.google.com/test/rich-results" target="_blank" rel="noopener">Rich Results Test</a>). Other modules (SEO breadcrumbs, AEO FAQ/How-to, Blog articles) also print JSON-LD, so avoid the same type twice on one URL.</div>
</div>

<div class="card" data-aos="fade-up">
    <div class="card-header"><div><h5>Schema Markup / Structured Data</h5><small class="text-muted">JSON-LD generated from the fields you fill in, validated on every save.</small></div></div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th>Schema</th>
                    <th>Type</th>
                    <th>Applies to</th>
                    <th>Validation</th>
                    <th>Status</th>
                    <th class="no-sort text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($entries as $e)
                @php
                    $msg = $e->validation_messages ?? [];
                    $tip = collect([...($msg['errors'] ?? []), ...($msg['warnings'] ?? [])])->take(4)->implode(' · ');
                    $cls = ['valid' => 'badge-soft-success', 'warnings' => 'badge-soft-warning', 'invalid' => 'badge-soft-danger', 'pending' => 'badge-soft-secondary'][$e->validation_status] ?? 'badge-soft-secondary';
                @endphp
                <tr>
                    <td>{{ $e->id }}</td>
                    <td><div class="fw-medium">{{ $e->schema_name }}</div>@if($e->schema_id)<small class="text-muted font-monospace">{{ $e->schema_id }}</small>@endif</td>
                    <td><span class="badge badge-soft-primary">{{ $e->schema_type }}</span><div class="small text-muted">{{ \App\Models\SchemaEntry::TYPES[$e->schema_type][0] ?? '' }}</div></td>
                    <td>@if($e->placement === 'site')<span class="badge badge-soft-info">All pages</span>@else<span class="font-monospace small">{{ $e->page_path }}</span>@endif</td>
                    <td data-order="{{ $e->validation_status }}"><span class="badge {{ $cls }}" @if($tip) data-bs-toggle="tooltip" data-bs-title="{{ $tip }}" @endif>{{ \App\Models\SchemaEntry::STATUSES[$e->validation_status] ?? '—' }}</span></td>
                    <td data-order="{{ (int) $e->is_active }}"><span class="badge {{ $e->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $e->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="table-actions">
                        @can('update', $e)<a href="{{ route('admin.schema.edit', $e) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>@endcan
                        @can('delete', $e)<x-delete-form :action="route('admin.schema.destroy', $e)" title="Delete this schema?" :text="$e->schema_type.' – '.$e->schema_name" />@endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
