@extends('layouts.admin')
@section('title', 'Administrators')
@section('crumbs')<li class="breadcrumb-item">Access Control</li>@endsection
@section('actions')@can('users.create')<a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i> Add administrator</a>@endcan @endsection

@section('content')
<div class="card" data-aos="fade-up">
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle" data-datatable="client" data-page-length="10">
            <thead><tr><th>Administrator</th><th>Role(s)</th><th>Phone</th><th>Last sign-in</th><th>Status</th><th class="no-sort text-end">Actions</th></tr></thead>
            <tbody>
            @foreach($users as $u)
                <tr>
                    <td><div class="d-flex align-items-center gap-3"><img src="{{ $u->avatar_url }}" class="avatar" width="40" height="40" alt="">
                        <div class="min-w-0"><div class="fw-medium">{{ $u->name }} @if($u->id === auth()->id())<span class="badge badge-soft-secondary">You</span>@endif</div><small class="text-muted">{{ $u->email }}</small></div></div></td>
                    <td>@foreach($u->roles as $r)<span class="badge {{ $r->name === 'Super Admin' ? 'badge-soft-danger' : 'badge-soft-dark' }}">{{ $r->name }}</span> @endforeach</td>
                    <td class="text-nowrap">{{ $u->phone ?: '—' }}</td>
                    <td class="text-nowrap" data-order="{{ $u->last_login_at?->timestamp ?? 0 }}">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                    <td>
                        @can('update', $u)
                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle', $u) }}" data-confirm="{{ $u->is_active ? 'Deactivate' : 'Activate' }} {{ $u->name }}?" data-confirm-type="primary" data-confirm-btn="Yes" data-no-lock>
                                @csrf @method('PATCH')
                                <button class="badge border-0 {{ $u->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}" type="submit">{{ $u->is_active ? 'Active' : 'Inactive' }}</button>
                            </form>
                            @else <span class="badge badge-soft-success">Active</span> @endif
                        @else
                            <span class="badge {{ $u->is_active ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span>
                        @endcan
                    </td>
                    <td class="table-actions">
                        @can('update', $u)<a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-light btn-icon" aria-label="Edit"><i class="bi bi-pencil"></i></a>@endcan
                        @can('delete', $u)<x-delete-form :action="route('admin.users.destroy', $u)" :title="'Delete '.$u->name.'?'" text="This administrator will lose access immediately." />@endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
