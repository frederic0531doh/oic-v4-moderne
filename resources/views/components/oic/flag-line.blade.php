{{--
    OIC.FlagLine — filet aux couleurs du drapeau. Props : width (120px par défaut ; un nombre = px), align (left · center).
--}}
@props(['width' => null, 'align' => 'left'])

@php
    $w = is_numeric($width) ? $width.'px' : $width;
@endphp

<span {{ $attributes->class(['oic-flag', 'oic-flag--center' => $align === 'center']) }} @if ($w) style="width: {{ $w }}" @endif aria-hidden="true"><span class="oic-flag__o"></span><span class="oic-flag__v"></span></span>
