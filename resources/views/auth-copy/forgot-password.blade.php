@extends('layouts.auth')
@section('title', 'Forgot password')
@section('content')
<div class="card">
    <div class="card-body p-4 p-md-5">
        <h3 class="mb-1">Forgot your password?</h3>
        <p class="text-muted mb-4">Enter your administrator email and we'll send you a reset link.</p>

        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

        <form method="POST" action="{{ route('password.email') }}" class="row g-3" novalidate>
            @csrf
            <x-form.input name="email" label="Email address" type="email" :required="true" autofocus placeholder="you@company.com" />
            <div class="col-12"><button class="btn btn-primary w-100 py-2" type="submit"><i class="bi bi-send me-1"></i> Email reset link</button></div>
        </form>
        <p class="text-center small mt-4 mb-0"><a href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> Back to sign in</a></p>
    </div>
</div>
@endsection
