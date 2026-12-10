@props(['icon' => 'bi-inbox', 'title' => 'Nothing here yet', 'text' => null])
<div class="empty-state">
    <i class="bi {{ $icon }}"></i>
    <h6 class="mb-1">{{ $title }}</h6>
    @if($text)<p class="mb-3">{{ $text }}</p>@endif
    {{ $slot }}
</div>
