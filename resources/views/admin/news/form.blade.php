@extends('layouts.admin')
@section('title', $news->exists ? 'Edit News' : 'Create News')
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.news.index') }}">News</a></li>@endsection
@section('actions')
    <a class="btn btn-danger btn-sm" href="{{ route('admin.news.index') }}"><i class="bi bi-skip-backward-fill me-1"></i> Back to List</a>
@endsection

@section('content')
{{-- Styles live inside #main so they also load when the admin swaps pages without a full reload. --}}
<link rel="stylesheet" href="{{ url('public/assets/backend/lib/dropify/css/dropify.min.css') }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/blog.css') }}?v={{ @filemtime(public_path('assets/backend/css/blog.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/banner-news.css') }}?v={{ @filemtime(public_path('assets/backend/css/banner-news.css')) ?: 1 }}">

@php
    $removeFlag = (string) old('remove_image', '0') === '1';
    $defaultImage = (! $removeFlag && $news->image_url) ? $news->image_url : null;
@endphp

{{-- data-blog-form: the Dropify + CKEditor module (js/pages/blog.js) is shared with the Blog form. --}}
<div class="card blog-form news-form" data-aos="fade-up">
    <div class="card-header"><h5>{{ $news->exists ? 'Edit News #'.$news->id : 'Create News' }}</h5></div>
    <div class="card-body">
        <form method="POST"
              action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}"
              enctype="multipart/form-data"
              data-blog-form
              data-upload-url="{{ route('admin.news.upload-image') }}"
              novalidate>
            @csrf @if($news->exists) @method('PUT') @endif
            <input type="hidden" name="remove_image" id="remove_image" value="{{ $removeFlag ? 1 : 0 }}">

            <div class="row g-4">
                {{-- News image (Dropify) --}}
                <div class="col-lg-4">
                    <label for="f_image" class="form-label">News Image</label>
                    <input type="file" name="image" id="f_image" class="dropify"
                           accept="image/png,image/jpeg,image/webp"
                           data-max-file-size="2M"
                           data-allowed-file-extensions="jpg jpeg png webp"
                           @if($defaultImage) data-default-file="{{ $defaultImage }}" @endif>
                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="cover-hint">JPG, PNG or WebP · max 2 MB.</div>
                </div>

                <div class="col-lg-8">
                    <div class="row g-3">
                        <x-form.input name="name" label="Name / Title" :value="$news->name" :required="true" placeholder="Name" maxlength="255" autofocus col="col-md-9" />
                        <x-form.select name="is_active" label="Status" :options="['1' => 'Active', '0' => 'Inactive']" :value="$news->is_active ? '1' : '0'" :required="true" col="col-md-3" />
                        <x-form.input name="image_alt" label="Image ALT Text" :value="$news->image_alt" placeholder="Image ALT Text (shown on news page)" maxlength="255" help="If empty, the news title is used as ALT text." />
                    </div>
                </div>

                {{-- News Content --}}
                <div class="col-lg-6">
                    <section class="bf-card">
                        <div class="bf-head"><h6>News Content</h6></div>
                        <div class="bf-body">
                            <div class="row g-3">
                                <x-form.textarea name="short_description" label="Short Description" :value="$news->short_description" placeholder="Short Description here" :rows="4" maxlength="1000" />
                                <x-form.input type="date" name="start_date" label="Start Date" :value="$news->start_date?->format('Y-m-d')" col="col-md-6" />
                                <x-form.input type="date" name="end_date" label="End Date" :value="$news->end_date?->format('Y-m-d')" col="col-md-6" help="The news is shown on the website between these dates (both optional)." />
                                <x-form.input name="company_name" label="Relevant Company Name" :value="$news->company_name" placeholder="Company Name" maxlength="255" />
                                <x-form.input name="analyst_view" label="Analyst View" :value="$news->analyst_view" placeholder="Analyst View" maxlength="255" />
                            </div>
                        </div>
                    </section>
                </div>

                {{-- News Meta data --}}
                <div class="col-lg-6">
                    <section class="bf-card">
                        <div class="bf-head"><h6>News Meta data</h6></div>
                        <div class="bf-body">
                            <div class="row g-3">
                                <x-form.input name="meta_title" label="Meta Title" :value="$news->meta_title" placeholder="Meta Title" maxlength="255" />
                                <x-form.textarea name="meta_description" label="Meta Description" :value="$news->meta_description" placeholder="Meta Description here" :rows="4" maxlength="500" />
                                <x-form.textarea name="keyword" label="Keyword" :value="$news->keyword" placeholder="News keyword" :rows="6" maxlength="1000" help="Separate keywords with commas." />
                            </div>
                        </div>
                    </section>
                </div>

                {{-- News Description (CKEditor) --}}
                <div class="col-12">
                    <section class="bf-card">
                        <div class="bf-head"><h6>News Description</h6></div>
                        <div class="bf-body">
                            <div class="row g-3">
                                <x-form.textarea name="description" label="Description" :value="$news->description" :required="true" placeholder="News Description" :rows="12" />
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
                                <x-form.textarea name="ld_json" label="LD Json Content" :value="$news->ld_json" :rows="14" class="font-monospace" spellcheck="false"
                                                 placeholder='<script type="application/ld+json">{ "@@context": "https://schema.org", "@@type": "NewsArticle", ... }</script>'
                                                 help='Paste the full <script type="application/ld+json"> ... </script> block (or just the JSON). It is checked for valid JSON and printed on the news details page.' />
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('admin.news.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
            </div>
        </form>
    </div>
</div>
@endsection
