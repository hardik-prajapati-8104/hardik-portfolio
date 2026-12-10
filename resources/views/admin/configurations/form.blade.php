@extends('layouts.admin')
@php($editing = $configuration->exists)
@section('title', $editing ? 'Edit Configuration' : 'Add Configuration')
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.configurations.index') }}">Configuration</a></li>@endsection

@section('content')
<div class="card" data-aos="fade-up">
    <div class="card-header"><h5>{{ $editing ? 'Edit “'.$configuration->key.'”' : 'New configuration' }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ $editing ? route('admin.configurations.update', $configuration) : route('admin.configurations.store') }}" class="row g-3" novalidate>
            @csrf @if($editing) @method('PUT') @endif

            <x-form.input name="name" label="Name" :value="$configuration->name" :required="true" col="col-md-6" placeholder="Contact email" maxlength="150" />
            <x-form.input name="key" label="Key" :value="$configuration->key" :required="true" col="col-md-6" placeholder="CONTACT_EMAIL" maxlength="150"
                :data-key-from="$editing ? null : '#f_name'"
                help="Letters, numbers, underscores and dots. Saved in capitals. Use it in code with Configuration::get('KEY')." />
            <x-form.textarea name="value" label="Value" :value="$configuration->value" col="col-12" :rows="5" maxlength="5000" data-counter="#valueCount" />
            <div class="col-12 mt-1"><small class="text-muted"><span id="valueCount">0</span> characters</small></div>

            <div class="col-12 d-flex gap-2 pt-2">
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> {{ $editing ? 'Update configuration' : 'Save configuration' }}</button>
                <a href="{{ route('admin.configurations.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
