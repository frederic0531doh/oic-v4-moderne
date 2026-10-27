{{--
    Valeurs & Engagements — version moderne. Source : docs/oic/maquette/Valeurs.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« values »), via AboutController@values. Styles : resources/css/oic/pages/about.css.
    Normes (comme la v3) : seules ISO 9001 et ISO 27001 sont des certifications AFNOR (« certified ») ; les autres normes
    sont des référentiels de bonnes pratiques (étiquettes des politiques, tuiles non encadrées du système de management).
--}}
@extends('layouts.oic-moderne')

@section('title', __('Valeurs & Engagements'))
@section('description', __('Sept valeurs cadrent l’action commune. L’OIC est certifié ISO 9001 et ISO 27001 par AFNOR Certification, au sein d’un système de management intégré.'))

@section('content')
<div class="apr" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('À propos')"
        :title="__('Valeurs & Engagements')"
        :lead="__('Sept valeurs cadrent l’action commune. L’OIC est certifié ISO 9001 et ISO 27001 par AFNOR Certification, au sein d’un système de management intégré.')"
        :image="asset('images/oic/photos/logistique-durable.jpg')"
    />

    <section style="padding: 72px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 40px;">
            <x-oic.section-title number="7" :strong="__('Nos')" :light="__('valeurs')" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
                @foreach ($values as $value)
                    <div style="padding: 24px; border: 1px solid var(--border); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 8px;">
                        <p class="h4" style="margin: 0; color: var(--bleu); font-family: var(--font-display); text-transform: uppercase; letter-spacing: 0.04em;">{{ $value['name'] }}</p>
                        <p class="small" style="margin: 0; color: var(--ink);">{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section style="padding: 80px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 40px;">
            <x-oic.section-title :strong="__('Nos')" :light="__('politiques')">{{ __('La Direction générale s’engage, avec les agents et les parties intéressées, dans des politiques alignées sur les normes internationales.') }}</x-oic.section-title>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 20px;">
                @foreach ($policies as $policy)
                    <article style="padding: 24px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 12px;">
                        <div style="display: flex; flex-wrap: wrap; gap: 8px; justify-content: space-between; align-items: center;">
                            <h3 class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ $policy['name'] }}</h3>
                            @if ($policy['iso'])
                                <span class="caption" style="padding: 2px 8px; border-radius: var(--radius-sm); background: var(--bleu-brume); color: var(--bleu);">{{ $policy['iso'] }}</span>
                            @endif
                        </div>
                        <ul class="small" style="margin: 0; padding-left: 18px; color: var(--ink-muted);">
                            @foreach ($policy['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section style="padding: 80px 24px 0;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 32px;">
            <x-oic.section-title number="2" :strong="__('Nos')" :light="__('certifications')">{{ __('L’OIC est certifié par AFNOR Certification selon deux normes internationales.') }}</x-oic.section-title>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(420px, 100%), 1fr)); gap: 24px;">
                <article style="display: flex; gap: 24px; align-items: center; padding: 28px; border-radius: var(--radius-lg); border: 2px solid var(--bleu); background: var(--surface);">
                    <img src="{{ asset('images/oic/certifications/afaq-iso9001.png') }}" alt="{{ __('Logo AFAQ ISO 9001 Qualité, AFNOR Certification') }}" style="flex: none; width: 140px; height: auto;">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <x-oic.badge tone="succes">{{ __('Certifié') }}</x-oic.badge>
                        <h3 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('ISO 9001 — Qualité') }}</h3>
                        <p class="small" style="margin: 0;">{{ __('Qualité de service et satisfaction des chargeurs, au cœur de la politique qualité de l’OIC.') }}</p>
                    </div>
                </article>
                <article style="display: flex; gap: 24px; align-items: center; padding: 28px; border-radius: var(--radius-lg); border: 2px solid var(--bleu); background: var(--surface);">
                    <img src="{{ asset('images/oic/certifications/afaq-iso27001.jpg') }}" alt="{{ __('Logo AFAQ ISO 27001 Sécurité de l’information, AFNOR Certification') }}" style="flex: none; width: 140px; height: auto;">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <x-oic.badge tone="succes">{{ __('Certifié') }}</x-oic.badge>
                        <h3 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('ISO 27001 — Sécurité de l’information') }}</h3>
                        <p class="small" style="margin: 0;">{{ __('Protection des informations des chargeurs et sécurisation des systèmes BSC, DUT et back-office.') }}</p>
                    </div>
                </article>
            </div>
            <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('Le périmètre de certification (activités, sites, normes) figure dans les certificats AFNOR.') }}</p>
        </div>
    </section>

    <section style="padding: 80px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 48px; align-items: flex-start;">
            <div style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 20px;">
                <x-oic.section-title :strong="__('Un système')" :light="__('de management intégré')" />
                <p class="body" style="margin: 0;">{{ __('Au-delà de ses deux certifications, le système de management de l’OIC s’appuie sur onze référentiels internationaux, utilisés comme cadres de bonnes pratiques. Il s’applique sans exclusion à l’ensemble des activités, offres et implantations, et fait l’objet d’un diagnostic de performance globale et durable chaque année depuis janvier 2018.') }}</p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <x-oic.button variant="primary" href="https://certificats-attestations.afnor.org" :external="true">{{ __('Vérifier nos certificats AFNOR') }}</x-oic.button>
                    <a href="{{ route('transparency') }}" class="oic-btn oic-btn--secondary oic-btn--md button">{{ __('Code d’éthique et signalement') }}</a>
                </div>
            </div>
            <ul style="flex: 1 1 480px; min-width: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; list-style: none; margin: 0; padding: 0;">
                @foreach ($norms as $norm)
                    <li style="padding: 14px 16px; border-radius: var(--radius-md); display: flex; flex-direction: column; gap: 2px; {{ $norm['certified'] ? 'background: var(--bleu-brume); border: 2px solid var(--bleu);' : 'background: var(--surface-alt); border: 2px solid transparent;' }}">
                        <span class="body-strong" style="color: var(--bleu);">{{ $norm['code'] }}</span>
                        <span class="caption" style="color: var(--ink-muted);">{{ $norm['label'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
</div>
@endsection
