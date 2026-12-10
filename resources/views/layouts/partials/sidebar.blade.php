@php
    $company = \App\Models\ContactDetail::current();
    $brand = $company?->company_name ?? config('app.name');
@endphp
<aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        {{-- <span class="brand-mark">
            @if($company?->logo_url)
                <img src="{{ $company->logo_url }}" alt="">
            @else
                {{ mb_strtoupper(mb_substr($brand, 0, 1)) }}
            @endif
        </span> --}}
        <span class="brand-text text-truncate" style="font-family: 'Merienda', cursive;">{{ \Illuminate\Support\Str::limit($brand, 16, '') }}<span>.</span></span>
    </a>
    

    <nav class="sidebar-scroll">
        {{-- Menu is generated from the `menus` table (Menu Management) and filtered by permission. --}}
        <ul class="list-unstyled m-0">
            @forelse($sidebarMenu ?? [] as $item)
                @include('layouts.partials.sidebar-item', ['item' => $item, 'depth' => 0])
            @empty
                <li class="menu-heading">No menu available</li>
            @endforelse
        </ul>
    </nav>

    <div class="sidebar-footer"><i class="bi bi-shield-check me-1"></i><span>Admin Panel · v1.0</span></div>
</aside>
