@extends('layouts.admin')
@section('title', 'SXO Management')
@section('crumbs')<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    @can('sxo.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.sxo.create') }}"><i class="bi bi-plus-lg me-1"></i> Add page</a>@endcan
@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/seo.css') }}?v={{ @filemtime(public_path('assets/backend/css/seo.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/sxo.css') }}?v={{ @filemtime(public_path('assets/backend/css/sxo.css')) ?: 1 }}">

<div class="seo-stats" data-aos="fade-up">
    <div class="seo-stat"><i class="bi bi-files"></i><div><b>{{ $stats['pages'] }}</b><span>Pages</span></div></div>
    <div class="seo-stat"><i class="bi bi-speedometer2"></i><div><b>{{ $stats['avg_score'] ?? '—' }}</b><span>Avg. page experience score</span></div></div>
    <div class="seo-stat"><i class="bi bi-check2-circle"></i><div><b>{{ $stats['passing'] }}</b><span>Pass Core Web Vitals</span></div></div>
    <div class="seo-stat {{ $stats['attention'] ? 'warn' : '' }}"><i class="bi bi-exclamation-triangle"></i><div><b>{{ $stats['attention'] }}</b><span>Need improvement</span></div></div>
</div>

<div class="alert alert-info d-flex gap-2 py-2 small" data-aos="fade-up">
    <i class="bi bi-activity mt-1"></i>
    <div><strong>LCP, INP and CLS are measured, not typed in.</strong> A small script records them in real visitors' browsers (no cookies, no IP address) on pages that have “Monitor Core Web Vitals” switched on. Values are the 75th percentile of the last 28 days, judged against Google's thresholds. Cross-check with PageSpeed Insights and the Search Console Core Web Vitals report.</div>
</div>

<div class="card" data-aos="fade-up">
    <div class="card-header">
        <div><h5>SXO Management</h5><small class="text-muted">Search visibility plus the quality of the experience after the click – per page.</small></div>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th>Page</th>
                    <th>Score</th>
                    <th>Target</th>
                    <th>LCP</th>
                    <th>INP</th>
                    <th>CLS</th>
                    <th>Mobile / Desktop</th>
                    <th>Goal</th>
                    <th>Health</th>
                    <th>Status</th>
                    <th class="no-sort text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($pages as $p)
                @php
                    $h = $p->health();
                    $m = $vitals[mb_strtolower($p->page_path)]['all'] ?? [];
                    $st = ['not_started' => 'badge-soft-secondary', 'in_progress' => 'badge-soft-warning', 'needs_review' => 'badge-soft-primary', 'optimized' => 'badge-soft-success'];
                @endphp
                <tr>
                    <td>{{ $p->id }}</td>
                    <td><div class="fw-medium">{{ $p->page_name }}</div><small class="text-muted font-monospace">{{ $p->page_path }}</small></td>
                    <td data-order="{{ $p->page_experience_score ?? -1 }}">
                        @if($p->page_experience_score !== null)
                            <span class="badge {{ $p->page_experience_score >= 90 ? 'badge-soft-success' : ($p->page_experience_score >= 50 ? 'badge-soft-warning' : 'badge-soft-danger') }}">{{ $p->page_experience_score }}</span>
                        @else<span class="text-muted">—</span>@endif
                    </td>
                    <td data-order="{{ $p->target_page_speed ?? 0 }}">{{ $p->target_page_speed !== null ? number_format($p->target_page_speed, 1).' s' : '—' }}</td>
                    <td><x-vital-badge metric="lcp" :data="$m['lcp'] ?? null" /></td>
                    <td><x-vital-badge metric="inp" :data="$m['inp'] ?? null" /></td>
                    <td><x-vital-badge metric="cls" :data="$m['cls'] ?? null" /></td>
                    <td class="text-nowrap">
                        <span class="badge {{ $st[$p->mobile_status ?? 'not_started'] }}" title="Mobile">{{ \App\Models\SxoPage::STATUSES[$p->mobile_status] ?? 'Not started' }}</span>
                        <span class="badge {{ $st[$p->desktop_status ?? 'not_started'] }}" title="Desktop">{{ \App\Models\SxoPage::STATUSES[$p->desktop_status] ?? 'Not started' }}</span>
                    </td>
                    <td>{{ \App\Models\SxoPage::GOALS[$p->primary_goal] ?? '—' }}</td>
                    <td data-order="{{ $h['score'] }}">
                        <span class="badge {{ $h['score'] >= 100 ? 'badge-soft-success' : ($h['score'] >= 60 ? 'badge-soft-warning' : 'badge-soft-danger') }}"
                              @if($h['issues']) data-bs-toggle="tooltip" data-bs-title="To do: {{ implode(' · ', $h['issues']) }}" @endif>{{ $h['score'] }}%</span>
                    </td>
                    <td data-order="{{ (int) $p->is_active }}"><span class="badge {{ $p->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $p->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="table-actions">
                        @can('update', $p)<a href="{{ route('admin.sxo.edit', $p) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>@endcan
                        @can('delete', $p)<x-delete-form :action="route('admin.sxo.destroy', $p)" title="Delete these SXO settings?" :text="$p->page_name.' ('.$p->page_path.')'" />@endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
