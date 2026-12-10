<div class="page-header" data-aos="fade-in">
    <h1 class="page-title">@yield('title', 'Dashboard')</h1>
    <div class="d-flex align-items-center flex-wrap gap-3">
        @yield('actions')
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                @can('dashboard.view')
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                @endcan
                @yield('crumbs')
                <li class="breadcrumb-item active" aria-current="page">@yield('title', 'Dashboard')</li>
            </ol>
        </nav>
    </div>
</div>
