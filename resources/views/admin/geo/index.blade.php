@extends('layouts.admin')
@section('title', 'GEO Management')
@section('crumbs')<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    @can('geo.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.geo.create') }}"><i class="bi bi-plus-lg me-1"></i> Add page</a>@endcan
@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/geo.css') }}?v={{ @filemtime(public_path('assets/backend/css/geo.css')) ?: 1 }}">

<div class="seo-stats" data-aos="fade-up">
    <div class="seo-stat"><i class="bi bi-files"></i><div><b>{{ $stats['pages'] }}</b><span>Pages with GEO</span></div></div>
    <div class="seo-stat"><i class="bi bi-toggle-on"></i><div><b>{{ $stats['active'] }}</b><span>Active</span></div></div>
    <div class="seo-stat"><i class="bi bi-patch-check"></i><div><b>{{ $stats['sources'] }}</b><span>Sources &amp; references</span></div></div>
    <div class="seo-stat {{ $stats['stale'] ? 'warn' : '' }}"><i class="bi bi-calendar-x"></i><div><b>{{ $stats['stale'] }}</b><span>Need re-verifying</span></div></div>
</div>

<div class="card" data-aos="fade-up">
    <div class="card-header">
        <div><h5>GEO Management</h5><small class="text-muted">Topic, entity, facts, evidence and sources for each page – so generative AI search can understand and cite it.</small></div>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th>Page</th>
                    <th>Primary topic</th>
                    <th>Entity</th>
                    <th>Authority</th>
                    <th>Verified</th>
                    <th>Health</th>
                    <th>Status</th>
                    <th class="no-sort text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($pages as $p)
                @php($h = $p->health())
                <tr>
                    <td>{{ $p->id }}</td>
                    <td><div class="fw-medium">{{ $p->page_name }}</div><small class="text-muted font-monospace">{{ $p->page_path }}</small></td>
                    <td class="seo-cell-title">@if($p->primary_topic)<span title="{{ $p->primary_topic }}">{{ \Illuminate\Support\Str::limit($p->primary_topic, 60) }}</span>@else<span class="text-muted">—</span>@endif</td>
                    <td>@if($p->entity_name){{ $p->entity_name }} <small class="text-muted">{{ \App\Models\GeoPage::ENTITY_TYPES[$p->entity_type][0] ?? '' }}</small>@else<span class="text-muted">—</span>@endif</td>
                    <td>{{ $p->topic_authority ? \Illuminate\Support\Str::before(\App\Models\GeoPage::AUTHORITY[$p->topic_authority], ' –') : '—' }}</td>
                    <td class="text-nowrap" data-order="{{ $p->last_verified_date?->timestamp ?? 0 }}">
                        @if($p->last_verified_date)
                            <span class="badge {{ $p->isStale() ? 'badge-soft-warning' : 'badge-soft-success' }}" @if($p->isStale()) title="Older than 12 months" @endif>{{ $p->last_verified_date->format('Y-m-d') }}</span>
                        @else<span class="badge badge-soft-secondary">Never</span>@endif
                    </td>
                    <td data-order="{{ $h['score'] }}">
                        <span class="badge {{ $h['score'] >= 100 ? 'badge-soft-success' : ($h['score'] >= 60 ? 'badge-soft-warning' : 'badge-soft-danger') }}"
                              @if($h['issues']) data-bs-toggle="tooltip" data-bs-title="Missing: {{ implode(' · ', $h['issues']) }}" @endif>{{ $h['score'] }}%</span>
                    </td>
                    <td data-order="{{ (int) $p->is_active }}"><span class="badge {{ $p->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $p->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="table-actions">
                        @can('update', $p)<a href="{{ route('admin.geo.edit', $p) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>@endcan
                        @can('delete', $p)<x-delete-form :action="route('admin.geo.destroy', $p)" title="Delete this GEO content?" :text="$p->page_name.' ('.$p->page_path.')'" />@endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
