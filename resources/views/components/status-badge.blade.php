@props(['status'])
@php($label = \App\Models\Contact::STATUSES[$status] ?? ucfirst($status))
@php($color = \App\Models\Contact::STATUS_COLORS[$status] ?? 'secondary')
<span class="badge badge-soft-{{ $color === 'primary' ? 'dark' : $color }}">{{ $label }}</span>
