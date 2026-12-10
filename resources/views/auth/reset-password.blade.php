@extends('layouts.auth')
@section('title', 'Reset password')
@section('content')
<h1 class="px-title">New password</h1>
<p class="px-sub">Use at least 8 characters with upper &amp; lower case letters and a number.</p>

<form method="POST" action="{{ route('password.update') }}" class="px-form" novalidate>
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <x-form.input name="email" type="email" :value="$email" :required="true" readonly aria-label="Email address" />
    <x-form.input name="password" type="password" :required="true" :toggle="true" autocomplete="new-password" placeholder="New password" aria-label="New password" />
    <x-form.input name="password_confirmation" type="password" :required="true" :toggle="true" autocomplete="new-password" placeholder="Confirm new password" aria-label="Confirm new password" />
    <button class="px-btn" type="submit"><i class="bi bi-check2-circle"></i> Reset password</button>
</form>
<a href="{{ route('login') }}" class="px-back"><i class="bi bi-arrow-left"></i> Back to sign in</a>
@endsection
