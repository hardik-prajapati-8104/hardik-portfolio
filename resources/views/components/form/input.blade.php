@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'required' => false, 'help' => null, 'col' => 'col-12', 'toggle' => false])
@php
    $dot = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $id = $attributes->get('id', 'f_'.str_replace('.', '_', $dot));
    $val = $type === 'password' || $type === 'file' ? null : old($dot, $value);
@endphp
<div class="{{ $col }}">
    @if($label)
        <label for="{{ $id }}" class="form-label">{{ $label }} @if($required)<span class="text-red">*</span>@endif</label>
    @endif
    <div class="{{ $toggle ? 'input-group' : '' }}">
        <input type="{{ $type }}" name="{{ $name }}" @if($type !== 'file' && $type !== 'password') value="{{ $val }}" @endif
               {{ $attributes->merge(['class' => 'form-control '.($errors->has($dot) ? 'is-invalid' : ''), 'id' => $id]) }}
               @required($required)>
        @if($toggle)
            <button class="btn btn-light border" type="button" data-toggle-password="#{{ $id }}" tabindex="-1" aria-label="Show password"><i class="bi bi-eye"></i></button>
        @endif
        @error($dot)<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @if($help)<div class="form-text">{{ $help }}</div>@endif
</div>
