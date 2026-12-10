@extends('layouts.admin')
@section('title', 'Permissions')
@section('crumbs')<li class="breadcrumb-item">Access Control</li>@endsection
@section('actions')@can('permissions.create')<a href="{{ route('admin.permissions.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Add permission</a>@endcan @endsection

@section('content')
<div class="row g-3 g-xl-4">
    @forelse($permissions as $module => $perms)
        <div class="col-md-6 col-xl-4" data-aos="fade-up">
            <div class="card h-100">
                <div class="card-header"><h5 class="text-capitalize"><i class="bi bi-grid me-2 text-red"></i>{{ str_replace('-', ' ', $module) }}</h5><span class="badge badge-soft-secondary">{{ $perms->count() }}</span></div>
                <div class="card-body py-2">
                    @foreach($perms as $p)
                        <div class="row-item">
                            <div class="flex-grow-1 min-w-0"><div class="fw-medium text-truncate">{{ $p->name }}</div><small class="text-muted">Used by {{ $p->roles_count }} role{{ $p->roles_count === 1 ? '' : 's' }}</small></div>
                            @can('update', $p)<a href="{{ route('admin.permissions.edit', $p) }}" class="btn btn-sm btn-light btn-icon" aria-label="Edit"><i class="bi bi-pencil"></i></a>@endcan
                            @can('delete', $p)<x-delete-form :action="route('admin.permissions.destroy', $p)" :title="'Delete “'.$p->name.'”?'" text="It will be removed from all roles and users." />@endcan
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><div class="card-body"><x-empty-state icon="bi-key" title="No permissions yet" /></div></div></div>
    @endforelse
</div>
@endsection
