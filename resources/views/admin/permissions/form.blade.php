@extends('layouts.admin')
@php($editing = $permission->exists)
@section('title', $editing ? 'Edit Permission' : 'Add Permission')
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.permissions.index') }}">Permissions</a></li>@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-{{ $editing ? 6 : 6 }}" data-aos="fade-up">
        <div class="card h-100">
            <div class="card-header"><h5>{{ $editing ? 'Rename permission' : 'Single permission' }}</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ $editing ? route('admin.permissions.update', $permission) : route('admin.permissions.store') }}" class="row g-3" novalidate>
                    @csrf @if($editing) @method('PUT') @endif
                    <x-form.input name="name" label="Permission name" :value="$permission->name" :required="true" placeholder="reports.view" help="Format: module.action — lowercase, e.g. reports.export or contact-details.edit." />
                    @if($editing)<div class="col-12"><div class="alert alert-warning py-2 mb-0 small"><i class="bi bi-exclamation-triangle me-1"></i>Renaming does not update menus or code that reference the old name.</div></div>@endif
                    <div class="col-12 d-flex gap-2"><button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> {{ $editing ? 'Update' : 'Create' }}</button><a href="{{ route('admin.permissions.index') }}" class="btn btn-light">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>

    @unless($editing)
    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
        <div class="card h-100">
            <div class="card-header"><h5>Module generator</h5></div>
            <div class="card-body">
                <p class="text-muted">Create several permissions for a module at once.</p>
                <form method="POST" action="{{ route('admin.permissions.store') }}" class="row g-3" novalidate>
                    @csrf
                    <x-form.input name="module" label="Module" :required="true" placeholder="reports" />
                    <div class="col-12">
                        <label class="form-label d-block">Actions</label>
                        @foreach(['view', 'create', 'edit', 'delete', 'export'] as $a)
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="actions[]" value="{{ $a }}" id="act_{{ $a }}" @checked(in_array($a, old('actions', ['view', 'create', 'edit', 'delete']), true))><label class="form-check-label" for="act_{{ $a }}">{{ $a }}</label></div>
                        @endforeach
                        @error('actions')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12"><button class="btn btn-dark" type="submit"><i class="bi bi-magic me-1"></i> Generate permissions</button></div>
                </form>
            </div>
        </div>
    </div>
    @endunless
</div>
@endsection
