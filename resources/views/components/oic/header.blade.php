{{--
    En-tête de la version moderne — bloc v-moderne de docs/oic/maquette/Header.dc.html.
    Prop « active » : libellé français complet de la rubrique, traduit comme le menu (« À propos », « Services »,
    « Données & Statistiques », « Ressources », « Contact & Support », « Accueil » ou « Aucun »).
    Menu : config('oic.menu'). Sans JavaScript, les sous-menus s'ouvrent au survol et au focus (CSS) ;
    les attributs Alpine (x-data…) ajoutent l'ouverture au toucher, aria-expanded et la fermeture
    par Échap / clic extérieur dès qu'Alpine.js est chargé.
--}}
@props(['active' => 'Accueil'])

@php
    $items = collect(config('oic.menu', []))->map(function (array $item) use ($active) {
        $children = collect($item['children'] ?? [])->map(fn (array $child) => [
            'label' => $child['label'],
            'description' => $child['description'] ?? null,
            'href' => route($child['route']),
            'current' => request()->routeIs($child['route'], 'en.'.$child['route']),
        ])->all();

        return [
            'label' => $item['short'] ?? $item['label'],
            'href' => $children ? $children[0]['href'] : route($item['route']),
            'children' => $children,
            // Libellés du menu traduits avec la configuration (Localization::translateConfig()) : « active » aussi.
            'on' => $item['label'] === __($active),
        ];
    });
    $contact = config('oic.contact');
@endphp

<header {{ $attributes->merge(['class' => 'hdm']) }} data-oic-sticky style="position: relative; z-index: 40; background: #061A33; color: #FFFFFF; font-family: Montserrat, sans-serif; border-bottom: 1px solid rgba(255,255,255,.1)">
    <div style="border-bottom: 1px solid rgba(255,255,255,.08)">
        <div style="max-width: 1240px; margin: 0 auto; padding: 8px 24px; display: flex; flex-wrap: wrap; gap: 8px 24px; justify-content: space-between; font-size: 13px; line-height: 20px; color: #BDC8DC">
            <span style="display: inline-flex; align-items: center; gap: 8px"><span aria-hidden="true" style="width: 8px; height: 8px; border-radius: 50%; background: #46A24B; box-shadow: 0 0 0 4px rgba(70,162,75,.25)"></span>{{ __('oic.header.online') }} · {{ $contact['phone'] }} · {{ $contact['email'] }}</span>
            <span style="display: flex; flex-wrap: wrap; gap: 8px 20px">
                <a href="{{ route('press') }}" style="color: #FFFFFF; text-decoration: none">{{ __('oic.header.press') }}</a>
                <a href="{{ route('careers') }}" style="color: #FFFFFF; text-decoration: none">{{ __('oic.header.careers') }}</a>
                <a href="{{ route('transparency') }}" style="color: #FFFFFF; text-decoration: none">{{ __('oic.header.transparency') }}</a>
            </span>
        </div>
    </div>

    <div style="max-width: 1240px; margin: 0 auto; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; gap: 24px">
        <a href="{{ route('home') }}" style="display: flex"><img src="{{ asset('images/oic/logos/oic-logo-blanc.svg') }}" alt="{{ __('oic.header.logo_alt') }}" style="height: 52px; width: auto; display: block"></a>

        <nav class="hdm-nav" aria-label="{{ __('oic.header.nav_label') }}" style="display: flex; gap: 28px; align-items: center">
            @foreach ($items as $item)
                @if ($item['children'])
                    <div class="hdm-item"
                         x-data="{ open: false, closed: false }"
                         :class="{ 'is-open': open, 'is-closed': closed }"
                         @pointerenter="if ($event.pointerType === 'mouse') { open = true; closed = false }"
                         @pointerleave="if ($event.pointerType === 'mouse') { open = false; closed = false }"
                         @focusin="if (! closed) open = true"
                         @focusout="if (! $el.contains($event.relatedTarget)) { open = false; closed = false }"
                         @keydown.escape.prevent="open = false; closed = true; $refs.link.focus()"
                         @click.outside="open = false">
                        <a x-ref="link" @class(['hdm-link', 'on' => $item['on']]) href="{{ $item['href'] }}" @if ($item['on']) aria-current="page" @endif aria-haspopup="true" :aria-expanded="open ? 'true' : 'false'"
                           @click="if (! open && $event.pointerType === 'touch') { $event.preventDefault(); open = true; closed = false }">{{ $item['label'] }}<svg class="hd-chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"></path></svg></a>
                        <div class="hdm-panel">
                            @foreach ($item['children'] as $child)
                                <a class="hdm-sub" href="{{ $child['href'] }}" @if ($child['current']) aria-current="page" @endif><span style="font-weight: 600; font-size: 15px">{{ $child['label'] }}</span><span style="font-size: 13px; color: #4A4C4E">{{ $child['description'] }}</span></a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="hdm-item">
                        <a @class(['hdm-link', 'on' => $item['on']]) href="{{ $item['href'] }}" @if ($item['on']) aria-current="page" @endif>{{ $item['label'] }}</a>
                    </div>
                @endif
            @endforeach
        </nav>

        <div style="display: flex; gap: 10px; align-items: center">
            <div class="hdm-tools" style="display: flex; gap: 10px; align-items: center">
                <x-oic.lang-switch />
                <a class="hdm-cta" href="{{ route('services.sysanev') }}">{{ __('oic.header.cta') }}<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
            </div>

            {{-- Ajout hors maquette : menu mobile (sous 1000 px), accordéon natif <details> --}}
            <details class="hdm-m" x-data @keydown.escape="$el.open = false; $el.querySelector('summary').focus()" @click.outside="$el.open = false">
                <summary class="hdm-burger"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>{{ __('oic.header.menu') }}</summary>
                <div class="hdm-mobile">
                    <nav aria-label="{{ __('oic.header.nav_label') }}">
                        <ul>
                            @foreach ($items as $item)
                                <li>
                                    @if ($item['children'])
                                        <details class="hdm-acc" @if ($item['on']) open @endif>
                                            <summary @class(['hdm-acc-btn', 'on' => $item['on']])>{{ $item['label'] }}<svg class="hd-chev" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"></path></svg></summary>
                                            <div class="hdm-acc-panel">
                                                @foreach ($item['children'] as $child)
                                                    <a class="hdm-sub" href="{{ $child['href'] }}" @if ($child['current']) aria-current="page" @endif><span style="font-weight: 600; font-size: 15px">{{ $child['label'] }}</span><span style="font-size: 13px; color: #4A4C4E">{{ $child['description'] }}</span></a>
                                                @endforeach
                                            </div>
                                        </details>
                                    @else
                                        <a @class(['hdm-acc-btn', 'on' => $item['on']]) href="{{ $item['href'] }}" @if ($item['on']) aria-current="page" @endif>{{ $item['label'] }}</a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                    <div class="hdm-mobile-tools">
                        <x-oic.lang-switch />
                        <a class="hdm-cta" href="{{ route('services.sysanev') }}">{{ __('oic.header.cta') }}<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
                    </div>
                </div>
            </details>
        </div>
    </div>
</header>
