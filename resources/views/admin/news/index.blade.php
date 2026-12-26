@extends('layouts.admin')
@section('title', 'News')
@section('crumbs')<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    @can('news.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.news.create') }}"><i class="bi bi-plus-lg me-1"></i> Add News</a>@endcan
@endsection

@section('content')
<link rel="stylesheet" href="{{ url('public/assets/backend/css/blog.css') }}?v={{ @filemtime(public_path('assets/backend/css/blog.css')) ?: 1 }}">

<div class="card" data-aos="fade-up">
    <div class="card-header">
        <div><h5>News History</h5><small class="text-muted">All news items, newest first.</small></div>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead>
                <tr>
                    <th style="width:70px">#</th>
                    <th class="no-sort" style="width:90px">Image</th>
                    <th>Name</th>
                    <th>Company</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th class="no-sort text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($items as $n)
                <tr>
                    <td>{{ $n->id }}</td>
                    <td>
                        @if($n->image_url)
                            <img src="{{ $n->image_url }}" alt="" class="blog-thumb" loading="lazy">
                        @else
                            <span class="blog-thumb empty"><i class="bi bi-image"></i></span>
                        @endif
                    </td>
                    <td class="fw-medium">{{ $n->name }}</td>
                    <td>{{ $n->company_name ?: '—' }}</td>
                    <td class="text-nowrap" data-order="{{ $n->start_date?->timestamp ?? 0 }}">{{ $n->start_date?->format('d-m-Y') ?? '—' }}</td>
                    <td class="text-nowrap" data-order="{{ $n->end_date?->timestamp ?? 0 }}">{{ $n->end_date?->format('d-m-Y') ?? '—' }}</td>
                    <td data-order="{{ (int) $n->is_active }}"><span class="badge {{ $n->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $n->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-nowrap" data-order="{{ $n->created_at?->timestamp ?? 0 }}">{{ $n->created_at?->format('Y-m-d H:i:s') }}</td>
                    <td class="table-actions">
                        @can('update', $n)
                            <a href="{{ route('admin.news.edit', $n) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i class="bi bi-pencil-square"></i></a>
                        @endcan
                        @can('delete', $n)
                            <x-delete-form :action="route('admin.news.destroy', $n)" title="Delete this news?" :text="\Illuminate\Support\Str::limit($n->name, 80)" />
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
