@extends('layouts.admin')
@php($editing = $faq->exists)
@section('title', $editing ? 'Edit FAQ' : 'Create FAQ')
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.faqs.index') }}">FAQs</a></li>@endsection

@section('content')
<div class="card" data-aos="fade-up">
    <div class="card-header"><h5>{{ $editing ? 'Edit FAQ #'.$faq->id : 'Create FAQs' }}</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ $editing ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="row g-3 justify-content-center" novalidate>
            @csrf @if($editing) @method('PUT') @endif

            <div class="col-lg-9 col-xl-8">
                <div class="row g-3">
                    <x-form.input name="question" label="Question" :value="$faq->question" :required="true" placeholder="Question" maxlength="255" autofocus />
                    <x-form.textarea name="answer" label="Answer" :value="$faq->answer" :required="true" placeholder="Answer" :rows="5" maxlength="5000" data-counter="#answerCount" />
                    <div class="col-12 mt-1"><small class="text-muted"><span id="answerCount">0</span> characters</small></div>
                    <x-form.input name="sort_order" label="Sort Order" type="number" min="0" :value="$faq->sort_order" placeholder="Sort Order" col="col-md-6" help="Lower numbers appear first. Leave empty to add at the end." />
                    <x-form.select name="is_active" label="Status" :options="['1' => 'Active', '0' => 'Inactive']" :value="$faq->is_active ? '1' : '0'" :required="true" col="col-md-6" />
                </div>
            </div>

            <div class="col-12"><hr class="my-2"></div>
            <div class="col-12 d-flex justify-content-center gap-2">
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-danger"><i class="bi bi-arrow-left me-1"></i> Back</a>
                <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i> Submit</button>
            </div>
        </form>
    </div>
</div>
@endsection
