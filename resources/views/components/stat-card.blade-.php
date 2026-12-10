@props(['icon', 'color' => 'red', 'value', 'label', 'change' => null, 'note' => 'since last month', 'delay' => 0])
<div class="card stat-card card-hover h-100" data-aos="fade-up" data-aos-delay="{{ $delay }}">
    <div class="card-body">
        <div>
            <div class="stat-value">{{ is_numeric($value) ? number_format($value) : $value }}</div>
            <div class="stat-label">{{ $label }}</div>
            @if(!is_null($change))
                <div class="small">
                    @if($change >= 0)
                        <i class="bi bi-arrow-up trend-up"></i> <span class="trend-up">{{ $change }}%</span>
                    @else
                        <i class="bi bi-arrow-down trend-down"></i> <span class="trend-down">{{ abs($change) }}%</span>
                    @endif
                    <span class="text-muted ms-1">{{ $note }}</span>
                </div>
            @endif
        </div>
        <span class="stat-icon {{ $color }}"><i class="bi {{ $icon }}"></i></span>
    </div>
</div>
