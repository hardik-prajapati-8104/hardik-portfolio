@extends('layouts.admin')
@php($editing = $user->exists)
@section('title', $editing ? 'Edit Administrator' : 'Add Administrator')
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Administrators</a></li>@endsection

@section('content')
<form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" novalidate>
    @csrf @if($editing) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card h-100">
                <div class="card-header"><h5>Account details</h5></div>
                <div class="card-body row g-3">
                    <x-form.input name="name" label="Full name" :value="$user->name" :required="true" col="col-md-6" />
                    <x-form.input name="email" label="Email" type="email" :value="$user->email" :required="true" col="col-md-6" />
                    <x-form.input name="phone" label="Phone" type="tel" :value="$user->phone" col="col-md-6" />
                    <x-form.input name="designation" label="Designation" :value="$user->designation" col="col-md-6" />
                    <x-form.input name="password" :label="$editing ? 'New password (leave blank to keep)' : 'Password'" type="password" :required="!$editing" :toggle="true" autocomplete="new-password" col="col-md-6" help="Min 8 chars, upper &amp; lower case and a number." />
                    <x-form.input name="password_confirmation" label="Confirm password" type="password" :required="!$editing" :toggle="true" autocomplete="new-password" col="col-md-6" />
                </div>
            </div>
        </div>
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
            <div class="card h-100">
                <div class="card-header"><h5>Access</h5></div>
                <div class="card-body">
                    <label class="form-label">Roles <span class="text-red">*</span></label>
                    @foreach($roles as $role)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->name }}" id="role_{{ $role->id }}" @checked(in_array($role->name, old('roles', $assigned), true))>
                            <label class="form-check-label" for="role_{{ $role->id }}">{{ $role->name }}</label>
                        </div>
                    @endforeach
                    @error('roles')<div class="text-danger small">{{ $message }}</div>@enderror
                    @error('roles.*')<div class="text-danger small">{{ $message }}</div>@enderror
                    <hr>
                    <x-form.switch name="is_active" label="Account active" :checked="$user->is_active" help="Inactive administrators cannot sign in." />
                </div>
            </div>
        </div>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> {{ $editing ? 'Update administrator' : 'Create administrator' }}</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </div>
</form>
@endsection
