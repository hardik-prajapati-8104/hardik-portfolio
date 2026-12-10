@extends('layouts.admin')
@section('title', 'Add Enquiry')
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.contacts.index') }}">Enquiries</a></li>@endsection
@section('content')
<div class="card" data-aos="fade-up">
    <div class="card-header"><h5>Record a new enquiry</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.contacts.store') }}" class="row g-3" novalidate>
            @csrf
            <x-form.input name="name" label="Full name" :required="true" col="col-md-6" />
            <x-form.input name="email" label="Email" type="email" :required="true" col="col-md-6" />
            <x-form.input name="phone" label="Phone number" type="tel" col="col-md-6" />
            <x-form.input name="subject" label="Subject" :required="true" col="col-md-6" />
            <x-form.textarea name="message" label="Message" :required="true" :rows="5" maxlength="5000" />
            <x-form.textarea name="admin_notes" label="Internal notes" :rows="3" help="Only visible to administrators." />
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> Save enquiry</button>
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
