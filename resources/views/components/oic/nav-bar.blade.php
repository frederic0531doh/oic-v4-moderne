{{--
    OIC.NavBar — méga-menu du design system (variante « mega »), d'après components/bundle.js.
    Le site moderne utilise <x-oic.header> (bloc v-moderne de Header.dc.html) ; ce composant reste disponible
    pour la page de démonstration et d'éventuels usages internes.
    Props : logoSrc, items = [['label', 'href', 'active', 'title', 'description', 'children' => [['label', 'href', 'description', 'external']], 'featured' => [...]]],
            lang ('FR' | 'EN'), homeHref, defaultOpen (index ouvert au chargement), cta (['label', 'href', 'external']).
    L'ouverture des panneaux et du menu mobile nécessite Alpine.js.
--}}
@props(['logoSrc' => null, 'items' => [], 'lang' => null, 'homeHref' => '#', 'defaultOpen' => null, 'cta' => null])

<header {{ $attributes->class(['oic-mh']) }} x-data="{ open: {{ is_null($defaultOpen) ? -1 : (int) $defaultOpen }}, mobile: false }" @keydown.escape="open = -1">
    <div class="oic-mh__inner">
        <a class="oic-mh__logo" href="{{ $homeHref }}">
            @if ($logoSrc)
                <img src="{{ $logoSrc }}" alt="{{ __('Office Ivoirien des Chargeurs — accueil') }}">
            @else
                <span class="h3">OIC</span>
            @endif
        </a>
        <nav class="oic-mh__nav" :class="{ 'is-open': mobile }" aria-label="{{ __('Menu principal') }}">
            <ul class="oic-mh__list">
                @foreach ($items as $i => $item)
                    @php
                        $children = $item['children'] ?? [];
                        $isDefault = ! is_null($defaultOpen) && (int) $defaultOpen === $i;
                    @endphp
                    <li @class(['oic-mh__item', 'is-active' => ! empty($item['active']), 'is-open' => $isDefault])
                        @if ($children) :class="{ 'is-open': open === {{ $i }} }" @mouseenter="open = {{ $i }}" @mouseleave="open = -1" @endif>
                        @if ($children)
                            <button type="button" class="oic-mh__link nav" aria-expanded="{{ $isDefault ? 'true' : 'false' }}" :aria-expanded="open === {{ $i }} ? 'true' : 'false'" @click="open = open === {{ $i }} ? -1 : {{ $i }}">{{ $item['label'] }}<x-oic.icon name="chevron-down" :size="16" /></button>
                            <div class="oic-mh__panel" x-show="open === {{ $i }}" @if (! $isDefault) style="display: none" @endif>
                                <div @class(['oic-mh__panel-inner', 'has-feat' => ! empty($item['featured'])])>
                                    <div class="oic-mh__intro">
                                        <p class="oic-mh__kicker eyebrow">{{ $item['label'] }}</p>
                                        <p class="oic-mh__title h3">{{ $item['title'] ?? $item['label'] }}</p>
                                        @if (! empty($item['description']))
                                            <p class="oic-mh__desc small">{{ $item['description'] }}</p>
                                        @endif
                                    </div>
                                    <ul class="oic-mh__grid">
                                        @foreach ($children as $child)
                                            <li>
                                                <a class="oic-mh__sub" href="{{ $child['href'] ?? '#' }}" @if (! empty($child['external'])) target="_blank" rel="noopener" @endif>
                                                    <span class="oic-mh__sub-label body-strong">{{ $child['label'] }}@if (! empty($child['external']))<x-oic.icon name="external-link" :size="14" /><span class="oic-sr"> {{ __('oic.common.new_tab') }}</span>@endif</span>
                                                    @if (! empty($child['description']))
                                                        <span class="oic-mh__sub-desc small">{{ $child['description'] }}</span>
                                                    @endif
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                    @if (! empty($item['featured']))
                                        @php
                                            $featured = $item['featured'];
                                        @endphp
                                        <div class="oic-mh__feat">
                                            @if (! empty($featured['eyebrow']))
                                                <p class="oic-mh__feat-eyebrow eyebrow">{{ $featured['eyebrow'] }}</p>
                                            @endif
                                            <p class="oic-mh__feat-title h4">{{ $featured['title'] }}</p>
                                            @if (! empty($featured['text']))
                                                <p class="oic-mh__feat-text small">{{ $featured['text'] }}</p>
                                            @endif
                                            @if (! empty($featured['cta']))
                                                <div><x-oic.button variant="accent" size="sm" :href="$featured['href'] ?? '#'" :external="! empty($featured['external'])">{{ $featured['cta'] }}</x-oic.button></div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <a class="oic-mh__link nav" href="{{ $item['href'] ?? '#' }}" @if (! empty($item['active'])) aria-current="page" @endif>{{ $item['label'] }}</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="oic-mh__tools">
            <button class="oic-mh__icon-btn" aria-label="{{ __('Rechercher') }}" type="button"><x-oic.icon name="search" :size="20" /></button>
            @if ($lang)
                <div class="oic-mh__lang caption" role="group" aria-label="{{ __('Langue') }}">
                    @foreach (['FR', 'EN'] as $code)
                        <a href="#" @if ($lang === $code) aria-current="true" @endif>{{ $code }}</a>
                    @endforeach
                </div>
            @endif
            @if ($cta)
                <x-oic.button variant="primary" size="sm" :href="$cta['href'] ?? '#'" :external="! empty($cta['external'])" class="oic-mh__cta">{{ $cta['label'] }}</x-oic.button>
            @endif
            <button class="oic-mh__burger oic-mh__icon-btn" aria-expanded="false" :aria-expanded="mobile ? 'true' : 'false'" aria-label="{{ __('Menu') }}" type="button" @click="mobile = ! mobile"><x-oic.icon name="menu" :size="22" /></button>
        </div>
    </div>
</header>
