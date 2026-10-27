{{--
    OIC.Notice — encadré d'information. Props : tone (info · attente · succes · danger), title. Slot : texte.
    « danger » est annoncé aux lecteurs d'écran (role="alert").
--}}
@props(['tone' => 'info', 'title' => null])

@php
    $iconName = match ($tone) {
        'info' => 'info',
        'succes' => 'check',
        default => 'alert',
    };
@endphp

<aside {{ $attributes->class(['oic-notice', 'oic-notice--'.$tone]) }} role="{{ $tone === 'danger' ? 'alert' : 'note' }}">
    <span class="oic-notice__icon"><x-oic.icon :name="$iconName" :size="22" /></span>
    <div class="oic-notice__body small">
        @if ($title)
            <p class="oic-notice__title body-strong">{{ $title }}</p>
        @endif
        {{ $slot }}
    </div>
</aside>
