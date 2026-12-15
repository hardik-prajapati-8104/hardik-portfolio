@extends('layouts.admin')
@section('title', 'AEO Management')
@section('crumbs')<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    @can('aeo.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.aeo.create') }}"><i class="bi bi-plus-lg me-1"></i> Add page</a>@endcan
@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/aeo.css') }}?v={{ @filemtime(public_path('assets/backend/css/aeo.css')) ?: 1 }}">

<div class="seo-stats" data-aos="fade-up">
    <div class="seo-stat"><i class="bi bi-files"></i><div><b>{{ $stats['pages'] }}</b><span>Pages with AEO</span></div></div>
    <div class="seo-stat"><i class="bi bi-toggle-on"></i><div><b>{{ $stats['active'] }}</b><span>Active</span></div></div>
    <div class="seo-stat"><i class="bi bi-patch-question"></i><div><b>{{ $stats['faqs'] }}</b><span>FAQs in total</span></div></div>
    <div class="seo-stat"><i class="bi bi-list-ol"></i><div><b>{{ $stats['howto'] }}</b><span>Pages with how-to</span></div></div>
</div>

<div class="card" data-aos="fade-up">
    <div class="card-header">
        <div><h5>AEO Management</h5><small class="text-muted">Answer-engine content per page: direct answers, FAQs, People Also Ask and how-to steps.</small></div>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th>Page</th>
                    <th>Primary question</th>
                    <th>Format</th>
                    <th>FAQs</th>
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
                    <td><div class="fw-medium">{{ $p->page_name }}</div><small class="text-muted font-monospace">{{ $p->page_path }}</small></td>
                    <td class="seo-cell-title">@if($p->primary_question)<span title="{{ $p->primary_question }}">{{ \Illuminate\Support\Str::limit($p->primary_question, 70) }}</span>@else<span class="text-muted">—</span>@endif</td>
                    <td>{{ \App\Models\AeoPage::FORMATS[$p->answer_format] ?? '—' }}</td>
                    <td data-order="{{ count($p->faqs ?? []) }}">{{ count($p->faqs ?? []) }}</td>
                    <td data-order="{{ $h['score'] }}">
                        <span class="badge {{ $h['score'] >= 100 ? 'badge-soft-success' : ($h['score'] >= 60 ? 'badge-soft-warning' : 'badge-soft-danger') }}"
                              @if($h['issues']) data-bs-toggle="tooltip" data-bs-title="Missing: {{ implode(' · ', $h['issues']) }}" @endif>{{ $h['score'] }}%</span>
                    </td>
                    <td data-order="{{ (int) $p->is_active }}"><span class="badge {{ $p->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $p->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-nowrap" data-order="{{ $p->updated_at?->timestamp ?? 0 }}">{{ $p->updated_at?->format('Y-m-d H:i') }}</td>
                    <td class="table-actions">
                        @can('update', $p)<a href="{{ route('admin.aeo.edit', $p) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>@endcan
                        @can('delete', $p)<x-delete-form :action="route('admin.aeo.destroy', $p)" title="Delete this AEO content?" :text="$p->page_name.' ('.$p->page_path.')'" />@endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
