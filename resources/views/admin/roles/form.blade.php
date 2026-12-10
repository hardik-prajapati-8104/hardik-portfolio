@extends('layouts.admin')
@php($editing = $role->exists)
@section('title', $editing ? 'Edit Role' : 'Add Role')
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('admin.roles.update', $role) : route('admin.roles.store') }}" novalidate>
    @csrf @if($editing) @method('PUT') @endif
    <div class="card mb-4" data-aos="fade-up">
        <div class="card-body row g-3">
            <x-form.input name="name" label="Role name" :value="$role->name" :required="true" col="col-md-6" maxlength="60" />
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check"><input class="form-check-input" type="checkbox" id="checkEverything"><label class="form-check-label" for="checkEverything">Select every permission</label></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @forelse($groups as $module => $perms)
            <div class="col-md-6 col-xl-4" data-aos="fade-up">
                <div class="perm-group">
                    <div class="perm-group-head">
                        <span><i class="bi bi-grid me-2 text-red"></i>{{ str_replace('-', ' ', $module) }}</span>
                        <div class="form-check m-0"><input class="form-check-input" type="checkbox" data-check-all="perm-{{ $module }}" aria-label="All {{ $module }}"></div>
                    </div>
                    <div class="perm-group-body">
                        @foreach($perms as $p)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->name }}" id="p_{{ $p->id }}"
                                       data-check-item="perm-{{ $module }}" data-check-item-2="perm" @checked(in_array($p->name, old('permissions', $granted), true))>
                                <label class="form-check-label" for="p_{{ $p->id }}">{{ \Illuminate\Support\Str::after($p->name, '.') }} <small class="text-muted">· {{ $p->name }}</small></label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><x-empty-state icon="bi-key" title="No permissions defined" text="Create permissions first." /></div>
        @endforelse
    </div>
    @error('permissions')<div class="text-danger small mb-3">{{ $message }}</div>@enderror

    <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> {{ $editing ? 'Update role' : 'Create role' }}</button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-light">Cancel</a>
    </div>
</form>
@endsection

