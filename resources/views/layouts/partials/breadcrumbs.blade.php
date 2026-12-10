{{-- Pale-green page band: back link / welcome line, title, breadcrumb trail on the left, page actions on the right. --}}
@php
    $isDashboard = request()->routeIs('admin.dashboard');
    $firstName = \Illuminate\Support\Str::before(auth()->user()->name, ' ');
@endphp
<div class="page-band">
    <div class="pb-left">
        @if($isDashboard)
            <div class="pb-kicker"><i class="bi bi-person"></i> Welcome back, {{ $firstName }}.</div>
        @else
            @can('dashboard.view')
                <a class="pb-kicker" href="{{ route('admin.dashboard') }}"><i class="bi bi-chevron-left"></i> Back to dashboard</a>
            @endcan
        @endif
        <h1 class="pb-title">@yield('title', 'Dashboard')</h1>
        @unless($isDashboard)
            <nav class="pb-crumbs" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    @can('dashboard.view')
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    @endcan
                    @yield('crumbs')
                    <li class="breadcrumb-item active" aria-current="page">@yield('title', 'Dashboard')</li>
                </ol>
            </nav>
        @endunless
    </div>
    <div class="pb-actions">@yield('actions')</div>
</div>
