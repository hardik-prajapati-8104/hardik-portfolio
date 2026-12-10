<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') · @yield('title')</title>
    @include('layouts.partials.head-scripts')
    @include('layouts.partials.head-assets')
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3" data-layout="error">
<div class="text-center" style="max-width:480px" data-aos="fade-up">
    <div class="display-1 fw-bold text-red">@yield('code')</div>
    <h3 class="mb-2">@yield('title')</h3>
    <p class="text-muted mb-4">@yield('message')</p>
    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="btn btn-light me-2"><i class="bi bi-arrow-left"></i> Go back</a>
    <a href="{{ auth()->check() ? route('admin.dashboard') : route('home') }}" class="btn btn-primary"><i class="bi bi-house"></i> Home</a>
</div>
<script>window.__flash = {};</script>
@include('layouts.partials.foot-assets')
</body>
</html>
