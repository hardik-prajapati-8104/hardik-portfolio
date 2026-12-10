<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-base" content="{{ url('admin') }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    @include('layouts.partials.head-scripts')
    @include('layouts.partials.head-assets')
    @stack('styles')
</head>
<body data-layout="admin">
    <div class="sidebar-backdrop" aria-hidden="true"></div>

    @include('layouts.partials.sidebar')

    <div class="app-main">
        @include('layouts.partials.navbar')

        {{-- #main is the region swapped by the no-refresh navigation (public/assets/backend/js/admin.js) --}}
        <main class="page-content" id="main">
            @include('layouts.partials.breadcrumbs')
            @yield('content')
        </main>

        @include('layouts.partials.footer')
    </div>

    {{-- flash messages become toast notifications (read by admin.js after every page view) --}}
    @php
        $flashData = [
            'success' => session('success'),
            'error' => session('error'),
            'warning' => session('warning'),
            'info' => session('info'),
            'errors' => $errors->any(),
        ];
    @endphp
    <script type="application/json" id="flash-data">@json($flashData)</script>

    @include('layouts.partials.foot-assets')
    @stack('scripts')
</body>
</html>
