{{--
    Champ de formulaire de l'administration (Bootstrap 5 / AdminLTE v4), avec message d'erreur.
    Props : label, name, type (text, email, number, file…), as (input · textarea · select),
    options (valeur => libellé), value (liste pour un select multiple, nommé « champ[] »), help, required, rows.
    Les noms imbriqués (« translations[en][title] ») retrouvent l'ancienne saisie et l'erreur par leur clé à points.
    Les autres attributs (step, accept, placeholder…) sont transmis au contrôle.
--}}
@props([
    'label',
    'name',
    'type' => 'text',
    'as' => 'input',
    'options' => [],
    'value' => null,
    'help' => null,
    'required' => false,
    'rows' => 4,
])
@php
    $key = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $fieldId = 'f-'.\Illuminate\Support\Str::slug($key);
    $current = old($key, $value);
    $selectedValues = array_map('strval', (array) $current);
    $hasError = $errors->has($key);
    $describedBy = trim(($help ? $fieldId.'-help ' : '').($hasError ? $fieldId.'-error' : '')) ?: null;
@endphp
<div {{ $attributes->only('class')->class(['mb-3']) }}>
    <label for="{{ $fieldId }}" class="form-label">{{ $label }}@if ($required) <span class="text-danger" aria-hidden="true">*</span>@endif</label>
    @if ($as === 'textarea')
        <textarea id="{{ $fieldId }}" name="{{ $name }}" rows="{{ $rows }}" @class(['form-control', 'is-invalid' => $hasError]) @required($required) @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif {{ $attributes->except('class') }}>{{ $current }}</textarea>
    @elseif ($as === 'select')
        <select id="{{ $fieldId }}" name="{{ $name }}" @class(['form-select', 'is-invalid' => $hasError]) @required($required) @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif {{ $attributes->except('class') }}>
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected(in_array((string) $optionValue, $selectedValues, true))>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'file') value="{{ $current }}" @endif @class(['form-control', 'is-invalid' => $hasError]) @required($required) @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif {{ $attributes->except('class') }}>
    @endif
    @if ($help)
        <div id="{{ $fieldId }}-help" class="form-text">{{ $help }}</div>
    @endif
    @error($key)
        <div id="{{ $fieldId }}-error" class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
