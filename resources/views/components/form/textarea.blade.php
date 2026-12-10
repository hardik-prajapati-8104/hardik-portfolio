@props(['name', 'label' => null, 'value' => null, 'required' => false, 'help' => null, 'col' => 'col-12', 'rows' => 4])
@php
    $dot = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $id = $attributes->get('id', 'f_'.str_replace('.', '_', $dot));
@endphp
<div class="{{ $col }}">
    @if($label)
        <label for="{{ $id }}" class="form-label">{{ $label }} @if($required)<span class="text-red">*</span>@endif</label>
    @endif
    <textarea name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->merge(['class' => 'form-control '.($errors->has($dot) ? 'is-invalid' : ''), 'id' => $id]) }} @required($required)>{{ old($dot, $value) }}</textarea>
    @error($dot)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if($help)<div class="form-text">{{ $help }}</div>@endif
</div>
