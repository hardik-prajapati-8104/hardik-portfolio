@extends('layouts.admin')
@section('title', 'Roles')
@section('crumbs')<li class="breadcrumb-item">Access Control</li>@endsection
@section('actions')@can('roles.create')<a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Add role</a>@endcan @endsection

@section('content')
<div class="row g-3 g-xl-4">
    @foreach($roles as $role)
        <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
            <div class="card card-hover h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="stat-icon {{ $role->name === 'Super Admin' ? 'red' : 'dark' }}" style="width:44px;height:44px"><i class="bi {{ $role->name === 'Super Admin' ? 'bi-shield-fill-check' : 'bi-person-badge' }}"></i></span>
                        @if($role->name === 'Super Admin')<span class="badge badge-soft-danger"><i class="bi bi-lock-fill me-1"></i>Protected</span>@endif
                    </div>
                    <h5 class="mb-1">{{ $role->name }}</h5>
                    <p class="text-muted mb-3">{{ $role->name === 'Super Admin' ? 'Unrestricted access to everything, including future permissions.' : $role->permissions_count.' permission'.($role->permissions_count === 1 ? '' : 's').' granted' }}</p>
                    <div class="d-flex gap-3 text-muted small mb-3"><span><i class="bi bi-people me-1"></i>{{ $role->users_count }} admin{{ $role->users_count === 1 ? '' : 's' }}</span><span><i class="bi bi-key me-1"></i>{{ $role->permissions_count }}</span></div>
                    <div class="mt-auto d-flex gap-2">
                        @can('update', $role)<a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-light btn-sm flex-grow-1"><i class="bi bi-pencil me-1"></i> Edit permissions</a>@endcan
                        @can('delete', $role)<x-delete-form :action="route('admin.roles.destroy', $role)" :title="'Delete role “'.$role->name.'”?'" text="Roles that are still assigned to administrators cannot be deleted." />@endcan
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
