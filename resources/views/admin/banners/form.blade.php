@extends('layouts.admin')
@section('title', $banner->exists ? 'Edit Banner' : 'Create Banner')
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.banners.index') }}">Banners</a></li>@endsection
@section('actions')
    <a class="btn btn-danger btn-sm" href="{{ route('admin.banners.index') }}"><i class="bi bi-skip-backward-fill me-1"></i> Back to List</a>
@endsection

@section('content')
{{-- Styles live inside #main so they also load when the admin swaps pages without a full reload. --}}
<link rel="stylesheet" href="{{ url('public/assets/backend/lib/dropify/css/dropify.min.css') }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/blog.css') }}?v={{ @filemtime(public_path('assets/backend/css/blog.css')) ?: 1 }}">
<link rel="stylesheet" href="{{ url('public/assets/backend/css/banner-news.css') }}?v={{ @filemtime(public_path('assets/backend/css/banner-news.css')) ?: 1 }}">

@php
    $removeFlag = (string) old('remove_image', '0') === '1';
    $defaultImage = (! $removeFlag && $banner->image_url) ? $banner->image_url : null;
    $isNews = (string) old('is_news', $banner->is_news ? '1' : '0') === '1';
    $isAnimate = (string) old('is_animate', $banner->is_animate ? '1' : '0') === '1';
@endphp

<div class="card blog-form bn-form" data-aos="fade-up">
    <div class="card-header"><h5>{{ $banner->exists ? 'Edit Banner #'.$banner->id : 'Create Banner' }}</h5></div>
    <div class="card-body">
        <form method="POST"
              action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
              enctype="multipart/form-data" data-banner-form novalidate>
            @csrf @if($banner->exists) @method('PUT') @endif
            <input type="hidden" name="remove_image" id="remove_image" value="{{ $removeFlag ? 1 : 0 }}">

            <div class="row g-4">
                {{-- Banner image (Dropify) --}}
                <div class="col-lg-4">
                    <label for="f_image" class="form-label">Banner <span class="text-red">*</span></label>
                    <input type="file" name="image" id="f_image" class="dropify"
                           accept="image/png,image/jpeg,image/webp"
                           data-max-file-size="3M"
                           data-allowed-file-extensions="jpg jpeg png webp"
                           @if($defaultImage) data-default-file="{{ $defaultImage }}" @endif>
                    @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="cover-hint">JPG, PNG or WebP · max 3 MB · wide images (e.g. 1920 × 800) work best.</div>
                </div>

                <div class="col-lg-8">
                    <div class="row g-3">
                        <x-form.input name="name" label="Name" :value="$banner->name" :required="true" placeholder="Name" maxlength="255" autofocus col="col-md-6" />
                        <x-form.input type="number" name="sort_order" label="Sort Order" :value="$banner->sort_order" placeholder="Sort Order" min="0" max="99999" step="1" col="col-6 col-md-2" />
                        <x-form.select name="type" label="Type" :options="\App\Models\Banner::TYPES" :value="$banner->type" :required="true" col="col-6 col-md-2" />
                        <x-form.select name="is_active" label="Status" :options="['1' => 'Active', '0' => 'Inactive']" :value="$banner->is_active ? '1' : '0'" :required="true" col="col-6 col-md-2" />

                        <x-form.select name="is_news" label="Is News" :options="['0' => 'No', '1' => 'Yes']" :value="$isNews ? '1' : '0'" data-toggle-news col="col-6 col-md-2" />
                        <x-form.select name="event_action" label="Is Event" :options="\App\Models\Banner::EVENTS" :value="$banner->event_action" :required="true" col="col-6 col-md-2" />
                        <x-form.select name="is_animate" label="Is Animate" :options="['0' => 'No', '1' => 'Yes']" :value="$isAnimate ? '1' : '0'" data-toggle-animate col="col-6 col-md-2" />
                        <div class="col-md-4" data-animate-box @unless($isAnimate) style="display:none" @endunless>
                            <x-form.input name="animate_name" label="Animate Name" :value="$banner->animate_name" placeholder="Animate Name" maxlength="60" col="" help="An AOS animation, e.g. fade-up or zoom-in." />
                        </div>

                        <div class="col-12" data-news-box @unless($isNews) style="display:none" @endunless>
                            <x-form.select name="news_id" label="Select News" :options="$newsOptions" :value="$banner->news_id" placeholder="-- Select News --" col=""
                                           help="News details are managed from News Management. “Read More” / “Click Image” of this banner will open the selected news." />
                        </div>
                        <div class="col-12" data-link-box @if($isNews) style="display:none" @endif>
                            <x-form.input name="link_url" label="Link URL" :value="$banner->link_url" placeholder="/contact or https://…" maxlength="500" col=""
                                          help="Optional. Where the button / image goes when the banner is not tied to a news item. “Redirect to Register Page” falls back to /contact." />
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('admin.banners.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
            </div>
        </form>
    </div>
</div>
@endsection
