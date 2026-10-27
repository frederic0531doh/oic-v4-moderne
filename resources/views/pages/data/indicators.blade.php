{{--
    Indicateurs clés — version moderne. Source : docs/oic/maquette/Indicateurs.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« indicators », repris de la v3), via DataController@indicators.
    Styles : resources/css/oic/pages/data.css.

    Onglets Maritime / Portuaire / Routier : Alpine (oicTabs, équivalent de this.state.mode) ; chaque onglet affiche
    ses indicateurs, son graphique et son tableau de répartition. Sans JavaScript, l'onglet vient de ?mode=.
    Aucune valeur chiffrée : « [—] » tant que l'Observatoire (DOPPL) n'est pas connecté. Le graphique reste un
    emplacement (aucune donnée à tracer, aucune bibliothèque installée).
--}}
@extends('layouts.oic-moderne')

@section('title', __('Indicateurs clés'))
@section('description', __('Les statistiques maritimes, portuaires et routières sur le trafic des navires, des marchandises et des camions en Côte d’Ivoire, issues du BSC, du DUT et de l’Observatoire.'))

@section('content')
<div class="dt" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Données & Statistiques')"
        :title="__('Indicateurs clés')"
        :lead="__('Les statistiques maritimes, portuaires et routières sur le trafic des navires, des marchandises et des camions en Côte d’Ivoire, issues du BSC, du DUT et de l’Observatoire.')"
    />

    <section style="padding: 48px 24px 72px;">
        <div x-data="oicTabs(@js($mode), @js(array_column($modes, 'id')), 'ind')" style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 28px;">
            <div style="display: flex; flex-wrap: wrap; gap: 16px; justify-content: space-between; align-items: center;">
                <div role="tablist" aria-label="{{ __('Mode de transport') }}" style="display: flex; flex-wrap: wrap; gap: 8px; padding: 6px; border-radius: var(--radius-pill); background: var(--surface-alt);">
                    @foreach ($modes as $m)
                        @php($key = $m['id'])
                        <button type="button" role="tab" id="ind-tab-{{ $key }}" aria-controls="ind-panel-{{ $key }}"
                                @class(['button', 'dt-tab', 'on' => $mode === $key]) :class="{ on: tab === '{{ $key }}' }"
                                aria-selected="{{ $mode === $key ? 'true' : 'false' }}" :aria-selected="tab === '{{ $key }}' ? 'true' : 'false'"
                                tabindex="{{ $mode === $key ? '0' : '-1' }}" :tabindex="tab === '{{ $key }}' ? '0' : '-1'"
                                @click="pick('{{ $key }}')" @keydown.right.prevent="move(1)" @keydown.left.prevent="move(-1)"
                                @keydown.home.prevent="pick(keys[0], true)" @keydown.end.prevent="pick(keys[keys.length - 1], true)">{{ $m['label'] }}</button>
                    @endforeach
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
                    <x-oic.form-field :label="__('Période')" as="select" name="periode" id="ind-periode" :options="$periods" style="min-width: 220px;" />
                    {{-- Export CSV : URL à fournir quand les données seront connectées (« # » en attendant). --}}
                    <a href="{{ $exportUrl }}" class="oic-btn oic-btn--secondary oic-btn--md button">{{ __('Exporter (CSV)') }}</a>
                </div>
            </div>

            <x-oic.notice :title="__('Maquette : données à connecter')">{{ __('Les valeurs ci-dessous seront alimentées automatiquement par l’Observatoire des transports et de la logistique (DOPPL), à partir du BSC et du DUT.') }}</x-oic.notice>

            @foreach ($modes as $m)
                @php($key = $m['id'])
                <div id="ind-panel-{{ $key }}" role="tabpanel" aria-labelledby="ind-tab-{{ $key }}" tabindex="0"
                     x-show="tab === '{{ $key }}'" class="dt-panel" @if ($mode !== $key) style="display: none;" @endif>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(240px, 100%), 1fr)); gap: 0; border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden;">
                        @foreach ($m['kpis'] as $k)
                            <x-oic.stat-tile :value="$placeholder" :unit="$k['unit']" :label="$k['label']" />
                        @endforeach
                    </div>

                    <div style="display: flex; flex-wrap: wrap; gap: 24px;">
                        <div style="flex: 1 1 640px; min-width: 0; padding: 24px; border: 1px solid var(--border); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 12px;">
                            <h2 class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ $m['chart'] }}</h2>
                            <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('Évolution mensuelle — en attente de connexion à l’Observatoire') }}</p>
                            <div style="height: 280px; border-radius: var(--radius-md); background: var(--surface-alt); display: flex; align-items: center; justify-content: center; text-align: center; padding: 24px;">
                                <span class="small" style="color: var(--ink-muted);">{{ __('[Graphique en courbe : volume par mois, 12 derniers mois]') }}</span>
                            </div>
                        </div>
                        <div style="flex: 1 1 340px; min-width: 0; padding: 24px; border: 1px solid var(--border); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 12px;">
                            <h2 class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ __('Répartition') }}</h2>
                            <div style="overflow-x: auto;">
                                <table class="small" style="width: 100%; border-collapse: collapse;">
                                    <caption class="oic-sr">{{ __('Répartition') }} — {{ $m['label'] }}</caption>
                                    <thead><tr><th scope="col" style="text-align: left; padding: 10px 8px; border-bottom: 2px solid var(--bleu); color: var(--bleu-nuit);">{{ $m['breakdown'] }}</th><th scope="col" style="text-align: right; padding: 10px 8px; border-bottom: 2px solid var(--bleu); color: var(--bleu-nuit);">{{ __('Volume') }}</th><th scope="col" style="text-align: right; padding: 10px 8px; border-bottom: 2px solid var(--bleu); color: var(--bleu-nuit);">{{ __('Évolution') }}</th></tr></thead>
                                    <tbody>
                                        @foreach ($m['rows'] as $r)
                                            <tr><th scope="row" style="padding: 10px 8px; border-bottom: 1px solid var(--border); text-align: left; font-weight: inherit;">{{ $r }}</th><td style="padding: 10px 8px; border-bottom: 1px solid var(--border); text-align: right; color: var(--ink-muted);">{{ $placeholder }}</td><td style="padding: 10px 8px; border-bottom: 1px solid var(--border); text-align: right; color: var(--ink-muted);">{{ $placeholder }}</td></tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section style="padding: 64px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 40px; align-items: center;">
            <div style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 16px;">
                <x-oic.section-title :strong="__('Bulletin')" :light="__('Statistique du Chargeur')" />
                <p class="body" style="margin: 0;">{{ __('La revue d’information de l’OIC met à disposition des opérateurs économiques les statistiques maritimes, portuaires et routières sur le trafic des navires et des marchandises en partance et à destination de nos ports, ainsi que des camions circulant sur le territoire.') }}</p>
            </div>
            <div style="flex: 1 1 380px; min-width: 0; display: flex; flex-direction: column; gap: 10px;">
                <a href="{{ route('resources.docs', ['categorie' => 'bulletins']) }}" style="display: flex; justify-content: space-between; gap: 12px; padding: 16px 20px; border-radius: var(--radius-md); background: var(--surface); text-decoration: none; color: var(--ink);"><span class="body-strong">{{ __('Bulletin — [dernier numéro]') }}</span><span class="caption" style="color: var(--bleu);">{{ __('PDF · Télécharger') }}</span></a>
                <a href="{{ route('resources.docs', ['categorie' => 'bulletins']) }}" style="display: flex; justify-content: space-between; gap: 12px; padding: 16px 20px; border-radius: var(--radius-md); background: var(--surface); text-decoration: none; color: var(--ink);"><span class="body-strong">{{ __('Archives des bulletins') }}</span><span class="caption" style="color: var(--bleu);">{{ __('Voir tout') }} →</span></a>
                <a href="{{ route('data.observatory') }}" style="display: flex; justify-content: space-between; gap: 12px; padding: 16px 20px; border-radius: var(--radius-md); background: var(--bleu); text-decoration: none; color: var(--on-inverse);"><span class="body-strong">{{ __('Observatoire logistique') }}</span><span class="caption">{{ __('Découvrir') }} →</span></a>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    @include('pages.partials.tabs-script')
@endpush
