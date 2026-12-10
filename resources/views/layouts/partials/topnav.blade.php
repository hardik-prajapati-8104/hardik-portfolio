@php
    $user = auth()->user();
    $company = \App\Models\ContactDetail::current();
    $brand = $company?->company_name ?? config('app.name');
@endphp
<header class="topnav">
    <a href="{{ route('admin.dashboard') }}" class="tn-brand" aria-label="{{ $brand }}">
        <span class="brand-text text-truncate" style="font-family: 'Merienda', cursive;">{{ \Illuminate\Support\Str::limit($brand, 16, '') }}<span>.</span></span>
    </a>

    {{-- Menu pill: opens the mega menu. Items come from the `menus` table (Menu Management), filtered by permission. --}}
    <div class="tn-menu">
        <button type="button" class="menu-btn" data-mega-toggle aria-expanded="false" aria-controls="megaMenu">
            <i class="mb-ico bi bi-text-indent-right"></i><span>Menu</span><i class="mb-chev bi bi-chevron-down"></i><i class="mb-x bi bi-x-lg"></i>
        </button>
        <nav class="mega" id="megaMenu" aria-label="Main navigation">
            <ul class="mega-l1">
                @forelse($sidebarMenu ?? [] as $item)
                    @include('layouts.partials.topnav-item', ['item' => $item, 'depth' => 0])
                @empty
                    <li class="mega-heading">No menu available</li>
                @endforelse
            </ul>
        </nav>
    </div>

    <div class="tn-right">
        {{-- Global search (popover) --}}
        <button class="icon-btn" type="button" data-search-toggle aria-label="Search" aria-expanded="false" data-bs-toggle="tooltip" data-bs-title="Search ( / )"><i class="bi bi-search"></i></button>
        <div class="tn-search" id="tnSearch">
            <form class="search-box" action="{{ route('admin.search') }}" method="GET" role="search" autocomplete="off" data-no-lock>
                <input type="search" id="globalSearch" name="q" class="form-control" placeholder="Search for results…"
                       value="{{ request()->routeIs('admin.search') ? request('q') : '' }}" data-suggest="{{ route('admin.search.suggest') }}" aria-label="Global search" maxlength="100">
                <i class="bi bi-search search-ico"></i>
                <div class="search-results" id="searchResults" role="listbox"></div>
            </form>
        </div>

        <button class="icon-btn js-theme-toggle hide-sm" type="button" aria-label="Toggle dark mode" data-bs-toggle="tooltip" data-bs-title="Dark / light mode">
            <i class="js-theme-icon bi bi-moon-stars"></i>
        </button>
        <button class="icon-btn js-fullscreen hide-sm" type="button" aria-label="Toggle fullscreen" data-bs-toggle="tooltip" data-bs-title="Fullscreen">
            <i class="bi bi-arrows-fullscreen"></i>
        </button>

        {{-- Notifications --}}
        @can('notifications.view')
        <div class="dropdown">
            <button class="icon-btn" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-label="Notifications" aria-expanded="false">
                <i class="bi bi-chat-square-dots"></i>
                @if(($unreadCount ?? 0) > 0)<span class="dot-badge" title="{{ $unreadCount }} unread"></span>@endif
            </button>
            <div class="dropdown-menu dropdown-menu-end notif-menu">
                <div class="notif-head">
                    <strong>Notifications @if(($unreadCount ?? 0) > 0)<span class="badge badge-soft-danger ms-1">{{ $unreadCount }} new</span>@endif</strong>
                    @if(($unreadCount ?? 0) > 0)
                        <form method="POST" action="{{ route('admin.notifications.read-all') }}" data-no-lock>@csrf
                            <button class="btn btn-link btn-sm p-0 text-red" type="submit">Mark all read</button>
                        </form>
                    @endif
                </div>
                @forelse(($unreadNotifications ?? []) as $n)
                    <a class="notif-item" href="{{ route('admin.notifications.open', $n->id) }}">
                        <span class="notif-ico"><i class="bi {{ $n->data['icon'] ?? 'bi-bell' }}"></i></span>
                        <span class="min-w-0">
                            <span class="d-block fw-medium text-truncate">{{ $n->data['title'] ?? 'Notification' }}</span>
                            <small class="d-block text-muted text-truncate">{{ $n->data['message'] ?? '' }}</small>
                            <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                        </span>
                    </a>
                @empty
                    <div class="text-center text-muted py-4"><i class="bi bi-bell-slash fs-3 d-block mb-1"></i>You're all caught up</div>
                @endforelse
                <a href="{{ route('admin.notifications.index') }}" class="d-block text-center py-2 border-top fw-medium">View all notifications</a>
            </div>
        </div>
        @endcan

        {{-- Profile tab (merges into the page band) --}}
        <div class="dropdown h-100 ms-2">
            <button class="tn-user" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="tn-name">{{ \Illuminate\Support\Str::before($user->name, ' ') }}</span>
                <img src="{{ $user->avatar_url }}" class="avatar" width="40" height="40" alt="">
            </button>
            <div class="dropdown-menu dropdown-menu-end" style="min-width: 240px">
                <div class="px-3 py-2 d-flex align-items-center gap-2">
                    <img src="{{ $user->avatar_url }}" class="avatar" width="42" height="42" alt="">
                    <div class="min-w-0">
                        <div class="fw-medium text-truncate">{{ $user->name }}</div>
                        <small class="text-muted d-block text-truncate">{{ $user->roles->first()?->name ?? 'No role' }}</small>
                    </div>
                </div>
                <hr class="dropdown-divider">
                @can('profile.view')
                    <a class="dropdown-item" href="{{ route('admin.profile.show') }}"><i class="bi bi-person"></i> My Profile</a>
                    <a class="dropdown-item" href="{{ route('admin.profile.show', ['tab' => 'settings']) }}"><i class="bi bi-gear"></i> Account Settings</a>
                    <a class="dropdown-item" href="{{ route('admin.profile.show', ['tab' => 'password']) }}"><i class="bi bi-key"></i> Change Password</a>
                    <hr class="dropdown-divider">
                @endcan
                <form method="POST" action="{{ route('logout') }}" data-no-lock>@csrf
                    <button class="dropdown-item text-danger w-100" type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </div>
    </div>
</header>
