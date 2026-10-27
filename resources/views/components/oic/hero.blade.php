{{--
    OIC.Hero — slider du design system (l'accueil moderne a son propre bandeau plein écran, voir AccueilModerne.dc.html).
    Props : title, subtitle, eyebrow, image (URL de la photo), patternSrc (motif si pas de photo), slides, current.
    Slot ou slot nommé « actions » : boutons. Avec Alpine.js, les puces changent de diapositive et émettent
    l'événement « oic-hero-select » (detail = index) pour que la page change elle-même image et titre.
--}}
@props(['title', 'subtitle' => null, 'eyebrow' => null, 'image' => null, 'patternSrc' => null, 'slides' => 1, 'current' => 0, 'actions' => null])

<section {{ $attributes->class(['oic-hero']) }} @if ($image) style="background-image: url('{{ $image }}')" @endif @if ($slides > 1) x-data="{ cur: {{ (int) $current }} }" @endif>
    @if (! $image && $patternSrc)
        <img class="oic-hero__pattern" src="{{ $patternSrc }}" alt="">
    @endif
    <div class="oic-hero__content">
        @if ($eyebrow)
            <p class="oic-hero__eyebrow eyebrow"><span>{{ $eyebrow }}</span></p>
        @endif
        <h1 class="oic-hero__title display"><span>{{ $title }}</span></h1>
        @if ($subtitle)
            <p class="oic-hero__sub lead"><span>{{ $subtitle }}</span></p>
        @endif
        @if (($actions && $actions->isNotEmpty()) || $slot->isNotEmpty())
            <div class="oic-hero__actions">{{ $actions }}{{ $slot }}</div>
        @endif
    </div>
    @if ($slides > 1)
        <div class="oic-hero__dots" role="tablist" aria-label="{{ __('Diapositives') }}">
            @for ($i = 0; $i < $slides; $i++)
                <button type="button" role="tab" aria-label="{{ __('oic.a11y.slide', ['number' => $i + 1]) }}"
                        @class(['oic-hero__dot', 'is-active' => $i === (int) $current]) aria-selected="{{ $i === (int) $current ? 'true' : 'false' }}"
                        :class="{ 'is-active': cur === {{ $i }} }" :aria-selected="cur === {{ $i }} ? 'true' : 'false'"
                        @click="cur = {{ $i }}; $dispatch('oic-hero-select', {{ $i }})"></button>
            @endfor
        </div>
    @endif
</section>
