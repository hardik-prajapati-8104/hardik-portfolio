@props(['name', 'label' => null, 'options' => [], 'value' => [], 'help' => null, 'col' => 'col-12'])
@php
    $dot = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $current = array_map('strval', (array) old($dot, $value));
@endphp
<div class="{{ $col }}">
    @if($label)<label class="form-label">{{ $label }}</label>@endif
    <div class="seo-choices" data-choices="{{ $name }}" role="group" aria-label="{{ $label }}">
        @foreach($options as $k => $v)
            <label class="seo-choice">
                <input type="checkbox" name="{{ $name }}[]" value="{{ $k }}" @checked(in_array((string) $k, $current, true))>
                <span>{{ $v }}</span>
            </label>
        @endforeach
    </div>
    @error($dot)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    @error($dot.'.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    @if($help)<div class="form-text">{{ $help }}</div>@endif
</div>
