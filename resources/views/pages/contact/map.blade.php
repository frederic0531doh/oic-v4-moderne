{{--
    Cartographie OIC — version moderne. Source : docs/oic/maquette/Cartographie.dc.html, habillée par theme-moderne.css.
    Contenus : implantations publiées de l'administration (App\Support\OicDirectory : sites, positions, chiffres clés)
    et config/oic-content.php (« map » : filtres, textes de repli), via ContactController@map.
    Styles : resources/css/oic/pages/contact.css.

    Filtres par type de site : Alpine (oicTabs, équivalent de this.state.filter) ; la liste des sites est le panneau.
    Choix d'un site : Alpine (équivalent de this.state.picked), mise en évidence par une bordure.
    Sans JavaScript, tous les sites sont affichés.

    Carte interactive (comme la v3) : Leaflet + fond OpenStreetMap (resources/js/oic-map.js, chargé à la demande),
    dans le cadre de la maquette (.map-canvas). Marqueurs : implantations publiées ayant une position (base, à défaut
    config('oic-content.map.coordinates')), couleur par type (SiteType::mapColor()). Filtres et liste pilotent la carte ;
    un clic sur un marqueur choisit le site dans la liste. Sans JavaScript, la liste reste l'alternative complète.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Cartographie OIC'))
@php
    $keys = array_keys($filters);
    $lead = __('Le siège d’Abidjan, :delegations délégations régionales, :antennas antennes et les parcs de stationnement des camions : l’OIC est présent sur tout le territoire.', ['delegations' => $network['delegations'], 'antennas' => $network['antennas']]);
@endphp

@section('description', $lead)

@section('content')
<div class="ct" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Contact & Support')"
        :title="__('Cartographie OIC')"
        :lead="$lead"
    />

    <section style="padding: 48px 24px 72px;">
        <div x-data="oicTabs('tous', @js($keys), 'map')" style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(200px, 100%), 1fr)); gap: 0; border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden;">
                @foreach ($stats as $stat)
                    <x-oic.stat-tile :value="$stat['value']" :unit="$stat['unit']" :label="$stat['label']" />
                @endforeach
            </div>

            <div role="tablist" aria-label="{{ __('Type de site') }}" style="display: flex; flex-wrap: wrap; gap: 8px;">
                @foreach ($filters as $key => $label)
                    <button type="button" role="tab" id="map-tab-{{ $key }}" aria-controls="map-panel"
                            @class(['small', 'map-filter', 'on' => $key === 'tous']) :class="{ on: tab === '{{ $key }}' }"
                            aria-selected="{{ $key === 'tous' ? 'true' : 'false' }}" :aria-selected="tab === '{{ $key }}' ? 'true' : 'false'"
                            tabindex="{{ $key === 'tous' ? '0' : '-1' }}" :tabindex="tab === '{{ $key }}' ? '0' : '-1'"
                            @click="pick('{{ $key }}')" @keydown.right.prevent="move(1)" @keydown.left.prevent="move(-1)"
                            @keydown.home.prevent="pick(keys[0], true)" @keydown.end.prevent="pick(keys[keys.length - 1], true)">{{ $label }}</button>
                @endforeach
            </div>

            <div x-data="{ picked: @js($sites[0]['name'] ?? null), counts: @js($counts) }" style="display: flex; flex-wrap: wrap; gap: 24px; align-items: stretch;">
                {{-- Carte interactive dans le cadre de la maquette ; sans JavaScript, texte de repli (v3). --}}
                <div class="map-canvas oic-map"
                     x-data="oicMap(@js($sites), @js([
                         'directions' => __('Itinéraire'),
                         'newTab' => __('oic.common.new_tab'),
                         'you' => __('Votre position'),
                         'geoUnavailable' => __('La géolocalisation n’est pas disponible sur cet appareil.'),
                         'geoDenied' => __('Votre position n’a pas pu être déterminée.'),
                     ]))"
                     :class="ready && 'oic-map--ready'"
                     style="flex: 1 1 560px; min-width: 0; border-radius: var(--radius-lg); background: var(--surface-alt); border: 1px solid var(--border); position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; text-align: center; padding: 32px;">
                    <div x-ref="canvas" class="oic-map__canvas" role="region" aria-label="{{ __('Carte des implantations de l’OIC') }}" x-show="ready" style="display: none;"></div>
                    <img x-show="! ready" src="{{ asset('images/oic/motifs/motif-transports.svg') }}" alt="" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.06;">
                    <div x-show="! ready" style="position: relative; display: flex; flex-direction: column; gap: 10px; align-items: center; max-width: 420px;">
                        <h2 class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ __('Carte interactive') }}</h2>
                        <p class="small" style="margin: 0; color: var(--ink-muted);">{{ __('La carte s’affiche lorsque JavaScript est activé. La liste ci-contre recense tous les sites de l’OIC.') }}</p>
                    </div>
                    <button type="button" class="oic-btn oic-btn--secondary oic-btn--sm button oic-map__locate" x-cloak x-show="ready" @click="locate()" :disabled="locating">
                        <span x-text="locating ? @js(__('Localisation…')) : @js(__('Me localiser'))">{{ __('Me localiser') }}</span>
                    </button>
                    <p class="small oic-map__message" role="status" x-cloak x-show="geoMessage" x-text="geoMessage"></p>
                </div>

                <div id="map-panel" role="tabpanel" :aria-labelledby="'map-tab-' + tab" aria-labelledby="map-tab-tous" tabindex="0"
                     style="flex: 1 1 380px; min-width: 0; display: flex; flex-direction: column; gap: 10px; max-height: 640px; overflow-y: auto; padding-right: 4px;">
                    <p class="small" style="margin: 0; color: var(--ink-muted);" aria-live="polite" x-text="counts[tab] + ' ' + (counts[tab] > 1 ? @js(__('oic.map.site_plural')) : @js(__('oic.map.site_singular')))">{{ $counts['tous'] }} {{ $counts['tous'] > 1 ? __('oic.map.site_plural') : __('oic.map.site_singular') }}</p>
                    @foreach ($sites as $i => $site)
                        <button type="button" x-show="tab === 'tous' || tab === '{{ $site['type'] }}'"
                                @click="picked = @js($site['name'])"
                                aria-pressed="{{ $i === 0 ? 'true' : 'false' }}" :aria-pressed="picked === @js($site['name']) ? 'true' : 'false'"
                                @class(['map-site', 'on' => $i === 0]) :class="{ on: picked === @js($site['name']) }">
                            <span class="caption" style="color: var(--ink-muted); text-transform: uppercase;"><span aria-hidden="true" style="display: inline-block; width: 8px; height: 8px; margin-right: 6px; border-radius: 50%; background: var({{ $site['color'] }}); vertical-align: 1px;"></span>{{ $filters[$site['type']] }}</span>
                            <span class="body-strong" style="color: var(--bleu-nuit);">{{ $site['name'] }}</span>
                            <span class="caption" style="color: var(--ink-muted);">{{ $site['info'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
            <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ $note }}</p>
            @if ($approximate)
                <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('[Positions des marqueurs approximatives (ville ou zone portuaire) : coordonnées GPS des sites à fournir par l’OIC]') }}</p>
            @endif
        </div>
    </section>
</div>
@endsection

@push('scripts')
    @include('pages.partials.tabs-script')
@endpush
