@extends('layouts.admin')
@section('title', 'Banners')
@section('crumbs')<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    @can('banners.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.banners.create') }}"><i class="bi bi-plus-lg me-1"></i> Add Banner</a>@endcan
@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/blog.css') }}?v={{ @filemtime(public_path('assets/backend/css/blog.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/banner-news.css') }}?v={{ @filemtime(public_path('assets/backend/css/banner-news.css')) ?: 1 }}">

<div class="card" data-aos="fade-up">
    <div class="card-header">
        <div><h5>Banner History</h5><small class="text-muted">All banners, grouped by page and sort order.</small></div>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:70px">#</th>
                    <th class="no-sort" style="width:120px">Banner</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Sort Order</th>
                    <th>News</th>
                    <th>Event</th>
                    <th>Animate</th>
                    <th>Status</th>
                    <th class="no-sort text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($banners as $b)
                <tr>
                    <td>{{ $b->id }}</td>
                    <td>
                        @if($b->image_url)
                            <img src="{{ $b->image_url }}" alt="" class="bn-thumb" loading="lazy">
                        @else
                            <span class="bn-thumb empty"><i class="bi bi-image"></i></span>
                        @endif
                    </td>
                    <td class="fw-medium">{{ $b->name }}</td>
                    <td><span class="badge badge-soft-primary">{{ \App\Models\Banner::TYPES[$b->type] ?? $b->type }}</span></td>
                    <td data-order="{{ $b->sort_order }}">{{ $b->sort_order }}</td>
                    <td>@if($b->is_news)<span class="badge badge-soft-info">Yes</span> <small class="text-muted">{{ \Illuminate\Support\Str::limit($b->news?->name ?? 'not selected', 30) }}</small>@else<span class="text-muted">No</span>@endif</td>
                    <td><small>{{ \App\Models\Banner::EVENTS[$b->event_action] ?? $b->event_action }}</small></td>
                    <td>@if($b->is_animate)<span class="badge badge-soft-secondary">{{ $b->animate_name }}</span>@else<span class="text-muted">No</span>@endif</td>
                    <td data-order="{{ (int) $b->is_active }}"><span class="badge {{ $b->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $b->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="table-actions">
                        @can('update', $b)
                            <a href="{{ route('admin.banners.edit', $b) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>
                        @endcan
                        @can('delete', $b)
                            <x-delete-form :action="route('admin.banners.destroy', $b)" title="Delete this banner?" :text="\Illuminate\Support\Str::limit($b->name, 80)" />
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
