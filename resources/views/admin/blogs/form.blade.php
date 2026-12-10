@extends('layouts.admin')
@section('title', $editing ? 'Edit Blog' : 'Create Blog')
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.blogs.index') }}">Blogs</a></li>@endsection

@section('content')
{{-- Styles live inside #main so they also load when the admin swaps pages without a full reload. --}}
<link rel="stylesheet" href="{{ url('public/assets/backend/lib/dropify/css/dropify.min.css') }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/blog.css') }}?v={{ @filemtime(public_path('assets/backend/css/blog.css')) ?: 1 }}">

@php
    $removeFlag = (string) old('remove_image', '0') === '1';
    $defaultImage = (! $removeFlag && $blog->image_url) ? $blog->image_url : null;
@endphp

<div class="card blog-form" data-aos="fade-up">
    <div class="card-header"><h5>{{ $editing ? 'Edit Blog #'.$blog->id : 'Create Blog' }}</h5></div>
    <div class="card-body">
        <form method="POST"
              action="{{ $editing ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}"
              enctype="multipart/form-data"
              data-blog-form
              data-upload-url="{{ route('admin.blogs.upload-image') }}"
              novalidate>
            @csrf @if($editing) @method('PUT') @endif
            <input type="hidden" name="remove_image" id="remove_image" value="{{ $removeFlag ? 1 : 0 }}">

            {{-- Image (Dropify) --}}
            <div class="blog-cover">
                <label for="f_image" class="form-label">Image</label>
                <input type="file" name="image" id="f_image" class="dropify"
                       accept="image/png,image/jpeg,image/webp"
                       data-max-file-size="2M"
                       data-allowed-file-extensions="jpg jpeg png webp"
                       @if($defaultImage) data-default-file="{{ $defaultImage }}" @endif>
                @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                <div class="cover-hint">JPG, PNG or WebP · max 2 MB.</div>
            </div>

            <div class="row g-4">
                {{-- Blog Content --}}
                <div class="col-lg-6">
                    <section class="bf-card">
                        <div class="bf-head"><h6>Blog Content</h6></div>
                        <div class="bf-body">
                            <div class="row g-3">
                                <x-form.input name="name" label="Name" :value="$blog->name" :required="true" placeholder="Name" maxlength="255" autofocus />
                                <x-form.textarea name="short_description" label="Short Description" :value="$blog->short_description" placeholder="Short Description here" :rows="4" maxlength="1000" />
                                <x-form.input name="analyst_view" label="Analyst View" :value="$blog->analyst_view" placeholder="Analyst View" maxlength="255" />
                                <x-form.select name="is_active" label="Status" :options="['1' => 'Active', '0' => 'Inactive']" :value="$blog->is_active ? '1' : '0'" :required="true" />
                            </div>
                        </div>
                    </section>
                </div>

                {{-- Blog Meta data --}}
                <div class="col-lg-6">
                    <section class="bf-card">
                        <div class="bf-head"><h6>Blog Meta data</h6></div>
                        <div class="bf-body">
                            <div class="row g-3">
                                <x-form.input name="meta_title" label="Meta Title" :value="$blog->meta_title" placeholder="Meta Title" maxlength="255" />
                                <x-form.textarea name="meta_description" label="Meta Description" :value="$blog->meta_description" placeholder="Meta Description here" :rows="4" maxlength="500" />
                                <x-form.textarea name="keyword" label="Keyword" :value="$blog->keyword" placeholder="Blog keyword" :rows="4" maxlength="1000" help="Separate keywords with commas." />
                            </div>
                        </div>
                    </section>
                </div>

                {{-- Description (CKEditor) --}}
                <div class="col-12">
                    <section class="bf-card">
                        <div class="bf-head"><h6>Description</h6></div>
                        <div class="bf-body">
                            <div class="row g-3">
                                <x-form.textarea name="description" label="Description" :value="$blog->description" :required="true" placeholder="Blog Description" :rows="12" />
                            </div>
                        </div>
                    </section>
                </div>

                {{-- Meta LD JSON --}}
                <div class="col-12">
                    <section class="bf-card">
                        <div class="bf-head"><h6>Meta LD Json Content</h6></div>
                        <div class="bf-body">
                            <div class="row g-3">
                                <x-form.textarea name="ld_json" label="LD Json Content" :value="$blog->ld_json" :rows="14" class="font-monospace" spellcheck="false" placeholder="Paste your JSON-LD here (optional)" help="Optional. Must be valid JSON – it is printed on the blog page inside a script type=ld+json tag." />
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
            </div>
        </form>
    </div>
</div>
@endsection
