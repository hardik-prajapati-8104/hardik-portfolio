@extends('layouts.auth')
@section('title', 'Reset password')
@section('content')
<div class="card">
    <div class="card-body p-4 p-md-5">
        <h3 class="mb-1">Set a new password</h3>
        <p class="text-muted mb-4">Use at least 8 characters with upper &amp; lower case letters and a number.</p>

        <form method="POST" action="{{ route('password.update') }}" class="row g-3" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-form.input name="email" label="Email address" type="email" :value="$email" :required="true" readonly />
            <x-form.input name="password" label="New password" type="password" :required="true" :toggle="true" autocomplete="new-password" />
            <x-form.input name="password_confirmation" label="Confirm new password" type="password" :required="true" :toggle="true" autocomplete="new-password" />
            <div class="col-12"><button class="btn btn-primary w-100 py-2" type="submit"><i class="bi bi-check2-circle me-1"></i> Reset password</button></div>
        </form>
    </div>
</div>
@endsection
