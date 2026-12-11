@props(['name', 'label' => null, 'value' => [], 'help' => null, 'col' => 'col-12', 'placeholder' => 'Type a keyword and press Enter or comma'])
@php
    $dot = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $id = $attributes->get('id', 'f_'.str_replace('.', '_', $dot));
    $items = array_values(array_filter((array) old($dot, $value), 'is_string'));
@endphp
<div class="{{ $col }}">
    @if($label)<label for="{{ $id }}" class="form-label">{{ $label }}</label>@endif
    <div class="seo-tags form-control {{ $errors->has($dot) || $errors->has($dot.'.*') ? 'is-invalid' : '' }}" data-tags="{{ $name }}">
        @foreach($items as $t)
            <span class="seo-chip" data-chip>{{ $t }}<button type="button" aria-label="Remove {{ $t }}" data-chip-remove>&times;</button><input type="hidden" name="{{ $name }}[]" value="{{ $t }}"></span>
        @endforeach
        <input type="text" id="{{ $id }}" class="seo-tags-input" placeholder="{{ $placeholder }}" autocomplete="off" {{ $attributes->except('id') }}>
    </div>
    @error($dot)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    @error($dot.'.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    @if($help)<div class="form-text">{{ $help }}</div>@endif
</div>
