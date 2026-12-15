{{-- A measured Core Web Vitals value: <x-vital-badge metric="lcp" :data="$vitals['/about']['all']['lcp'] ?? null" /> --}}
@props(['metric', 'data' => null])
@php
    $cls = ['good' => 'badge-soft-success', 'ni' => 'badge-soft-warning', 'poor' => 'badge-soft-danger'];
    $label = ['good' => 'Good', 'ni' => 'Needs improvement', 'poor' => 'Poor'];
    $p75 = $data['p75'] ?? null;
    if ($p75 === null) {
        $text = '—';
    } elseif ($metric === 'cls') {
        $text = number_format($p75, 3);
    } else {
        $text = $p75 >= 1000 ? number_format($p75 / 1000, 2).' s' : round($p75).' ms';
    }
@endphp
@if($p75 === null)
    <span class="text-muted">—</span>
@else
    <span class="badge {{ $cls[$data['rating']] }}" data-bs-toggle="tooltip" data-bs-title="{{ $label[$data['rating']] }} · 75th percentile · {{ $data['n'] }} {{ \Illuminate\Support\Str::plural('visit', $data['n']) }}{{ $data['n'] < 10 ? ' (low sample)' : '' }}">{{ $text }}</span>
@endif
