{{--
    Video — lecteur vidéo aux couleurs de l'OIC (élément commun, hors bundle.js) : film institutionnel, code d'éthique…
    Props : src (chemin relatif à public/), title (nom accessible et légende), duration,
    poster (chemin relatif à public/ ; à défaut, la vidéo affiche une image tirée de sa première seconde),
    captions (fichier .vtt relatif à public/, piste de sous-titres français).
    Aucune lecture automatique ; seules les métadonnées sont chargées avant la lecture.

    Commandes personnalisées (resources/js/oic-video.js, styles .oic-video__* de resources/css/oic/pages/video.css) :
    grand bouton de lecture, lecture/pause, barre de progression, temps, son, sous-titres, plein écran.
    Clavier : Espace ou K (lecture/pause), ← → (±5 s), M (son), F (plein écran).
    Sans JavaScript, les commandes natives du navigateur restent affichées.
    Icônes : tracés Lucide (licence ISC), propres au lecteur.
--}}
@props([
    'src',
    'title',
    'duration' => null,
    'poster' => null,
    'captions' => null,
])
@php
    $videoUrl = asset($src);
    $icon = fn (string $paths, int $size = 20, bool $filled = false): string => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="'.($filled ? 'currentColor' : 'none').'" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="oic-icon">'.$paths.'</svg>';
    $speaker = '<path d="M11 4.702a.705.705 0 0 0-1.203-.498L6.413 7.587A1.4 1.4 0 0 1 5.416 8H3a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h2.416a1.4 1.4 0 0 1 .997.413l3.383 3.384A.705.705 0 0 0 11 19.298z"></path>';
    $icons = [
        'play' => '<polygon points="6 3 20 12 6 21 6 3"></polygon>',
        'pause' => '<rect x="14" y="4" width="4" height="16" rx="1"></rect><rect x="6" y="4" width="4" height="16" rx="1"></rect>',
        'volume' => $speaker.'<path d="M16 9a5 5 0 0 1 0 6"></path><path d="M19.364 18.364a9 9 0 0 0 0-12.728"></path>',
        'muted' => $speaker.'<line x1="22" x2="16" y1="9" y2="15"></line><line x1="16" x2="22" y1="9" y2="15"></line>',
        'captions' => '<rect width="18" height="14" x="3" y="5" rx="2" ry="2"></rect><path d="M7 15h4M15 15h2M7 11h2M13 11h4"></path>',
        'maximize' => '<path d="M8 3H5a2 2 0 0 0-2 2v3"></path><path d="M21 8V5a2 2 0 0 0-2-2h-3"></path><path d="M3 16v3a2 2 0 0 0 2 2h3"></path><path d="M16 21h3a2 2 0 0 0 2-2v-3"></path>',
        'minimize' => '<path d="M8 3v3a2 2 0 0 1-2 2H3"></path><path d="M21 8h-3a2 2 0 0 1-2-2V3"></path><path d="M3 16h3a2 2 0 0 1 2 2v3"></path><path d="M16 21v-3a2 2 0 0 1 2-2h3"></path>',
    ];
@endphp
<figure {{ $attributes->class(['oic-video']) }} x-data="oicVideo" x-on:keydown="shortcut($event)">
    <div class="oic-video__frame" x-ref="frame"
        x-bind:class="{ 'is-ready': ready, 'is-playing': playing, 'is-idle': idle }"
        x-on:mousemove="wake()" x-on:touchstart.passive="wake()">
        <video class="oic-video__player" controls playsinline preload="metadata" aria-label="{{ $title }}" @if ($poster) poster="{{ asset($poster) }}" @endif
            x-ref="video" x-on:click="toggle()" x-on:dblclick="fullscreen()">
            <source src="{{ $videoUrl }}{{ $poster ? '' : '#t=0.5' }}" type="video/mp4">
            @if ($captions)
                <track kind="captions" src="{{ asset($captions) }}" srclang="fr" label="Français" default>
            @endif
            <a href="{{ $videoUrl }}">{{ $title }} (MP4)</a>
        </video>

        <button type="button" class="oic-video__big-play" x-cloak x-show="ready && ! playing" x-on:click="toggle()" aria-label="{{ __('Lire la vidéo : :title', ['title' => $title]) }}">{!! $icon($icons['play'], 32, true) !!}</button>

        <div class="oic-video__bar" x-cloak x-show="ready" role="group" aria-label="{{ __('Commandes de la vidéo') }}">
            <button type="button" class="oic-video__btn oic-video__btn--main" x-on:click="toggle()" x-bind:aria-label="playing ? @js(__('Pause')) : @js(__('Lecture'))">
                <span x-show="! playing">{!! $icon($icons['play'], 18, true) !!}</span>
                <span x-show="playing" x-cloak>{!! $icon($icons['pause'], 18, true) !!}</span>
            </button>
            <input type="range" class="oic-video__progress" min="0" max="1000" step="1" value="0" aria-label="{{ __('Position dans la vidéo') }}"
                x-bind:value="progress" x-bind:style="'--oic-video-progress: ' + (progress / 10) + '%'"
                x-bind:aria-valuetext="format(current) + @js(' '.__('sur').' ') + format(total)"
                x-on:input="seek($event.target.value)">
            <span class="caption oic-video__time"><span x-text="format(current)">0:00</span> / <span x-text="format(total)">0:00</span></span>
            <button type="button" class="oic-video__btn" x-on:click="toggleMute()" x-bind:aria-label="muted ? @js(__('Activer le son')) : @js(__('Couper le son'))">
                <span x-show="! muted">{!! $icon($icons['volume']) !!}</span>
                <span x-show="muted" x-cloak>{!! $icon($icons['muted']) !!}</span>
            </button>
            @if ($captions)
                <button type="button" class="oic-video__btn" x-on:click="toggleCaptions()" x-bind:aria-pressed="captionsOn ? 'true' : 'false'" aria-label="{{ __('Sous-titres') }}">{!! $icon($icons['captions']) !!}</button>
            @endif
            <button type="button" class="oic-video__btn" x-on:click="fullscreen()" x-bind:aria-label="isFullscreen ? @js(__('Quitter le plein écran')) : @js(__('Plein écran'))">
                <span x-show="! isFullscreen">{!! $icon($icons['maximize']) !!}</span>
                <span x-show="isFullscreen" x-cloak>{!! $icon($icons['minimize']) !!}</span>
            </button>
        </div>
    </div>
    <figcaption class="caption oic-video__caption">{{ $title }}@if ($duration) · {{ $duration }}@endif</figcaption>
</figure>
