@if($item['is_heading'])
    <li class="menu-heading">{{ $item['name'] }}</li>
@else
    @php
        $hasChildren = count($item['children']) > 0;
        $active = \App\Services\MenuService::isActive($item);
        $external = $item['target'] === '_blank';
        $href = $item['href'];
        if (! preg_match('#^(?:https?:)?//#i', $href) && ! str_starts_with($href, '#')) {
            // Prefix local links with this application's mount path. Menu hrefs
            // are cached as root-relative paths, which break under a subdirectory.
            $href = url(ltrim($href, '/'));
        }
    @endphp
    <li class="menu-item {{ $hasChildren ? 'has-sub' : '' }} {{ $hasChildren && $active ? 'open' : '' }}">
        @if($hasChildren)
            <a href="#sub-{{ $item['id'] }}" class="menu-link {{ $active ? 'active' : '' }}" data-bs-toggle="collapse"
               role="button" aria-expanded="{{ $active ? 'true' : 'false' }}" aria-controls="sub-{{ $item['id'] }}" data-tip="{{ $item['name'] }}">
                <i class="mi bi {{ $item['icon'] ?: 'bi-folder' }}"></i>
                <span class="ml">{{ $item['name'] }}</span>
                <i class="chev bi bi-chevron-down"></i>
            </a>
            <ul class="collapse submenu {{ $active ? 'show' : '' }}" id="sub-{{ $item['id'] }}">
                @foreach($item['children'] as $child)
                    @include('layouts.partials.sidebar-item', ['item' => $child, 'depth' => $depth + 1])
                @endforeach
            </ul>
        @else
            <a href="{{ $href }}" class="menu-link {{ $active ? 'active' : '' }}"
               @if($external) target="_blank" rel="noopener noreferrer" @endif
               @if($active) aria-current="page" @endif data-tip="{{ $item['name'] }}">
                @if($item['icon'])
                    <i class="mi bi {{ $item['icon'] }}"></i>
                @elseif($depth > 0)
                    <span class="dot"></span>
                @else
                    <i class="mi bi bi-circle"></i>
                @endif
                <span class="ml">{{ $item['name'] }}</span>
                @if($external)<i class="chev bi bi-box-arrow-up-right"></i>@endif
            </a>
        @endif
    </li>
@endif
