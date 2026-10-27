{{--
    OIC.Badge — étiquette de statut. Props : tone (info · succes · attente · danger · neutre), icon (nom d'icône, ou false pour la retirer).
    Le statut se lit par le mot et l'icône, jamais par la couleur seule.
--}}
@props(['tone' => 'neutre', 'icon' => null])

@php
    $defaults = ['info' => 'info', 'succes' => 'check', 'attente' => 'clock', 'danger' => 'x', 'neutre' => null];
    $iconName = $icon === false ? null : ($icon ?: ($defaults[$tone] ?? null));
@endphp

<span {{ $attributes->class(['oic-badge', 'caption', 'oic-badge--'.$tone]) }}>@if ($iconName)<x-oic.icon :name="$iconName" :size="14" />@endif{{ $slot }}</span>
