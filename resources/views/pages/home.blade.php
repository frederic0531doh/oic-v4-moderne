{{--
    Accueil — version moderne. Source : docs/oic/maquette/AccueilModerne.dc.html.
    Styles : resources/css/oic/pages/accueil.css. Contenus : config/oic-content.php (« home ») et
    diapositives de l'administration (HomeSlide), via HomeController.

    Sans JavaScript, la page est complète : première diapositive affichée, sous-menus au survol / focus (CSS),
    menu mobile en <details>, compteurs à leur valeur finale. Les comportements (diaporama, onglets du suivi,
    compteurs, sous-menus au toucher) s'activent dès qu'Alpine.js est chargé (composants déclarés plus bas).
--}}
@extends('layouts.oic-moderne')

@section('hide_header', true)
@section('title', __('Accueil'))
@section('description', __('Office Ivoirien des Chargeurs : le catalyseur d’une logistique nationale moderne et durable,
    au service des chargeurs et de la compétitivité de la Côte d’Ivoire.'))

    @php
        $arrow =
            '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>';
        $contact = config('oic.contact');
        $slideCount = str_pad((string) count($slides), 2, '0', STR_PAD_LEFT);
    @endphp

@section('content')
    <div class="mx" style="font-family: Montserrat, sans-serif; color: #1F2A37; background: #FFFFFF; overflow-x: hidden">

        {{-- ===== HERO ===== --}}
        <header class="mx-hero" x-data="oicHomeHero({{ count($slides) }})"
            style="position: relative; min-height: 800px; background: #061A33; color: #FFFFFF; overflow: hidden; isolation: isolate">
            @foreach ($slides as $k => $s)
                <img @class(['mx-hero-img', 'on' => $k === 0]) :class="{ on: slide === {{ $k }} }" src="{{ $s['image'] }}"
                    alt="" @if ($k > 0) loading="lazy" @endif>
            @endforeach
            <div aria-hidden="true"
                style="position: absolute; inset: 0; background: linear-gradient(100deg, rgba(6,26,51,.94) 0%, rgba(6,26,51,.78) 42%, rgba(6,26,51,.25) 100%), linear-gradient(to top, rgba(6,26,51,.9), rgba(6,26,51,0) 40%)">
            </div>
            <svg aria-hidden="true" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMid slice"
                style="position: absolute; inset: 0; width: 100%; height: 100%; opacity: .55">
                <path class="mx-route" d="M-40 640 C 300 560, 520 700, 820 560 S 1260 380, 1500 420" fill="none"
                    stroke="#F27E2F" stroke-width="2"></path>
                <path class="mx-route slow" d="M-40 720 C 380 660, 640 760, 980 640 S 1300 560, 1500 600" fill="none"
                    stroke="#BDC8DC" stroke-width="1.5"></path>
                <path class="mx-route" d="M600 820 C 700 600, 900 480, 1180 300 S 1400 120, 1520 60" fill="none"
                    stroke="#46A24B" stroke-width="1.5"></path>
                <circle cx="820" cy="560" r="5" fill="#F27E2F"></circle>
                <circle class="mx-ring" cx="820" cy="560" r="10" fill="none" stroke="#F27E2F"
                    stroke-width="2"></circle>
                <circle cx="1180" cy="300" r="5" fill="#46A24B"></circle>
                <circle class="mx-ring" cx="1180" cy="300" r="10" fill="none" stroke="#46A24B"
                    stroke-width="2"></circle>
            </svg>

            {{-- Navigation flottante --}}
            <nav class="mx-nav" data-oic-sticky aria-label="{{ __('oic.header.nav_label') }}"
                style="position: relative; z-index: 3; padding: 20px 24px 0">
                <div class="mx-glass"
                    style="max-width: 1240px; margin: 0 auto; min-height: 76px; padding: 10px 12px 10px 24px; border-radius: 22px; display: flex; align-items: center; justify-content: space-between; gap: 24px">
                    <a href="{{ route('home') }}" style="display: flex; align-items: center"><img
                            src="{{ asset('images/oic/logos/oic-logo-blanc.svg') }}" alt="{{ __('oic.header.logo_alt') }}"
                            style="height: 48px; width: auto; display: block"></a>
                    <div class="mx-navlinks" style="display: flex; gap: 26px; align-items: center">
                        @foreach ($menu as $it)
                            @if ($it['children'])
                                <div class="mx-item" x-data="{ open: false, closed: false }"
                                    :class="{ 'is-open': open, 'is-closed': closed }"
                                    @pointerenter="if ($event.pointerType === 'mouse') { open = true; closed = false }"
                                    @pointerleave="if ($event.pointerType === 'mouse') { open = false; closed = false }"
                                    @focusin="if (! closed) open = true"
                                    @focusout="if (! $el.contains($event.relatedTarget)) { open = false; closed = false }"
                                    @keydown.escape.prevent="open = false; closed = true; $refs.link.focus()"
                                    @click.outside="open = false">
                                    <a x-ref="link" @class(['mx-link', 'on' => $it['on']]) href="{{ $it['href'] }}"
                                        aria-haspopup="true" :aria-expanded="open ? 'true' : 'false'"
                                        @click="if (! open && $event.pointerType === 'touch') { $event.preventDefault(); open = true; closed = false }">{{ $it['label'] }}<svg
                                            class="mx-chev" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M6 9l6 6 6-6"></path>
                                        </svg></a>
                                    <div class="mx-panel">
                                        <span
                                            style="grid-column: 1 / -1; padding: 4px 14px 8px; font-family: 'Barlow Condensed', sans-serif; font-weight: 600; font-size: 13px; letter-spacing: .16em; text-transform: uppercase; color: #B4500E">{{ $it['label'] }}</span>
                                        @foreach ($it['children'] as $c)
                                            <a class="mx-sub" href="{{ $c['href'] }}"><span
                                                    style="font-weight: 600; font-size: 15px">{{ $c['label'] }}</span><span
                                                    style="font-size: 13px; color: #4A4C4E">{{ $c['description'] }}</span></a>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="mx-item">
                                    <a @class(['mx-link', 'on' => $it['on']]) href="{{ $it['href'] }}"
                                        @if ($it['on']) aria-current="page" @endif>{{ $it['label'] }}</a>
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <div style="display: flex; gap: 10px; align-items: center">
                        <div class="hdm-tools" style="display: flex; gap: 10px; align-items: center">
                            <x-oic.lang-switch />
                            <a href="{{ route('services.sysanev') }}"
                                class="mx-btn mx-btn--accent">{{ __('oic.header.cta') }}
                                {!! $arrow !!}</a>
                        </div>

                        {{-- Ajout hors maquette : menu en accordéon sous 900 px (classes .hdm-* de commun.css, comme l'en-tête commun) --}}
                        <details class="hdm-m" x-data
                            @keydown.escape="$el.open = false; $el.querySelector('summary').focus()"
                            @click.outside="$el.open = false">
                            <summary class="hdm-burger"><svg width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>{{ __('oic.header.menu') }}</summary>
                            <div class="hdm-mobile">
                                <ul>
                                    @foreach ($menu as $it)
                                        <li>
                                            @if ($it['children'])
                                                <details class="hdm-acc">
                                                    <summary class="hdm-acc-btn">{{ $it['label'] }}<svg class="hd-chev"
                                                            width="16" height="16" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-width="2.5"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            aria-hidden="true">
                                                            <path d="M6 9l6 6 6-6"></path>
                                                        </svg></summary>
                                                    <div class="hdm-acc-panel">
                                                        @foreach ($it['children'] as $c)
                                                            <a class="hdm-sub" href="{{ $c['href'] }}"><span
                                                                    style="font-weight: 600; font-size: 15px">{{ $c['label'] }}</span><span
                                                                    style="font-size: 13px; color: #4A4C4E">{{ $c['description'] }}</span></a>
                                                        @endforeach
                                                    </div>
                                                </details>
                                            @else
                                                <a @class(['hdm-acc-btn', 'on' => $it['on']]) href="{{ $it['href'] }}"
                                                    @if ($it['on']) aria-current="page" @endif>{{ $it['label'] }}</a>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="hdm-mobile-tools">
                                    <x-oic.lang-switch />
                                    <a class="hdm-cta"
                                        href="{{ route('services.sysanev') }}">{{ __('oic.header.cta') }}<svg
                                            width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14M13 6l6 6-6 6"></path>
                                        </svg></a>
                                </div>
                            </div>
                        </details>
                    </div>
                </div>
            </nav>

            <div class="mx-wrap"
                style="position: relative; z-index: 2; padding-top: 96px; padding-bottom: 72px; display: flex; flex-wrap: wrap; gap: 48px; align-items: center; justify-content: space-between">
                <div style="flex: 1 1 560px; min-width: 0; max-width: 700px">
                    <div style="position: relative; display: grid; min-height: 380px">
                        @foreach ($slides as $k => $s)
                            <div @class(['mx-htxt', 'on' => $k === 0]) :class="{ on: slide === {{ $k }} }"
                                aria-hidden="{{ $k === 0 ? 'false' : 'true' }}"
                                :aria-hidden="slide === {{ $k }} ? 'false' : 'true'"
                                @if ($k > 0) inert @endif :inert="slide !== {{ $k }}">
                                <div
                                    style="display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px 8px 12px; border-radius: 999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2)">
                                    <span class="mx-pulse"></span><span class="mx-eyebrow"
                                        style="color: #FFFFFF; font-size: 14px">{{ $s['eyebrow'] }}</span>
                                </div>
                                <h1 class="mx-h1"
                                    style="margin: 24px 0 0; font-family: Jost, sans-serif; font-weight: 700; font-size: 64px; line-height: 68px; letter-spacing: -0.02em; color: #FFFFFF">
                                    {{ $s['title'] }}</h1>
                                <p
                                    style="margin: 20px 0 0; font-size: 20px; line-height: 30px; color: #D5DEEA; max-width: 56ch">
                                    {{ $s['subtitle'] }}</p>
                                <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 32px">
                                    <a href="{{ $s['href'] }}" class="mx-btn mx-btn--accent"
                                        @if ($s['new_tab']) target="_blank" rel="noopener" @endif>{{ $s['cta'] }}
                                        @if ($s['new_tab'])<span class="oic-sr">{{ __('oic.common.new_tab') }}</span>@endif
                                        {!! $arrow !!}</a>
                                    <a href="{{ route('about.missions') }}"
                                        class="mx-btn mx-btn--glass">{{ __('Découvrir l\'OIC') }}</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div style="display: flex; gap: 10px; align-items: center; margin-top: 40px; max-width: 420px">
                        @foreach ($slides as $k => $s)
                            <button type="button" @class(['mx-bar', 'on' => $k === 0])
                                :class="{ on: slide === {{ $k }}, done: {{ $k }} < slide }"
                                @click="pick({{ $k }})"
                                aria-label="{{ __('oic.a11y.slide', ['number' => $k + 1]) }} : {{ $s['eyebrow'] }}"
                                aria-current="{{ $k === 0 ? 'true' : 'false' }}"
                                :aria-current="slide === {{ $k }} ? 'true' : 'false'"><span
                                    @animationend="if (slide === {{ $k }}) next()"></span></button>
                        @endforeach
                        <span
                            style="font-family: 'Barlow Condensed', sans-serif; font-weight: 600; font-size: 16px; color: #BDC8DC; margin-left: 8px; min-width: 44px"><span
                                x-text="String(slide + 1).padStart(2, '0')">01</span> / {{ $slideCount }}</span>
                    </div>
                </div>
                {{-- Affiche d'un avis officiel : doublon visuel du bouton, donc hors navigation clavier et lecteurs d'écran. --}}
                @foreach ($slides as $k => $s)
                    @if ($s['poster'])
                        <a href="{{ $s['href'] }}" @if ($s['new_tab']) target="_blank" rel="noopener" @endif tabindex="-1" aria-hidden="true"
                            @class(['mx-notice', 'on' => $k === 0]) :class="{ on: slide === {{ $k }} }"><img
                                src="{{ $s['poster'] }}" alt=""></a>
                    @endif
                @endforeach
            </div>
        </header>

        {{-- ===== EN MÉMOIRE ===== --}}
        <a href="{{ route('news.tribute') }}"
            style="display: block; background: #0D1B2E; color: #FFFFFF; text-decoration: none; border-top: 1px solid rgba(255,255,255,.12)">
            <span class="mx-wrap"
                style="display: flex; flex-wrap: wrap; gap: 14px 24px; align-items: center; justify-content: space-between; padding-top: 14px; padding-bottom: 14px">
                <span style="display: flex; align-items: center; gap: 14px">
                    <img src="{{ asset('images/oic/photos/dg-portrait.jpg') }}" alt=""
                        style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; object-position: center top; border: 2px solid rgba(255,255,255,.4)">
                    <span
                        style="font-size: 15px; line-height: 22px"><strong>{{ __('En mémoire de M. Issoufou SIDIBÉ') }}</strong>{{ __(', Directeur Général de l\'OIC (1964 – 2026) · « À jamais dans nos cœurs »') }}</span>
                </span>
                <span
                    style="display: inline-flex; align-items: center; gap: 8px; font-weight: 600; font-size: 14px; color: #FFA765">{{ __('Voir l\'hommage') }}
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"></path>
                    </svg></span>
            </span>
        </a>

        {{-- ===== BANDEAU DÉFILANT ===== --}}
        <div role="group" aria-label="{{ __('Domaines d\'intervention') }}"
            style="background: #065495; color: #FFFFFF; overflow: hidden; border-top: 1px solid rgba(255,255,255,.12)">
            <div class="mx-ticker">
                @foreach ([false, true] as $copy)
                    @foreach ($ticker as $k)
                        <span @if ($copy) aria-hidden="true" @endif
                            style="display: inline-flex; align-items: center; gap: 18px; padding: 18px 28px; font-family: 'Barlow Condensed', sans-serif; font-weight: 600; font-size: 20px; letter-spacing: .08em; text-transform: uppercase; white-space: nowrap">{{ $k }}<span
                                aria-hidden="true"
                                style="width: 8px; height: 8px; border-radius: 2px; background: #F27E2F; transform: rotate(45deg)"></span></span>
                    @endforeach
                @endforeach
            </div>
        </div>

        {{-- ===== SERVICES (BENTO) ===== --}}
        <section style="padding: 112px 0 96px; background: #F5F8FC">
            <div class="mx-wrap">
                <div class="rv"
                    style="display: flex; flex-wrap: wrap; gap: 24px; justify-content: space-between; align-items: flex-end; margin-bottom: 48px">
                    <div style="max-width: 680px">
                        <span class="mx-eyebrow" style="color: #B4500E">{{ __('01 — Services en ligne') }}</span>
                        <h2
                            style="margin: 12px 0 0; font-family: Jost, sans-serif; font-weight: 700; font-size: 48px; line-height: 54px; letter-spacing: -0.02em; color: #061A33">
                            {{ __('Toute votre chaîne logistique,') }} <span
                                style="color: #065495">{{ __('digitalisée.') }}</span></h2>
                        <p style="margin: 16px 0 0; font-size: 18px; line-height: 28px; color: #4A4C4E">
                            {{ __('Des plateformes numériques disponibles 24h/7 pour les chargeurs, importateurs, exportateurs, transitaires et transporteurs.') }}
                        </p>
                    </div>
                    <a href="{{ route('services.portal') }}" class="mx-btn mx-btn--line">{{ __('Portail Chargeurs') }}
                        {!! $arrow !!}</a>
                </div>

                <div class="mx-bento" style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px">
                    {{-- SYSANEV --}}
                    <a href="{{ route('services.sysanev') }}" class="mx-card rv"
                        style="grid-column: span 2; grid-row: span 2; background: #061A33; border-color: #061A33; color: #FFFFFF; padding: 36px">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px">
                            <span
                                style="display: inline-flex; padding: 6px 14px; border-radius: 999px; background: #F27E2F; color: #FFFFFF; font-weight: 700; font-size: 13px">{{ __('Nouveau · depuis le 19 mai 2026') }}</span>
                            <span class="mx-eyebrow" style="color: #BDC8DC">{{ __('SYSANEV') }}</span>
                        </div>
                        <span
                            style="font-family: Jost, sans-serif; font-weight: 700; font-size: 36px; line-height: 42px; color: #FFFFFF">{{ __('Anticipez et maîtrisez le coût de vos importations') }}</span>
                        <span
                            style="font-size: 16px; line-height: 25px; color: #BDC8DC">{{ __('Système d\'Analyse et d\'Évaluation des Opérations d\'Importation : prévision, évaluation des risques douaniers, simulation du coût total.') }}</span>
                        <div class="mx-glass" style="border-radius: 18px; padding: 20px; margin-top: 8px">
                            <div
                                style="display: flex; justify-content: space-between; font-size: 13px; color: #BDC8DC; margin-bottom: 14px">
                                <span>{{ __('Coût total d\'importation') }}</span><span>{{ __('Aperçu illustratif') }}</span>
                            </div>
                            <div class="mx-chart" aria-hidden="true"
                                style="display: flex; align-items: flex-end; gap: 10px; height: 130px">
                                <i style="height: 42%; animation-delay: .05s"></i><i
                                    style="height: 58%; animation-delay: .12s"></i><i
                                    style="height: 50%; animation-delay: .19s"></i><i
                                    style="height: 72%; animation-delay: .26s"></i><i
                                    style="height: 64%; animation-delay: .33s"></i><i class="hi"
                                    style="height: 88%; animation-delay: .4s"></i><i
                                    style="height: 70%; animation-delay: .47s"></i><i
                                    style="height: 80%; animation-delay: .54s"></i>
                            </div>
                        </div>
                        <span class="mx-go" style="color: #F27E2F">{{ __('Découvrir SYSANEV') }}
                            {!! $arrow !!}</span>
                    </a>

                    @foreach ($services as $sv)
                        <a href="{{ $sv['href'] }}" class="mx-card rv" style="grid-column: {{ $sv['span'] }}">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start">
                                <span class="mx-ico">
                                    @switch($sv['icon'])
                                        @case('doc')
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path>
                                                <path d="M14 3v5h5M9 13h6M9 17h4"></path>
                                            </svg>
                                        @break

                                        @case('ship')
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 10.189V14"></path>
                                                <path d="M12 2v3"></path>
                                                <path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"></path>
                                                <path
                                                    d="M19.38 20A11.6 11.6 0 0 0 21 14l-8.188-3.639a2 2 0 0 0-1.624 0L3 14a11.6 11.6 0 0 0 2.81 7.76">
                                                </path>
                                                <path
                                                    d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1s1.2 1 2.5 1c2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1">
                                                </path>
                                            </svg>
                                        @break

                                        @case('truck')
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"></path>
                                                <circle cx="7" cy="18" r="2"></circle>
                                                <circle cx="17" cy="18" r="2"></circle>
                                            </svg>
                                        @break

                                        @case('link')
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="6" cy="12" r="3"></circle>
                                                <circle cx="18" cy="6" r="3"></circle>
                                                <circle cx="18" cy="18" r="3"></circle>
                                                <path d="M8.6 10.6l6.8-3.2M8.6 13.4l6.8 3.2"></path>
                                            </svg>
                                        @break

                                        @case('cap')
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2 9l10-5 10 5-10 5z"></path>
                                                <path d="M6 11v5c3 2.5 9 2.5 12 0v-5"></path>
                                            </svg>
                                        @break

                                        @case('help')
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 13a8 8 0 0 1 16 0"></path>
                                                <rect x="2" y="13" width="5" height="7" rx="2"></rect>
                                                <rect x="17" y="13" width="5" height="7" rx="2"></rect>
                                            </svg>
                                        @break
                                    @endswitch
                                </span>
                                <span
                                    style="font-family: 'Barlow Condensed', sans-serif; font-weight: 800; font-size: 22px; letter-spacing: .06em; color: #BDC8DC">{{ $sv['sigle'] }}</span>
                            </div>
                            <span
                                style="font-family: Jost, sans-serif; font-weight: 600; font-size: 22px; line-height: 28px; color: #061A33">{{ $sv['title'] }}</span>
                            <span style="font-size: 15px; line-height: 23px; color: #4A4C4E">{{ $sv['text'] }}</span>
                            <span class="mx-go">{{ $sv['cta'] }} {!! $arrow !!}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== RÉSEAU ===== --}}
        <section style="padding: 112px 0; background: #061A33; color: #FFFFFF; position: relative; overflow: hidden">
            <img src="{{ asset('images/oic/motifs/motif-transports-blanc.svg') }}" alt=""
                style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .05">
            <div class="mx-wrap"
                style="position: relative; display: flex; flex-wrap: wrap; gap: 64px; align-items: center">
                <div class="rv" style="flex: 1 1 440px; min-width: 0">
                    <span class="mx-eyebrow" style="color: #F27E2F">{{ __('02 — Notre réseau') }}</span>
                    <h2
                        style="margin: 12px 0 0; font-family: Jost, sans-serif; font-weight: 700; font-size: 48px; line-height: 54px; letter-spacing: -0.02em">
                        {{ __('Aux côtés des chargeurs, sur tout le territoire.') }}</h2>
                    <p style="margin: 18px 0 0; font-size: 18px; line-height: 28px; color: #BDC8DC; max-width: 52ch">
                        {{ __('Route, rail et mer : l\'OIC accompagne les chargeurs du port jusqu\'aux frontières, depuis Abidjan et ses implantations régionales.') }}
                    </p>
                    <div x-data="oicHomeCounters"
                        style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-top: 40px">
                        <div class="mx-glass" style="border-radius: 20px; padding: 22px">
                            <span
                                style="display: block; font-family: 'Barlow Condensed', sans-serif; font-weight: 800; font-size: 60px; line-height: 60px"
                                x-text="value({{ $network['headquarters'] }})">{{ $network['headquarters'] }}</span>
                            <span
                                style="display: block; margin-top: 8px; font-size: 15px; color: #BDC8DC">{{ __('siège à Abidjan') }}</span>
                        </div>
                        <div class="mx-glass" style="border-radius: 20px; padding: 22px">
                            <span
                                style="display: block; font-family: 'Barlow Condensed', sans-serif; font-weight: 800; font-size: 60px; line-height: 60px; color: #7FD483"
                                x-text="value({{ $network['delegations'] }})">{{ $network['delegations'] }}</span>
                            <span
                                style="display: block; margin-top: 8px; font-size: 15px; color: #BDC8DC">{{ __('délégations régionales') }}</span>
                        </div>
                        <div class="mx-glass" style="border-radius: 20px; padding: 22px">
                            <span
                                style="display: block; font-family: 'Barlow Condensed', sans-serif; font-weight: 800; font-size: 60px; line-height: 60px; color: #FFA765"
                                x-text="value({{ $network['antennas'] }})">{{ $network['antennas'] }}</span>
                            <span
                                style="display: block; margin-top: 8px; font-size: 15px; color: #BDC8DC">{{ __('antennes') }}</span>
                        </div>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 36px">
                        <a href="{{ route('contact.map') }}"
                            class="mx-btn mx-btn--accent">{{ __('Trouver une antenne') }}
                            {!! $arrow !!}</a>
                        <a href="{{ route('data.observatory') }}"
                            class="mx-btn mx-btn--glass">{{ __('Observatoire logistique') }}</a>
                    </div>
                </div>

                <div class="rv" style="flex: 1 1 480px; min-width: 0">
                    <div class="mx-glass" style="border-radius: 28px; padding: 20px">
                        <svg role="img"
                            aria-label="{{ __('Schéma du réseau OIC : siège d\'Abidjan, délégations de San Pedro et Bouaké, antennes reliées par la route, le rail et la mer') }}"
                            viewBox="0 0 520 460" style="display: block; width: 100%; height: auto">
                            <defs>
                                <radialGradient id="mxGlow" cx="50%" cy="50%" r="50%">
                                    <stop offset="0" stop-color="#065495" stop-opacity=".55"></stop>
                                    <stop offset="1" stop-color="#065495" stop-opacity="0"></stop>
                                </radialGradient>
                            </defs>
                            <circle cx="330" cy="370" r="170" fill="url(#mxGlow)"></circle>
                            <g fill="none" stroke-linecap="round">
                                <path id="mxR1" class="mx-route" d="M330 380 C 300 300, 290 230, 280 170"
                                    stroke="#F27E2F" stroke-width="2.5"></path>
                                <path id="mxR2" class="mx-route slow" d="M330 380 C 250 390, 190 400, 120 405"
                                    stroke="#46A24B" stroke-width="2.5"></path>
                                <path class="mx-route slow" d="M280 170 C 270 120, 250 80, 240 40" stroke="#BDC8DC"
                                    stroke-width="1.5"></path>
                                <path class="mx-route" d="M280 170 C 340 140, 400 110, 470 90" stroke="#BDC8DC"
                                    stroke-width="1.5"></path>
                                <path class="mx-route slow" d="M280 170 C 200 150, 120 140, 50 120" stroke="#BDC8DC"
                                    stroke-width="1.5"></path>
                                <path d="M330 380 C 380 420, 430 440, 520 446" stroke="#5FA8E8" stroke-width="2"
                                    stroke-dasharray="2 8"></path>
                            </g>
                            @foreach ($antennas as [$x, $y])
                                <circle cx="{{ $x }}" cy="{{ $y }}" r="3.5" fill="#BDC8DC"
                                    opacity=".85"></circle>
                            @endforeach
                            <circle class="mx-mover" r="6" fill="#FFFFFF">
                                <animateMotion dur="5s" repeatCount="indefinite" rotate="auto">
                                    <mpath href="#mxR1"></mpath>
                                </animateMotion>
                            </circle>
                            <circle class="mx-mover" r="6" fill="#FFFFFF">
                                <animateMotion dur="6.5s" repeatCount="indefinite">
                                    <mpath href="#mxR2"></mpath>
                                </animateMotion>
                            </circle>
                            <g>
                                <circle class="mx-ring" cx="330" cy="380" r="16" fill="none"
                                    stroke="#F27E2F" stroke-width="2"></circle>
                                <circle class="mx-hub" cx="330" cy="380" r="11" fill="#F27E2F"></circle>
                                <text x="352" y="376" fill="#FFFFFF" font-family="Jost, sans-serif" font-weight="700"
                                    font-size="18">{{ __('Abidjan') }}</text>
                                <text x="352" y="396" fill="#BDC8DC" font-family="Montserrat, sans-serif"
                                    font-size="12">{{ __('Siège · Zone portuaire') }}</text>
                            </g>
                            <g>
                                <circle class="mx-ring" cx="280" cy="170" r="12" fill="none"
                                    stroke="#46A24B" stroke-width="2"></circle>
                                <circle class="mx-hub" cx="280" cy="170" r="8" fill="#46A24B"></circle>
                                <text x="298" y="166" fill="#FFFFFF" font-family="Jost, sans-serif" font-weight="600"
                                    font-size="16">{{ __('Bouaké') }}</text>
                                <text x="298" y="184" fill="#BDC8DC" font-family="Montserrat, sans-serif"
                                    font-size="12">{{ __('Délégation régionale') }}</text>
                            </g>
                            <g>
                                <circle class="mx-ring" cx="120" cy="405" r="12" fill="none"
                                    stroke="#46A24B" stroke-width="2"></circle>
                                <circle class="mx-hub" cx="120" cy="405" r="8" fill="#46A24B"></circle>
                                <text x="60" y="438" fill="#FFFFFF" font-family="Jost, sans-serif" font-weight="600"
                                    font-size="16">{{ __('San Pedro') }}</text>
                                <text x="60" y="455" fill="#BDC8DC" font-family="Montserrat, sans-serif"
                                    font-size="12">{{ __('Délégation régionale') }}</text>
                            </g>
                        </svg>
                        <p style="margin: 8px 8px 4px; font-size: 13px; color: #9FB0C9">
                            {{ __('Schéma indicatif : la position des :count antennes sera reprise de la Cartographie OIC.', ['count' => $network['antennas']]) }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== CHIFFRES CLÉS ===== --}}
        <section style="padding: 96px 0; background: #FFFFFF">
            <div class="mx-wrap">
                <div class="rv"
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px">
                    <div
                        style="padding: 32px; border-radius: 24px; background: linear-gradient(135deg, #065495, #21468B); color: #FFFFFF">
                        <span class="mx-eyebrow" style="color: #BDC8DC">{{ __('Depuis') }}</span>
                        <span
                            style="display: block; margin-top: 8px; font-family: 'Barlow Condensed', sans-serif; font-weight: 800; font-size: 72px; line-height: 72px">1969</span>
                        <span
                            style="display: block; margin-top: 12px; font-size: 15px; line-height: 23px; color: #E6EEF5">{{ __('Création du Conseil Ivoirien des Chargeurs, premier conseil au sud du Sahara') }}</span>
                    </div>
                    <div style="padding: 32px; border-radius: 24px; background: #F5F8FC; border: 1px solid #DCE5EF">
                        <span class="mx-eyebrow" style="color: #4A4C4E">{{ __('Capital social') }}</span>
                        <span
                            style="display: block; margin-top: 8px; font-family: 'Barlow Condensed', sans-serif; font-weight: 800; font-size: 72px; line-height: 72px; color: #065495">752,74<span
                                style="font-size: 28px"> {{ __('M FCFA') }}</span></span>
                        <span
                            style="display: block; margin-top: 12px; font-size: 15px; line-height: 23px; color: #4A4C4E">{{ __('depuis le 28 mars 2024') }}</span>
                    </div>
                    <a href="{{ route('about.values') }}" class="mx-card"
                        style="padding: 32px; border-radius: 24px; gap: 8px">
                        <span class="mx-eyebrow" style="color: #4A4C4E">{{ __('Certifications AFNOR') }}</span>
                        <span style="display: flex; gap: 14px; align-items: center; margin-top: 8px">
                            <img src="{{ asset('images/oic/certifications/afaq-iso9001.png') }}"
                                alt="{{ __('AFAQ ISO 9001') }}" style="height: 64px; width: auto">
                            <img src="{{ asset('images/oic/certifications/afaq-iso27001.jpg') }}"
                                alt="{{ __('AFAQ ISO 27001') }}" style="height: 64px; width: auto">
                        </span>
                        <span
                            style="font-size: 15px; line-height: 23px; color: #4A4C4E">{{ __('ISO 9001 (qualité) et ISO 27001 (sécurité de l\'information)') }}</span>
                        <span class="mx-go">{{ __('Nos engagements') }} {!! $arrow !!}</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- ===== EN MÉMOIRE DE NOTRE DIRECTEUR GÉNÉRAL ===== --}}
        <section style="padding: 0 0 112px; background: #FFFFFF">
            <div class="mx-wrap">
                <div class="rv"
                    style="display: flex; flex-wrap: wrap; gap: 48px; align-items: center; padding: 48px; border-radius: 32px; background: #F5F8FC; border: 1px solid #DCE5EF">
                    <div style="flex: 0 0 auto; position: relative">
                        <img src="{{ asset('images/oic/photos/dg-portrait.jpg') }}"
                            alt="{{ __('M. SIDIBE Issoufou, Directeur Général de l\'OIC') }}"
                            style="width: 240px; height: 280px; border-radius: 24px; object-fit: cover; object-position: center top; display: block">
                        <span aria-hidden="true"
                            style="position: absolute; right: -14px; bottom: -14px; width: 72px; height: 72px; border-radius: 20px; background: #F27E2F; display: flex; align-items: center; justify-content: center; color: #061A33; font-family: Jost, sans-serif; font-weight: 700; font-size: 56px; line-height: 1">“</span>
                    </div>
                    <div style="flex: 1 1 480px; min-width: 0">
                        <span class="mx-eyebrow"
                            style="color: #B4500E">{{ __('03 — En mémoire de notre Directeur Général') }}</span>
                        <p
                            style="margin: 16px 0 0; font-family: Jost, sans-serif; font-weight: 500; font-size: 26px; line-height: 38px; color: #061A33">
                            {{ __('« L\'OIC s\'est engagé dans une perspective nouvelle : être le catalyseur d\'une logistique nationale moderne et durable au service des chargeurs. »') }}
                        </p>
                        <p
                            style="margin: 20px 0 0; font-weight: 700; color: #21468B; text-transform: uppercase; letter-spacing: .04em">
                            {{ __('M. SIDIBE Issoufou') }}</p>
                        <p style="margin: 2px 0 0; font-size: 15px; color: #4A4C4E">
                            {{ __('Directeur Général de l\'Office Ivoirien des Chargeurs') }}</p>
                        <a href="{{ route('news.tribute') }}" class="mx-btn mx-btn--line"
                            style="margin-top: 24px">{{ __('Voir l\'hommage') }}
                            {!! $arrow !!}</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== ACTUALITÉS ===== --}}
        <section style="padding: 0 0 112px; background: #FFFFFF">
            <div class="mx-wrap">
                <div class="rv"
                    style="display: flex; flex-wrap: wrap; gap: 24px; justify-content: space-between; align-items: flex-end; margin-bottom: 40px">
                    <div>
                        <span class="mx-eyebrow" style="color: #B4500E">{{ __('04 — Actualités') }}</span>
                        <h2
                            style="margin: 12px 0 0; font-family: Jost, sans-serif; font-weight: 700; font-size: 48px; line-height: 54px; letter-spacing: -0.02em; color: #061A33">
                            {{ __('À la une') }}</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="mx-btn mx-btn--line">{{ __('Toutes les actualités') }}
                        {!! $arrow !!}</a>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px">
                    @foreach ($news as $n)
                        <a href="{{ $n['href'] }}" class="mx-news rv">
                            <div class="mx-ph"><img src="{{ $n['image'] }}" alt="{{ $n['alt'] }}"
                                    loading="lazy"></div>
                            <div style="display: flex; flex-direction: column; gap: 12px; padding: 24px">
                                <div style="display: flex; gap: 10px; align-items: center; font-size: 13px">
                                    <span
                                        style="padding: 4px 12px; border-radius: 999px; background: #E6EEF5; color: #065495; font-weight: 600">{{ $n['cat'] }}</span>
                                    <span style="color: #4A4C4E">{{ $n['date'] }}</span>
                                </div>
                                <span
                                    style="font-family: Jost, sans-serif; font-weight: 600; font-size: 21px; line-height: 28px; color: #061A33">{{ $n['title'] }}</span>
                                <span
                                    style="font-size: 15px; line-height: 23px; color: #4A4C4E">{{ $n['text'] }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===== DONNÉES & RESSOURCES ===== --}}
        <section style="padding: 0 0 112px; background: #FFFFFF">
            <div class="mx-wrap"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px">
                <a href="{{ route('data.observatory') }}" class="mx-card rv"
                    style="background: linear-gradient(140deg, #065495, #061A33); border-color: transparent; color: #FFFFFF; min-height: 260px">
                    <span class="mx-eyebrow" style="color: #BDC8DC">{{ __('Données & statistiques') }}</span>
                    <span
                        style="font-family: Jost, sans-serif; font-weight: 700; font-size: 28px; line-height: 34px">{{ __('Observatoire logistique') }}</span>
                    <span
                        style="font-size: 15px; line-height: 23px; color: #D5DEEA">{{ __('Une plateforme unique d\'information sur la chaîne logistique ivoirienne.') }}</span>
                    <span class="mx-go" style="color: #FFA765">{{ __('Découvrir') }} {!! $arrow !!}</span>
                </a>
                <a href="{{ route('data.indicators') }}" class="mx-card rv" style="min-height: 260px">
                    <span class="mx-eyebrow" style="color: #4A4C4E">{{ __('Statistiques') }}</span>
                    <span
                        style="font-family: Jost, sans-serif; font-weight: 700; font-size: 28px; line-height: 34px; color: #061A33">{{ __('Bulletin Statistique du Chargeur') }}</span>
                    <span
                        style="font-size: 15px; line-height: 23px; color: #4A4C4E">{{ __('Trafic maritime, portuaire et routier des marchandises et des camions.') }}</span>
                    <span class="mx-go">{{ __('Voir les indicateurs') }} {!! $arrow !!}</span>
                </a>
                <a href="{{ route('resources.docs') }}" class="mx-card rv" style="min-height: 260px">
                    <span class="mx-eyebrow" style="color: #4A4C4E">{{ __('Ressources') }}</span>
                    <span
                        style="font-family: Jost, sans-serif; font-weight: 700; font-size: 28px; line-height: 34px; color: #061A33">{{ __('Centre de documentation') }}</span>
                    <span
                        style="font-size: 15px; line-height: 23px; color: #4A4C4E">{{ __('Guides, réglementations, formulaires et FAQ pour vos démarches.') }}</span>
                    <span class="mx-go">{{ __('Consulter') }} {!! $arrow !!}</span>
                </a>
            </div>
        </section>

        {{-- ===== APPEL À L'ACTION ===== --}}
        <section style="padding: 0 24px 96px; background: #FFFFFF">
            <div class="rv"
                style="max-width: 1240px; margin: 0 auto; position: relative; overflow: hidden; border-radius: 32px; background: #061A33; color: #FFFFFF; padding: 64px 56px">
                <img src="{{ asset('images/oic/photos/autoroute-camions.jpg') }}" alt="" loading="lazy"
                    style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .28">
                <div aria-hidden="true"
                    style="position: absolute; inset: 0; background: linear-gradient(90deg, #061A33 30%, rgba(6,26,51,.4))">
                </div>
                <div
                    style="position: relative; display: flex; flex-wrap: wrap; gap: 32px; align-items: center; justify-content: space-between">
                    <div style="max-width: 620px">
                        <span class="mx-eyebrow" style="color: #F27E2F">{{ __('Contact & support') }}</span>
                        <h2
                            style="margin: 12px 0 0; font-family: Jost, sans-serif; font-weight: 700; font-size: 42px; line-height: 48px; letter-spacing: -0.02em">
                            {{ __('Besoin d\'accompagnement pour vos opérations ?') }}</h2>
                        <p style="margin: 14px 0 0; font-size: 17px; line-height: 27px; color: #BDC8DC">
                            {{ __('Un siège, :delegations délégations régionales et :antennas antennes à votre service.', ['delegations' => $network['delegations'], 'antennas' => $network['antennas']]) }}
                            {{ $contact['phone'] }} · {{ $contact['email'] }}</p>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 12px">
                        <a href="{{ route('contact.appointment') }}"
                            class="mx-btn mx-btn--accent">{{ __('Prendre rendez-vous') }}
                            {!! $arrow !!}</a>
                        <a href="{{ route('services.ticketing') }}"
                            class="mx-btn mx-btn--glass">{{ __('Créer un ticket') }}</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    {{--
    Comportements de l'accueil, déclarés pour Alpine.js (événement « alpine:init »).
    Ce script doit précéder le chargement d'Alpine : c'est le cas avec @vite (module différé).
    - Diaporama : la diapositive suivante est déclenchée par la fin de l'animation de la barre orange (6 s).
      La pause au survol est donc assurée en CSS (animation-play-state) et, avec prefers-reduced-motion,
      l'animation étant supprimée, le défilement automatique s'arrête de lui-même.
    - Compteurs siège / délégations / antennes (OicDirectory::counts(), 1 / 2 / 23 dans la maquette) : montée en 1,8 s quand la section apparaît (IntersectionObserver).
--}}
    <script>
        document.addEventListener('alpine:init', () => {
            const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            window.Alpine.data('oicHomeHero', (count) => ({
                slide: 0,
                count,
                pick(k) {
                    this.slide = k;
                },
                next() {
                    this.slide = (this.slide + 1) % this.count;
                },
            }));

            window.Alpine.data('oicHomeTrack', (tracks) => ({
                tracks,
                track: 0,
                pick(k, focus = false) {
                    this.track = k;
                    if (focus) this.$nextTick(() => this.$root.querySelector('#mx-tab-' + k)?.focus());
                },
                move(step) {
                    this.pick((this.track + step + this.tracks.length) % this.tracks.length, true);
                },
            }));

            window.Alpine.data('oicHomeCounters', () => ({
                t: 1,
                init() {
                    if (reduced() || !('IntersectionObserver' in window)) return;
                    this.t = 0;
                    const io = new IntersectionObserver((entries) => {
                        if (!entries.some((e) => e.isIntersecting)) return;
                        io.disconnect();
                        const start = performance.now();
                        const step = (now) => {
                            this.t = Math.min(1, (now - start) / 1800);
                            if (this.t < 1) requestAnimationFrame(step);
                        };
                        requestAnimationFrame(step);
                    }, {
                        threshold: 0.4
                    });
                    io.observe(this.$el);
                },
                value(max) {
                    return Math.round(max * (1 - Math.pow(1 - this.t, 3)));
                },
            }));
        });
    </script>
@endpush
