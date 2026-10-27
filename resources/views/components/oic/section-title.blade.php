{{--
    OIC.SectionTitle — titre de chapitre. Props : strong, light, number, eyebrow, as (h1 · h2 · h3), align (left · center), inverse.
    Le contenu du slot devient le chapeau (lead). Le numéro est décoratif (masqué aux lecteurs d'écran).
--}}
@props(['strong', 'light' => null, 'number' => null, 'eyebrow' => null, 'as' => 'h2', 'align' => 'left', 'inverse' => false])

@php
    $tag = in_array($as, ['h1', 'h2', 'h3'], true) ? $as : 'h2';
@endphp

<div {{ $attributes->class(['oic-stitle', 'oic-stitle--inverse' => $inverse, 'oic-stitle--center' => $align === 'center']) }}>
    @if (! is_null($number) && $number !== '')
        <span class="oic-stitle__num" aria-hidden="true">{{ $number }}</span>
    @endif
    @if ($eyebrow)
        <p class="oic-stitle__eyebrow eyebrow">{{ $eyebrow }}</p>
    @endif
    <{{ $tag }} class="oic-stitle__title"><strong class="h2">{{ $strong }}</strong>@if ($light)<span class="h2-light"> {{ $light }}</span>@endif</{{ $tag }}>
    <span class="oic-stitle__rule" aria-hidden="true"></span>
    @if ($slot->isNotEmpty())
        <p class="oic-stitle__lead lead">{{ $slot }}</p>
    @endif
</div>
