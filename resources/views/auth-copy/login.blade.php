@extends('layouts.auth')
@section('title', 'Sign in')
@section('content')
<div class="card">
    <div class="card-body p-4 p-md-5">
        <h3 class="mb-1">Welcome back 👋</h3>
        <p class="text-muted mb-4">Sign in to your administration account.</p>

        @if(session('success'))<div class="alert alert-success py-2">{{ session('success') }}</div>@endif

        <form method="POST" action="{{ route('login.store') }}" class="row g-3" novalidate>
            @csrf
            <x-form.input name="email" label="Email address" type="email" :required="true" autocomplete="username" autofocus placeholder="you@company.com" />
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <label for="f_password" class="form-label">Password <span class="text-red">*</span></label>
                    <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
                </div>
                <x-form.input name="password" type="password" :required="true" autocomplete="current-password" :toggle="true" col="" placeholder="••••••••" />
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                    <label class="form-check-label" for="remember">Keep me signed in on this device</label>
                </div>
            </div>
            <div class="col-12">
                <button class="btn btn-primary w-100 py-2" type="submit"><i class="bi bi-box-arrow-in-right me-1"></i> Sign in</button>
            </div>
        </form>
        <p class="text-center text-muted small mt-4 mb-0"><a href="{{ route('home') }}"><i class="bi bi-arrow-left"></i> Back to website</a></p>
    </div>
</div>
@endsection
