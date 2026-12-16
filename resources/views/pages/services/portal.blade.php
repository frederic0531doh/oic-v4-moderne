{{--
    Portail Chargeurs — version moderne. Source : docs/oic/maquette/PortailChargeurs.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« portal »), via ServiceController@portal. Styles : resources/css/oic/pages/services.css.
    Les styles inline sont repris à l'identique : theme-moderne.css s'appuie sur eux (cartes, fonds pointillés, apparition).
    Onglets « Offres numériques » / « Offres de terrain » : Alpine (oicTabs) ; sans JavaScript, les deux listes sont affichées.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Portail Chargeurs'))
@section('description', __('Toutes les offres de l’OIC pour les chargeurs : plateformes numériques accessibles 24h/7 et services de terrain dans les zones portuaires et sur les corridors.'))

@section('content')
<div class="svc" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Services')"
        :title="__('Portail Chargeurs')"
        :lead="__('Toutes les offres de l’OIC pour les chargeurs : plateformes numériques accessibles 24h/7 et services de terrain dans les zones portuaires et sur les corridors.')"
        :image="asset('images/oic/photos/parc-stationnement-camions.jpg')"
    />

    <section style="padding: 56px 24px 80px;">
        <div x-data="oicTabs('num', ['num', 'ter'], 'pc')" style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 32px;">
            <div role="tablist" aria-label="{{ __('Type d’offre') }}" style="display: flex; flex-wrap: wrap; gap: 8px; padding: 6px; border-radius: var(--radius-pill); background: var(--surface-alt); align-self: flex-start;">
                @foreach (['num' => 'Offres numériques', 'ter' => 'Offres de terrain'] as $key => $label)
                    <button type="button" role="tab" id="pc-tab-{{ $key }}" aria-controls="pc-panel-{{ $key }}"
                            @class(['button', 'svc-tab', 'on' => $key === 'num']) :class="{ on: tab === '{{ $key }}' }"
                            aria-selected="{{ $key === 'num' ? 'true' : 'false' }}" :aria-selected="tab === '{{ $key }}' ? 'true' : 'false'"
                            tabindex="{{ $key === 'num' ? '0' : '-1' }}" :tabindex="tab === '{{ $key }}' ? '0' : '-1'"
                            @click="pick('{{ $key }}')" @keydown.right.prevent="move(1)" @keydown.left.prevent="move(-1)"
                            @keydown.home.prevent="pick(keys[0], true)" @keydown.end.prevent="pick(keys[keys.length - 1], true)">{{ __($label) }}</button>
                @endforeach
            </div>

            <div id="pc-panel-num" role="tabpanel" aria-labelledby="pc-tab-num" x-show="tab === 'num'">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(520px, 100%), 1fr)); gap: 24px;">
                @foreach ($digital as $o)
                    @php
                        $isExternal = $o['href'] !== '#';
                    @endphp
                    <article style="padding: 28px; border: 1px solid var(--border); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 14px; background: var(--surface);">
                        <img class="portal-offer-image" src="{{ asset($o['image']) }}" alt="{{ $o['title'] }}" loading="lazy">
                        <div style="display: flex; gap: 16px; align-items: center;">
                            <span style="flex: none; width: 64px; height: 64px; border-radius: var(--radius-lg); background: var(--bleu-brume); color: var(--bleu); display: grid; place-items: center; font-family: var(--font-condensed); font-weight: 800; font-size: 20px;">{{ $o['sigle'] }}</span>
                            <div><h2 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ $o['title'] }}</h2><p class="caption" style="margin: 2px 0 0; color: var(--ink-muted);">{{ $o['since'] }}</p></div>
                        </div>
                        <p class="small" style="margin: 0;">{{ $o['text'] }}</p>
                        <ul class="small" style="margin: 0; padding-left: 18px; color: var(--ink-muted);">
                            @foreach ($o['points'] as $p)
                                <li>{{ $p }}</li>
                            @endforeach
                        </ul>
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: auto;">
                            {{-- Plateforme externe : URL dans config('oic.platforms') (« # » tant que l'OIC ne l'a pas fournie). --}}
                            <a href="{{ $o['href'] }}" @if ($isExternal) target="_blank" rel="noopener" @endif class="oic-btn oic-btn--primary oic-btn--sm button">{{ $o['cta'] }} <span aria-hidden="true">↗</span>@if ($isExternal)<span class="oic-sr"> {{ __('oic.common.new_tab') }}</span>@endif</a>
                            <a href="{{ route('resources.faq') }}" class="oic-btn oic-btn--ghost oic-btn--sm button">{{ __('Guide et procédure') }}<span class="oic-sr"> : {{ $o['title'] }}</span></a>
                        </div>
                    </article>
                @endforeach
            </div>
            </div>

            <div id="pc-panel-ter" role="tabpanel" aria-labelledby="pc-tab-ter" x-show="tab === 'ter'">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr)); gap: 24px;">
                @foreach ($field as $o)
                    <article style="padding: 28px; border-radius: var(--radius-lg); background: var(--surface-alt); display: flex; flex-direction: column; gap: 12px;">
                        <img class="portal-offer-image" src="{{ asset($o['image']) }}" alt="{{ $o['title'] }}" loading="lazy">
                        <span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ $o['kind'] }}</span>
                        <h2 class="h3" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ $o['title'] }}</h2>
                        <p class="small" style="margin: 0;">{{ $o['text'] }}</p>
                        <ul class="small" style="margin: 0; padding-left: 18px; color: var(--ink-muted);">
                            @foreach ($o['points'] as $p)
                                <li>{{ $p }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ $o['href'] }}" class="button" style="margin-top: auto; color: var(--bleu); text-decoration: none;">{{ $o['cta'] }}<span class="oic-sr"> : {{ $o['title'] }}</span> <span aria-hidden="true">→</span></a>
                    </article>
                @endforeach
            </div>
            </div>
        </div>
    </section>

    <section style="padding: 72px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 48px;">
            <div style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 20px;">
                <x-oic.section-title :strong="__('Procédures')" :light="__('et formulaires')" />
                <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px;">
                    @foreach ($forms as $f)
                        <li style="display: flex; justify-content: space-between; gap: 16px; align-items: center; padding: 14px 18px; background: var(--surface); border-radius: var(--radius-md); border: 1px solid var(--border);">
                            <span class="small" style="color: var(--ink);">{{ $f['name'] }}</span>
                            {{-- Fichiers à fournir par l'OIC : le lien mène au Centre de documentation. --}}
                            <a href="{{ route('resources.docs') }}" class="caption" style="color: var(--bleu); white-space: nowrap;">{{ $f['format'] }} · {{ __('Télécharger') }}<span class="oic-sr"> : {{ $f['name'] }}</span></a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div style="flex: 1 1 360px; min-width: 0; display: flex; flex-direction: column; gap: 16px;">
                <x-oic.notice :title="__('Une difficulté sur une plateforme ?')">{{ __('Créez un ticket : notre centre de services vous répond et suit votre demande jusqu’à sa résolution.') }}</x-oic.notice>
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <a href="{{ route('services.ticketing') }}" class="oic-btn oic-btn--primary oic-btn--md button">{{ __('Créer un ticket') }}</a>
                    <a href="{{ route('contact.map') }}" class="oic-btn oic-btn--secondary oic-btn--md button">{{ __('Trouver une antenne') }}</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    @include('pages.partials.tabs-script')
@endpush
