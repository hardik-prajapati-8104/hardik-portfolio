@extends('layouts.auth')
@section('title', 'Forgot password')
@section('content')
<h1 class="px-title">Forgot password?</h1>
<p class="px-sub">Enter your administrator email and we'll send you a reset link.</p>

@if(session('success'))<div class="px-alert">{{ session('success') }}</div>@endif

<form method="POST" action="{{ route('password.email') }}" class="px-form" novalidate>
    @csrf
    <x-form.input name="email" type="email" :required="true" autofocus placeholder="Email or Username" aria-label="Email address" />
    <button class="px-btn" type="submit"><i class="bi bi-send"></i> Email reset link</button>
</form>
<a href="{{ route('login') }}" class="px-back"><i class="bi bi-arrow-left"></i> Back to sign in</a>
@endsection
