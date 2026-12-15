{{--
  Generic repeater. Simple list: :fields="[['placeholder' => '…']]" (posts name[]).
  Rows of fields:  :fields="[['key' => 'label', 'placeholder' => '…', 'type' => 'text|url|textarea', 'grow' => 2]]" (posts name[i][key]).
--}}
@props(['name', 'label', 'fields', 'rows' => [], 'help' => null, 'add' => 'Add', 'col' => 'col-12'])
@php
    $simple = count($fields) === 1 && empty($fields[0]['key']);
    $current = (array) old($name, $rows);
    $cell = function (array $f, string $fieldName, $value, ?string $err = null) {
        $type = $f['type'] ?? 'text';
        $cls = 'form-control'.($err ? ' is-invalid' : '');
        $style = 'flex:'.($f['grow'] ?? 1).' 1 '.(($f['grow'] ?? 1) > 1 ? '260px' : '150px');
        $ph = e($f['placeholder'] ?? '');
        $val = e((string) $value);
        $n = e($fieldName);
        if ($type === 'select') {
            $opts = '';
            foreach (($f['options'] ?? []) as $k => $l) {
                $opts .= '<option value="'.e($k).'"'.((string) $k === (string) $value ? ' selected' : '').'>'.e($l).'</option>';
            }

            return "<select name=\"{$n}\" class=\"form-select".($err ? ' is-invalid' : '')."\" style=\"{$style}\"><option value=\"\">{$ph}</option>{$opts}</select>";
        }
        if ($type === 'textarea') {
            return "<textarea name=\"{$n}\" class=\"{$cls}\" rows=\"2\" maxlength=\"".($f['max'] ?? 1000)."\" placeholder=\"{$ph}\" style=\"{$style}\">{$val}</textarea>";
        }
        $max = $f['max'] ?? 500;

        return "<input type=\"".($type === 'url' ? 'url' : 'text')."\" name=\"{$n}\" value=\"{$val}\" class=\"{$cls}\" maxlength=\"{$max}\" placeholder=\"{$ph}\" style=\"{$style}\">";
    };
    $remove = '<button type="button" class="btn btn-light border btn-icon" data-row-remove aria-label="Remove"><i class="bi bi-trash"></i></button>';
@endphp
<div class="{{ $col }}">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div><label class="form-label mb-0">{{ $label }}</label>@if($help)<div class="form-text mt-0">{{ $help }}</div>@endif</div>
        <button type="button" class="btn btn-sm btn-light border" data-repeater-add="{{ $name }}"><i class="bi bi-plus-lg me-1"></i> {{ $add }}</button>
    </div>
    <div class="seo-repeater" data-repeater="{{ $name }}">
        @foreach($current as $i => $row)
            <div class="seo-row" data-row>
                @if($simple)
                    {!! $cell($fields[0], $name.'[]', is_string($row) ? $row : '', $errors->first($name.'.'.$i) ?: null) !!}
                @else
                    @foreach($fields as $f)
                        {!! $cell($f, $name.'['.$i.']['.$f['key'].']', is_array($row) ? ($row[$f['key']] ?? '') : '', $errors->first($name.'.'.$i.'.'.$f['key']) ?: null) !!}
                    @endforeach
                @endif
                {!! $remove !!}
                @if($simple)
                    @error($name.'.'.$i)<div class="invalid-feedback d-block w-100">{{ $message }}</div>@enderror
                @else
                    @foreach($fields as $f)@error($name.'.'.$i.'.'.$f['key'])<div class="invalid-feedback d-block w-100">{{ $message }}</div>@enderror @endforeach
                @endif
            </div>
        @endforeach
    </div>
    <template data-template="{{ $name }}">
        <div class="seo-row" data-row>
            @if($simple)
                {!! $cell($fields[0], $name.'[]', '') !!}
            @else
                @foreach($fields as $f){!! $cell($f, $name.'[__INDEX__]['.$f['key'].']', '') !!}@endforeach
            @endif
            {!! $remove !!}
        </div>
    </template>
    <div class="aeo-empty geo-empty" data-empty-for="{{ $name }}">Nothing added yet.</div>
</div>
