{{--
    OIC.FormField — champ étiqueté. Props : label, as (input · select · textarea), options, hint, error, required, id.
    Les autres attributs (name, type, value, placeholder, autocomplete…) sont posés sur le contrôle ;
    « class » et « style » vont sur le conteneur .oic-field (ex. style="grid-column: 1 / -1").
    Options : liste de libellés, ou tableau valeur => libellé ; la valeur sélectionnée vient de l'attribut « value ».
    Exemple : <x-oic.form-field label="E-mail" name="email" type="email" :value="old('email')" :error="$errors->first('email')" required />
--}}
@props(['label', 'as' => 'input', 'options' => [], 'hint' => null, 'error' => null, 'required' => false, 'id' => null])

@php
    $name = $attributes->get('name');
    $fieldId = $id ?: 'oic-f-'.($name ? \Illuminate\Support\Str::slug(str_replace(['[', ']'], '-', $name)) : \Illuminate\Support\Str::random(6));
    $describedBy = $error ? $fieldId.'-err' : ($hint ? $fieldId.'-hint' : null);
    $value = $attributes->get('value');
    $wrapperClass = $attributes->get('class');
    $wrapperStyle = $attributes->get('style');
    $ctrlAttributes = $attributes->except(['class', 'value', 'style'])->merge(array_filter([
        'id' => $fieldId,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => $describedBy,
    ]))->class(['oic-field__ctrl', 'body']);
    $isList = array_is_list($options);
@endphp

<div @class(['oic-field', 'has-error' => $error, $wrapperClass => $wrapperClass]) @if ($wrapperStyle) style="{{ $wrapperStyle }}" @endif>
    <label for="{{ $fieldId }}" class="oic-field__label small">{{ $label }}@if ($required)<span class="oic-field__req" aria-hidden="true"> *</span>@endif</label>
    @if ($as === 'select')
        <select {{ $ctrlAttributes }} @required($required)>
            @foreach ($options as $key => $option)
                @php
                    $optionValue = $isList ? $option : $key;
                @endphp
                <option value="{{ $optionValue }}" @selected(! is_null($value) && (string) $value === (string) $optionValue)>{{ $option }}</option>
            @endforeach
        </select>
    @elseif ($as === 'textarea')
        <textarea rows="4" {{ $ctrlAttributes }} @required($required)>{{ $value }}</textarea>
    @else
        <input type="text" {{ $ctrlAttributes }} @if (! is_null($value)) value="{{ $value }}" @endif @required($required)>
    @endif
    @if ($error)
        <p id="{{ $fieldId }}-err" class="oic-field__err caption"><x-oic.icon name="x" :size="14" />{{ $error }}</p>
    @elseif ($hint)
        <p id="{{ $fieldId }}-hint" class="oic-field__hint caption">{{ $hint }}</p>
    @endif
</div>
