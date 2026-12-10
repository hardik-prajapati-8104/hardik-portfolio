@props(['name', 'label' => null, 'options' => [], 'value' => null, 'required' => false, 'placeholder' => null, 'help' => null, 'col' => 'col-12'])
@php
    $dot = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $id = $attributes->get('id', 'f_'.str_replace('.', '_', $dot));
    $current = (string) old($dot, $value);
@endphp
<div class="{{ $col }}">
    @if($label)
        <label for="{{ $id }}" class="form-label">{{ $label }} @if($required)<span class="text-red">*</span>@endif</label>
    @endif
    <select name="{{ $name }}" {{ $attributes->merge(['class' => 'form-select '.($errors->has($dot) ? 'is-invalid' : ''), 'id' => $id]) }} @required($required)>
        @if($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach($options as $k => $v)
            <option value="{{ $k }}" @selected((string) $k === $current)>{{ $v }}</option>
        @endforeach
    </select>
    @error($dot)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if($help)<div class="form-text">{{ $help }}</div>@endif
</div>
