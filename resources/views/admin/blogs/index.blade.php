@extends('layouts.admin')
@section('title', 'Blogs')
@section('crumbs')
<li class="breadcrumb-item">Management</li>@endsection
@section('actions')
    @can('blogs.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.blogs.create') }}"><i
    class="bi bi-plus-lg me-1"></i> Add Blog</a>@endcan
@endsection

@section('content')
    <link rel="stylesheet"
        href="{{ url('public/assets/backend/css/blog.css') }}?v={{ @filemtime(public_path('assets/backend/css/blog.css')) ?: 1 }}">

    <div class="card" data-aos="fade-up">
        <div class="card-header">
            <div>
                <h5>Blog History</h5><small class="text-muted">All blog posts, newest first.</small>
            </div>
        </div>
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
                <thead>
                    <tr>
                        <th style="width:70px">#</th>
                        <th class="no-sort" style="width:90px">Image</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th class="no-sort text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blogs as $b)
                        <tr>
                            <td>{{ $b->id }}</td>
                            <td>
                                @if($b->image_url)
                                    <img src="{{ $b->image_url }}" alt="" class="blog-thumb" loading="lazy">
                                @else
                                    <span class="blog-thumb empty"><i class="bi bi-image"></i></span>
                                @endif
                            </td>
                            <td class="fw-medium">{{ $b->name }}</td>
                            <td data-order="{{ (int) $b->is_active }}"><span
                                    class="badge {{ $b->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $b->is_active ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="text-nowrap" data-order="{{ $b->created_at?->timestamp ?? 0 }}">
                                {{ $b->created_at?->format('Y-m-d H:i:s') }}</td>
                            <td class="table-actions">
                                @can('update', $b)
                                    <a href="{{ route('admin.blogs.edit', $b) }}" class="btn btn-sm btn-light btn-icon"
                                        data-bs-toggle="tooltip" data-bs-title="Edit" aria-label="Edit"><i
                                            class="bi bi-pencil-square"></i></a>
                                @endcan
                                @can('delete', $b)
                                    <x-delete-form :action="route('admin.blogs.destroy', $b)" title="Delete this blog?"
                                        :text="\Illuminate\Support\Str::limit($b->name, 80)" />
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection