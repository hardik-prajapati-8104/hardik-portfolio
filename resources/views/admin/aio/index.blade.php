@extends('layouts.admin')
@section('title', 'AIO Management')
@section('crumbs')<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    <a class="btn btn-light btn-sm border" href="{{ route('llms') }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-text me-1"></i> llms.txt</a>
    @can('aio.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.aio.create') }}"><i class="bi bi-plus-lg me-1"></i> Add page</a>@endcan
@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/aio.css') }}?v={{ @filemtime(public_path('assets/backend/css/aio.css')) ?: 1 }}">

<div class="seo-stats" data-aos="fade-up">
    <div class="seo-stat"><i class="bi bi-files"></i><div><b>{{ $stats['pages'] }}</b><span>Pages with AIO</span></div></div>
    <div class="seo-stat"><i class="bi bi-toggle-on"></i><div><b>{{ $stats['active'] }}</b><span>Active</span></div></div>
    <div class="seo-stat"><i class="bi bi-diagram-3"></i><div><b>{{ $stats['entities'] }}</b><span>Knowledge graph entities</span></div></div>
    <div class="seo-stat {{ $stats['incomplete'] ? 'warn' : '' }}"><i class="bi bi-exclamation-triangle"></i><div><b>{{ $stats['incomplete'] }}</b><span>Need attention</span></div></div>
</div>

<div class="card" data-aos="fade-up">
    <div class="card-header">
        <div><h5>AIO Management</h5><small class="text-muted">AI-friendly content structure and machine-readable information for each page.</small></div>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th>Page</th>
                    <th>AI content title</th>
                    <th>Classification</th>
                    <th>Category</th>
                    <th>Updates</th>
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
                    <td class="seo-cell-title">@if($p->ai_content_title)<span title="{{ $p->ai_content_title }}">{{ \Illuminate\Support\Str::limit($p->ai_content_title, 60) }}</span>@else<span class="text-muted">—</span>@endif</td>
                    <td>{{ \App\Models\AioPage::CLASSIFICATIONS[$p->content_classification] ?? '—' }}</td>
                    <td>{{ \App\Models\AioPage::CATEGORIES[$p->content_category] ?? '—' }}</td>
                    <td>{{ \App\Models\AioPage::FREQUENCIES[$p->content_update_frequency] ?? '—' }}</td>
                    <td data-order="{{ $h['score'] }}">
                        <span class="badge {{ $h['score'] >= 100 ? 'badge-soft-success' : ($h['score'] >= 60 ? 'badge-soft-warning' : 'badge-soft-danger') }}"
                              @if($h['issues']) data-bs-toggle="tooltip" data-bs-title="Missing: {{ implode(' · ', $h['issues']) }}" @endif>{{ $h['score'] }}%</span>
                    </td>
                    <td data-order="{{ (int) $p->is_active }}"><span class="badge {{ $p->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $p->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="table-actions">
                        @can('update', $p)<a href="{{ route('admin.aio.edit', $p) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>@endcan
                        @can('delete', $p)<x-delete-form :action="route('admin.aio.destroy', $p)" title="Delete this AIO content?" :text="$p->page_name.' ('.$p->page_path.')'" />@endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
