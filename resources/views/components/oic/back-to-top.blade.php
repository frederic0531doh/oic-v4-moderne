{{--
    BackToTop — bouton flottant « Revenir en haut de la page » (repris de la v3, inclus par layouts/oic-moderne).
    Apparaît après 600 px de défilement (Alpine) ; défilement doux sauf si l'utilisateur réduit les animations.
    Activé au clavier, il place le focus sur le contenu principal (#contenu).
    Sans JavaScript, il reste masqué (x-cloak). Styles : .oic-top dans resources/css/oic/pages/commun.css.
--}}
<a href="#" {{ $attributes->class(['oic-top']) }}
    x-data="{ shown: false }"
    x-init="shown = window.scrollY > 600"
    x-on:scroll.window.throttle.100ms="shown = window.scrollY > 600"
    x-show="shown"
    x-cloak
    x-on:click.prevent="
        window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
        if ($event.detail === 0) { document.getElementById('contenu')?.focus({ preventScroll: true }) }
    "><x-oic.icon name="arrow-up" :size="22" /><span class="oic-sr">{{ __('oic.back_to_top') }}</span></a>
