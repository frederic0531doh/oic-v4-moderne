{{--
    OIC.StatTile — chiffre clé. Props : value, unit, label, trend, trendTone (up · down), inverse.
    Seulement des chiffres sourcés et datés.
--}}
@props(['value', 'unit' => null, 'label', 'trend' => null, 'trendTone' => 'up', 'inverse' => false])

<div {{ $attributes->class(['oic-stat', 'oic-stat--inverse' => $inverse]) }}>
    <p class="oic-stat__value stat">{{ $value }}@if ($unit)<span class="oic-stat__unit"> {{ $unit }}</span>@endif</p>
    <p class="oic-stat__label small">{{ $label }}</p>
    @if ($trend)
        <p @class(['oic-stat__trend', 'caption', 'is-down' => $trendTone === 'down'])><x-oic.icon name="trending-up" :size="14" />{{ $trend }}</p>
    @endif
</div>
