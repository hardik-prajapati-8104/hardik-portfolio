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
    <link rel="stylesheet" href="{{ url('public/assets/backend/css/auth.css') }}?v={{ @filemtime(public_path('assets/backend/css/auth.css')) ?: 1 }}">
    <script>
        /* Keep the full design intact on short windows (e.g. DevTools open): scale it to fit the height. */
        (function () {
            function fit() {
                var z = Math.max(.5, Math.min(1, (innerHeight - 32) / 720));
                document.documentElement.style.setProperty('--px-zoom', z.toFixed(3));
            }
            fit(); addEventListener('resize', fit);
        })();
    </script>
</head>
<body data-layout="auth" class="px-auth">
@php
    $company = \App\Models\ContactDetail::current();
    $brand = $company?->company_name ?? config('app.name');
@endphp
<div class="px-shell">
    {{-- Left: brand panel --}}
    <section class="px-aside" aria-hidden="true">
        <p class="px-tagline">Secure administration – manage your website, enquiries and team.</p>
        <h2 class="px-headline">Manage<br>your website</h2>

        <div class="px-phone-wrap">
            <div class="px-phone">
                <div class="px-screen">
                    <span class="px-notch"></span>
                    <div class="px-card-light">
                        <small>Enquiries · this week</small>
                        <strong>128 <sup>new</sup></strong>
                        <div class="px-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                        <div class="px-days"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
                    </div>
                    <div class="px-cat">Overview</div>
                    <div class="px-tiles">
                        <span><b>Menus</b>Pages</span>
                        <span><b>Roles</b>Access</span>
                        <span><b>Logs</b>Activity</span>
                    </div>
                    <div class="px-dock"><i></i><i></i><span class="ring"></span><i></i><i></i></div>
                </div>
            </div>
        </div>
        <span class="px-star"><i class="bi bi-asterisk"></i></span>
    </section>

    {{-- Right: form panel --}}
    <main class="px-main">
        <header class="px-top">
            <a href="{{ route('home') }}" class="px-brand">
                <span class="px-logo {{ $company?->logo_url ? 'has-img' : '' }}">@if($company?->logo_url)<img src="{{ $company->logo_url }}" alt="">@else<span>{{ mb_strtoupper(mb_substr($brand, 0, 1)) }}</span>@endif</span>
                {{ $brand }}
            </a>
            <a href="{{ route('home') }}" class="px-toplink"><i class="bi bi-arrow-up-right-circle"></i> Visit website</a>
        </header>

        <div class="px-center">
            <div class="px-card">
                @yield('content')
            </div>
        </div>

        <footer class="px-foot">
            <span>© {{ date('Y') }} {{ $brand }}</span>
            <nav>
                <a href="{{ route('contact') }}">Contact Us</a>
                <button type="button" class="theme js-theme-toggle" aria-label="Toggle theme"><i class="bi bi-circle-half"></i> Theme</button>
            </nav>
        </footer>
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
