@props(['icon', 'color' => 'red', 'value', 'label', 'change' => null, 'note' => 'since last month', 'delay' => 0])
<div class="card stat-card sc-{{ $color }} card-hover h-100" data-aos="fade-up" data-aos-delay="{{ $delay }}">
    <div class="card-body">
        <div class="sc-top">
            <span class="stat-icon {{ $color }}"><i class="bi {{ $icon }}"></i></span>
            <div class="stat-value">{{ is_numeric($value) ? number_format($value) : $value }}</div>
        </div>
        <div class="sc-bottom">
            <div class="stat-label">{{ $label }}</div>
            @if(!is_null($change))
                <span class="sc-chip" title="{{ $note }}">
                    <i class="bi {{ $change >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i> {{ abs($change) }}%
                </span>
            @endif
        </div>
    </div>
</div>
