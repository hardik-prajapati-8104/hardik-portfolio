@extends('layouts.auth')
@section('title', 'Sign in')
@section('content')
<h1 class="px-title">Sign In</h1>
<p class="px-sub">Sign in to your administration account.</p>

@if(session('success'))<div class="px-alert">{{ session('success') }}</div>@endif

<form method="POST" action="{{ route('login.store') }}" class="px-form" novalidate>
    @csrf
    <x-form.input name="email" type="email" :required="true" autocomplete="username" autofocus placeholder="Email or Username" aria-label="Email or username" />

    <div>
        <x-form.input name="password" type="password" :required="true" autocomplete="current-password" :toggle="true" col="" placeholder="Password" aria-label="Password" />
        <div class="px-row mt-2">
            <a href="{{ route('password.request') }}" class="px-link">Forgot password?</a>
        </div>
    </div>

    <label class="px-check" for="remember">
        <input type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
        Keep me signed in on this device
    </label>

    <button class="px-btn" type="submit"><i class="bi bi-box-arrow-in-right"></i> Sign In</button>
</form>
@endsection
