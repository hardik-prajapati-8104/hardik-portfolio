@props(['name', 'label', 'checked' => false, 'help' => null, 'col' => 'col-12'])
@php($dot = str_replace(['[]', '[', ']'], ['', '.', ''], $name))
<div class="{{ $col }}">
    <div class="form-check form-switch">
        <input type="hidden" name="{{ $name }}" value="0">
        <input class="form-check-input" type="checkbox" role="switch" name="{{ $name }}" value="1" id="sw_{{ $dot }}" @checked(old($dot, $checked) ? true : false) {{ $attributes }}>
        <label class="form-check-label" for="sw_{{ $dot }}">{{ $label }}</label>
    </div>
    @if($help)<div class="form-text">{{ $help }}</div>@endif
</div>
