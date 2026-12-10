{{-- One entry of the mega menu. depth 0 = left list, depth 1+ = items inside the right-hand panel. --}}
@if($item['is_heading'])
    <li class="{{ $depth === 0 ? 'mega-heading' : 'mp-heading' }}">{{ $item['name'] }}</li>
@else
    @php
        $children = $item['children'];
        $hasChildren = count($children) > 0;
        $active = \App\Services\MenuService::isActive($item);
        $external = $item['target'] === '_blank';
        $href = $item['href'];
        if (! preg_match('#^(?:https?:)?//#i', $href) && ! str_starts_with($href, '#')) {
            // Menu hrefs are cached as root-relative paths; prefix this application's mount path.
            $href = url(ltrim($href, '/'));
        }
        $hasOwnLink = $item['has_link'] && $href !== '#';
    @endphp

    @if($depth === 0)
        <li class="mega-item {{ $hasChildren ? 'has-sub' : '' }} {{ $hasChildren && $active ? 'is-current' : '' }}">
            @if($hasChildren)
                <button type="button" class="mega-link {{ $active ? 'active' : '' }}" aria-haspopup="true">
                    <span>{{ $item['name'] }}</span><i class="mi-chev bi bi-chevron-right"></i>
                </button>
                <div class="mega-panel">
                    <div class="mp-box">
                        @if($hasOwnLink)
                            <a href="{{ $href }}" class="mp-title">{{ $item['name'] }}</a>
                        @else
                            <span class="mp-title">{{ $item['name'] }}</span>
                        @endif
                        <ul class="mp-list">
                            @foreach($children as $child)
                                @include('layouts.partials.topnav-item', ['item' => $child, 'depth' => 1])
                            @endforeach
                        </ul>
                    </div>
                </div>
            @else
                <a href="{{ $href }}" class="mega-link {{ $active ? 'active' : '' }}"
                   @if($external) target="_blank" rel="noopener noreferrer" @endif
                   @if($active) aria-current="page" @endif>
                    <span>{{ $item['name'] }}</span>
                    @if($external)<i class="mi-chev bi bi-box-arrow-up-right"></i>@endif
                </a>
            @endif
        </li>
    @else
        @if($hasChildren)
            <li class="mp-group">
                <span class="mp-title">{{ $item['name'] }}</span>
                <ul class="mp-list">
                    @foreach($children as $child)
                        @include('layouts.partials.topnav-item', ['item' => $child, 'depth' => $depth + 1])
                    @endforeach
                </ul>
            </li>
        @else
            <li>
                <a href="{{ $href }}" class="mp-link {{ $active ? 'active' : '' }}"
                   @if($external) target="_blank" rel="noopener noreferrer" @endif
                   @if($active) aria-current="page" @endif>{{ $item['name'] }}</a>
            </li>
        @endif
    @endif
@endif
