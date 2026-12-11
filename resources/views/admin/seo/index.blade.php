@extends('layouts.admin')
@section('title', 'SEO Management')
@section('crumbs')<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    <a class="btn btn-light btn-sm border" href="{{ route('sitemap') }}" target="_blank" rel="noopener"><i class="bi bi-diagram-3 me-1"></i> Sitemap</a>
    @can('seo.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.seo.create') }}"><i class="bi bi-plus-lg me-1"></i> Add page</a>@endcan
@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">

<div class="seo-stats" data-aos="fade-up">
    <div class="seo-stat"><i class="bi bi-files"></i><div><b>{{ $stats['pages'] }}</b><span>Pages configured</span></div></div>
    <div class="seo-stat"><i class="bi bi-eye"></i><div><b>{{ $stats['indexable'] }}</b><span>Indexable</span></div></div>
    <div class="seo-stat"><i class="bi bi-diagram-3"></i><div><b>{{ $stats['sitemap'] }}</b><span>In sitemap</span></div></div>
    <div class="seo-stat {{ $stats['attention'] ? 'warn' : '' }}"><i class="bi bi-exclamation-triangle"></i><div><b>{{ $stats['attention'] }}</b><span>Need attention</span></div></div>
</div>

@if($missing > 0)
    <div class="alert alert-info d-flex align-items-center gap-2 py-2" data-aos="fade-up">
        <i class="bi bi-info-circle"></i>
        <div>{{ $missing }} public {{ \Illuminate\Support\Str::plural('page', $missing) }} {{ $missing === 1 ? 'has' : 'have' }} no SEO settings yet.
            @can('seo.create')<a href="{{ route('admin.seo.create') }}">Add one</a>.@endcan</div>
    </div>
@endif

<div class="card" data-aos="fade-up">
    <div class="card-header">
        <div><h5>SEO Management</h5><small class="text-muted">Search-engine settings for every page of the website. The first row holds the site-wide defaults.</small></div>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th>Page</th>
                    <th>SEO title</th>
                    <th>Robots</th>
                    <th>Sitemap</th>
                    <th>Health</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th class="no-sort text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($pages as $p)
                @php($h = $p->health())
                <tr>
                    <td>{{ $p->id }}</td>
                    <td data-order="{{ $p->isDefault() ? '' : $p->page_path }}">
                        <div class="fw-medium">{{ $p->page_name }} @if($p->isDefault())<span class="badge badge-soft-primary ms-1">Defaults</span>@endif</div>
                        <small class="text-muted font-monospace">{{ $p->isDefault() ? 'all pages' : $p->page_path }}</small>
                    </td>
                    <td class="seo-cell-title">
                        @if($p->seo_title)<span title="{{ $p->seo_title }}">{{ \Illuminate\Support\Str::limit($p->seo_title, 60) }}</span>@else<span class="text-muted">—</span>@endif
                    </td>
                    <td>
                        @if($p->has_noindex)<span class="badge badge-soft-danger">NoIndex</span>@else<span class="badge badge-soft-success">Index</span>@endif
                        @if(in_array('nofollow', $p->meta_robots ?? [], true))<span class="badge badge-soft-warning">NoFollow</span>@endif
                    </td>
                    <td data-order="{{ (int) $p->sitemap_include }}">
                        @if($p->isDefault())<span class="text-muted">—</span>
                        @elseif($p->sitemap_include && ! $p->has_noindex)<span class="badge badge-soft-success" title="Priority {{ number_format($p->sitemap_priority, 1) }} · {{ $p->sitemap_changefreq }}">Included</span>
                        @else<span class="badge badge-soft-secondary">Excluded</span>@endif
                    </td>
                    <td data-order="{{ $h['score'] }}">
                        <span class="badge {{ $h['score'] >= 100 ? 'badge-soft-success' : ($h['score'] >= 60 ? 'badge-soft-warning' : 'badge-soft-danger') }}"
                              @if($h['issues']) data-bs-toggle="tooltip" data-bs-title="{{ implode(' · ', $h['issues']) }}" @endif>{{ $h['score'] }}%</span>
                    </td>
                    <td data-order="{{ (int) $p->is_active }}"><span class="badge {{ $p->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $p->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-nowrap" data-order="{{ $p->updated_at?->timestamp ?? 0 }}">{{ $p->updated_at?->format('Y-m-d H:i') }}</td>
                    <td class="table-actions">
                        @can('update', $p)
                            <a href="{{ route('admin.seo.edit', $p) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>
                        @endcan
                        @can('delete', $p)
                            <x-delete-form :action="route('admin.seo.destroy', $p)" title="Delete these SEO settings?" :text="$p->page_name.' ('.$p->page_path.')'" />
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
