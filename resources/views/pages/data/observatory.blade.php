{{--
    Observatoire logistique — version moderne. Source : docs/oic/maquette/Observatoire.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« observatory », repris de la v3), via DataController@observatory.
    Lien du portail : config('oic.platforms.observatoire') (« # » tant que l'URL n'est pas fournie).
    Styles : resources/css/oic/pages/data.css.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Observatoire logistique'))
@section('description', __('Une plateforme unique d’information sur la chaîne logistique ivoirienne, pour éclairer les décisions de l’ensemble des acteurs.'))

@section('content')
<div class="dt" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Données & Statistiques')"
        :title="__('Observatoire logistique')"
        :lead="__('Une plateforme unique d’information sur la chaîne logistique ivoirienne, pour éclairer les décisions de l’ensemble des acteurs.')"
        :image="asset('images/oic/photos/convoi-savane.jpg')"
    />

    <section style="padding: 64px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 48px; align-items: center;">
            <div style="flex: 1 1 560px; min-width: 0; display: flex; flex-direction: column; gap: 18px;">
                <x-oic.section-title :strong="__('Une tour de contrôle')" :light="__('de la supply chain')" />
                <p class="body" style="margin: 0;">{{ __('L’Observatoire des transports et de la logistique répond à la première orientation stratégique du PSD 2025-2029 : mettre à disposition des informations sur tout ou partie de la chaîne d’approvisionnement au sein d’une plateforme unique, pour l’ensemble des acteurs, afin de favoriser les prises de décision.') }}</p>
                <p class="body" style="margin: 0;">{{ __('Il est porté par la Direction Observatoire, Prospective et Performance Logistique (DOPPL), au sein de son Département de l’Observatoire des transports et de la logistique.') }}</p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <a href="{{ $portalUrl }}" target="_blank" rel="noopener" class="oic-btn oic-btn--primary oic-btn--lg button">{{ __('Ouvrir le portail de l’Observatoire') }} <span aria-hidden="true">↗</span><span class="oic-sr"> {{ __('oic.common.new_tab') }}</span></a>
                    <a href="{{ route('data.indicators') }}" class="oic-btn oic-btn--secondary oic-btn--lg button">{{ __('Voir les indicateurs clés') }}</a>
                </div>
            </div>
            <div style="flex: 1 1 380px; display: flex; justify-content: center;">
                <x-oic.circle-frame :src="asset('images/oic/photos/corridor-rail-route.jpg')" :alt="__('Corridor rail et route')" :size="340" />
            </div>
        </div>
    </section>

    <section style="padding: 72px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 32px;">
            <x-oic.section-title :strong="__('Ce que')" :light="__('vous y trouvez')" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px;">
                @foreach ($features as $f)
                    <div style="padding: 24px; background: var(--surface); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 8px;"><h3 class="h4" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ $f['title'] }}</h3><p class="small" style="margin: 0;">{{ $f['text'] }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <section style="padding: 72px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
            <x-oic.section-title :strong="__('Sources')" :light="__('de données')" />
            <p class="body" style="margin: 0; max-width: 72ch;">{{ __('L’Observatoire consolide les données des services de l’OIC et des partenaires de la chaîne logistique, dans le cadre juridique de gouvernance des données en cours de mise en place.') }}</p>
            <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 8px;">
                @foreach ($sources as $s)
                    <li @class(['small', 'dt-source', 'is-internal' => $s['internal']])>{{ $s['name'] }}</li>
                @endforeach
            </ul>
        </div>
    </section>
</div>
@endsection
