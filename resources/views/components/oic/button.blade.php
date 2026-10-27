{{--
    OIC.Button — d'après components/bundle.js.
    Props : variant (primary · accent · secondary · ghost · inverse), size (sm · md · lg), icon, iconRight,
    href (rend un lien), external (nouvel onglet + icône lien externe), type (button · submit), disabled.
    Dans la version moderne, « accent » est orange à texte blanc (choix validé par l'OIC).
--}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'iconRight' => null,
    'href' => null,
    'external' => false,
    'type' => 'button',
    'disabled' => false,
])

@php
    $right = $iconRight ?: ($external ? 'external-link' : null);
    $classes = ['oic-btn', 'button', 'oic-btn--'.$variant, 'oic-btn--'.$size];
@endphp

@if ($href)
    <a href="{{ $href }}" @if ($external) target="_blank" rel="noopener" @endif @if ($disabled) aria-disabled="true" @endif {{ $attributes->class($classes) }}>
        @if ($icon)<x-oic.icon :name="$icon" :size="18" />@endif
        <span>{{ $slot }}</span>
        @if ($right)<x-oic.icon :name="$right" :size="18" />@endif
        @if ($external)<span class="oic-sr"> {{ __('oic.common.new_tab') }}</span>@endif
    </a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class($classes) }}>
        @if ($icon)<x-oic.icon :name="$icon" :size="18" />@endif
        <span>{{ $slot }}</span>
        @if ($right)<x-oic.icon :name="$right" :size="18" />@endif
    </button>
@endif
