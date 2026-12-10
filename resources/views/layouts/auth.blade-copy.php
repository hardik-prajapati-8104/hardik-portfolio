<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · {{ config('app.name') }}</title>
    @include('layouts.partials.head-scripts')
    @include('layouts.partials.head-assets')
</head>
<body data-layout="auth">
@php($company = \App\Models\ContactDetail::current())
<div class="auth-wrap">
    <section class="auth-aside">
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-3 text-decoration-none">
            <span class="brand-mark">@if($company?->logo_url)<img src="{{ $company->logo_url }}" alt="">@else{{ mb_strtoupper(mb_substr($company?->company_name ?? config('app.name'), 0, 1)) }}@endif</span>
            <span class="brand-text">{{ $company?->company_name ?? config('app.name') }}</span>
        </a>
        <div data-aos="fade-up">
            <h2>Run your enquiries,<br>team and website<br>from one <span style="color:#EF4444">control room</span>.</h2>
            <p class="mt-3">Secure role-based administration for contact management, menus, permissions and activity tracking.</p>
        </div>
        <small class="text-secondary position-relative" style="z-index:1">© {{ date('Y') }} {{ $company?->company_name ?? config('app.name') }}</small>
    </section>
    <main class="auth-main">
        <div class="auth-card" data-aos="fade-up">
            @yield('content')
        </div>
    </main>
</div>
<script>
    window.__flash = {{ \Illuminate\Support\Js::from([
        'success' => session('success'),
        'error' => session('error'),
        'status' => null,
        'errors' => false,
    ]) }};
</script>
@include('layouts.partials.foot-assets')
</body>
</html>
