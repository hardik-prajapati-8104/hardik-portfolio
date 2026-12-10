@extends('layouts.admin')
@php($editing = $menu->exists)
@section('title', $editing ? 'Edit Menu' : 'Add Menu')
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.menus.index') }}">Menus</a></li>@endsection

@section('content')
<div class="card" data-aos="fade-up">
    <div class="card-header"><h5>{{ $editing ? 'Edit “'.$menu->name.'”' : 'New menu item' }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ $editing ? route('admin.menus.update', $menu) : route('admin.menus.store') }}" class="row g-3" novalidate id="menuForm">
            @csrf @if($editing) @method('PUT') @endif

            <x-form.input name="name" label="Menu name" :value="$menu->name" :required="true" col="col-md-6" />
            <x-form.select name="parent_id" label="Parent menu" :options="collect($parents)->pluck('label', 'id')->all()" :value="$menu->parent_id" placeholder="— None (top level) —" col="col-md-6" help="Create nested sub-menus by choosing a parent." />

            <div class="col-md-6">
                <label class="form-label" for="f_icon">Icon <small class="text-muted">(Bootstrap Icons class)</small></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi {{ old('icon', $menu->icon) ?: 'bi-emoji-smile' }}" id="iconPreview"></i></span>
                    <input type="text" name="icon" id="f_icon" list="iconList" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon', $menu->icon) }}" placeholder="bi-house-door" maxlength="60">
                    @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <datalist id="iconList">
                    @foreach(['bi-house-door','bi-speedometer2','bi-envelope-paper','bi-people','bi-person-circle','bi-gear','bi-geo-alt','bi-shield-lock','bi-key','bi-list-nested','bi-bell','bi-clock-history','bi-graph-up','bi-bar-chart','bi-file-earmark-text','bi-folder','bi-cart','bi-box-seam','bi-calendar-event','bi-chat-dots','bi-image','bi-globe','bi-tag','bi-wallet2','bi-megaphone'] as $i)<option value="{{ $i }}">@endforeach
                </datalist>
                <div class="form-text">Browse names at <a href="https://icons.getbootstrap.com" target="_blank" rel="noopener noreferrer">icons.getbootstrap.com</a>.</div>
            </div>
            <x-form.input name="sort_order" label="Sort order" type="number" min="0" :value="$menu->sort_order" col="col-md-6" help="Lower numbers appear first. Leave empty to add at the end. You can also drag &amp; drop on the list." />

            <div class="col-md-6" data-link-field>
                <label class="form-label" for="f_route_name">Route name</label>
                <input type="text" name="route_name" id="f_route_name" list="routeList" class="form-control @error('route_name') is-invalid @enderror" value="{{ old('route_name', $menu->route_name) }}" placeholder="admin.contacts.index">
                @error('route_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <datalist id="routeList">@foreach($routeNames as $r)<option value="{{ $r }}">@endforeach</datalist>
                <div class="form-text">Preferred. Takes priority over the URL.</div>
            </div>
            <x-form.input name="url" label="Custom URL" :value="$menu->url" col="col-md-6" placeholder="/page or https://example.com" help="Used when no route name is set. Only http(s), relative or # links are allowed." />

            <x-form.select name="permission" label="Required permission" :options="$permissions->mapWithKeys(fn($p) => [$p => $p])->all()" :value="$menu->permission" placeholder="— Visible to everyone —" col="col-md-6" help="Users without this permission will not see the menu item." />
            <x-form.select name="target" label="Open link in" :options="['_self' => 'Same tab', '_blank' => 'New tab']" :value="$menu->target ?: '_self'" :required="true" col="col-md-6" />

            <x-form.switch name="is_heading" label="This is a section heading (label only, no link)" :checked="$menu->is_heading" col="col-md-6" />
            <x-form.switch name="is_active" label="Active (shown in sidebar)" :checked="$menu->exists ? $menu->is_active : true" col="col-md-6" />

            <div class="col-12 d-flex gap-2 pt-2">
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> {{ $editing ? 'Update menu' : 'Create menu' }}</button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

