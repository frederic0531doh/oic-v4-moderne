{{--
    Partenaires & Institutions — version moderne. Source : docs/oic/maquette/Partenaires.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« partners »), via AboutController@partners. Styles : resources/css/oic/pages/about.css.
    Cartes : la maquette pointe vers href="#". Tant que l'URL d'un partenaire n'est pas fournie (« url » = null), la carte est
    rendue en <div> (mêmes styles) plutôt qu'en lien vide. Logos : 8 fournis ; les 10 autres partenaires affichent leur sigle.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Partenaires & Institutions'))
@section('description', __('L’OIC agit avec les ports, les administrations, le patronat et les organisations de transporteurs pour fluidifier la chaîne logistique ivoirienne.'))

@section('content')
<div class="apr" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('À propos')"
        :title="__('Partenaires & Institutions')"
        :lead="__('L’OIC agit avec les ports, les administrations, le patronat et les organisations de transporteurs pour fluidifier la chaîne logistique ivoirienne.')"
        :image="asset('images/oic/photos/abidjan-multimodal.jpg')"
    />

    <section style="padding: 72px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 40px;">
            <x-oic.section-title number="18" :strong="__('Partenaires')" :light="__('et institutions')">{{ __('Relations pilotées par la Direction générale et coordonnées par un plan de communication.') }}</x-oic.section-title>
            <ul style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; list-style: none; margin: 0; padding: 0;">
                @foreach ($partners as $partner)
                    @php($tag = $partner['url'] ? 'a' : 'div')
                    <li style="display: flex;">
                        <{{ $tag }} @if ($partner['url']) href="{{ $partner['url'] }}" target="_blank" rel="noopener" @endif style="flex: 1; display: flex; flex-direction: column; gap: 12px; padding: 16px; border: 1px solid var(--border); border-radius: var(--radius-lg); text-decoration: none; color: var(--ink); background: var(--surface);">
                            <span style="height: 112px; border-radius: var(--radius-md); background: var(--blanc); display: flex; align-items: center; justify-content: center; padding: 8px; box-sizing: border-box; border: 1px solid var(--surface-alt);">
                                @if ($partner['logo'])
                                    <img src="{{ $partner['logo'] }}" alt="{{ __('Logo :name', ['name' => $partner['name']]) }}" style="max-width: 100%; max-height: 96px; object-fit: contain;">
                                @else
                                    <span aria-hidden="true" style="color: var(--bleu-nuit); font-family: var(--font-condensed); font-weight: 800; font-size: 26px;">{{ $partner['code'] }}</span>
                                @endif
                            </span>
                            <span class="small" style="color: var(--ink);">{{ $partner['name'] }}@if ($partner['url'])<span class="oic-sr"> {{ __('oic.common.new_tab') }}</span>@endif</span>
                        </{{ $tag }}>
                    </li>
                @endforeach
            </ul>
            <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('Les sigles restants seront remplacés par les logos officiels transmis par chaque partenaire.') }}</p>
        </div>
    </section>

    <section style="padding: 72px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr)); gap: 32px;">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <x-oic.section-title :strong="__('Partenaires')" :light="__('opérationnels')" />
                <div style="padding: 24px; background: var(--surface); border-radius: var(--radius-lg); display: flex; gap: 16px; align-items: flex-start;"><span aria-hidden="true" style="flex: none; width: 56px; height: 56px; border-radius: var(--radius-md); background: var(--bleu-brume); color: var(--bleu); display: grid; place-items: center; font-family: var(--font-condensed); font-weight: 800;">{{ __('SGS') }}</span><div><p class="body-strong" style="margin: 0; color: var(--bleu-nuit);">{{ __('SGS — gestion du BSC') }}</p><p class="small" style="margin: 4px 0 0; color: var(--ink-muted);">{{ __('Accompagnement technique et maintenance de la plateforme BSC.') }}</p></div></div>
                <div style="padding: 24px; background: var(--surface); border-radius: var(--radius-lg); display: flex; gap: 16px; align-items: flex-start;"><span aria-hidden="true" style="flex: none; width: 56px; height: 56px; border-radius: var(--radius-md); background: var(--bleu-brume); color: var(--bleu); display: grid; place-items: center; font-family: var(--font-condensed); font-weight: 800; font-size: 13px;">{{ __('COCCYX') }}</span><div><p class="body-strong" style="margin: 0; color: var(--bleu-nuit);">{{ __('COCCYX — gestion du DUT') }}</p><p class="small" style="margin: 4px 0 0; color: var(--ink-muted);">{{ __('Mise à disposition et maintenance de la plateforme d’édition des DUT.') }}</p></div></div>
            </div>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <x-oic.section-title :strong="__('Réseau')" :light="__('africain')" />
                <div style="padding: 28px; background: var(--bleu-nuit); color: var(--on-inverse); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 10px;">
                    <p class="h3" style="margin: 0; font-family: var(--font-display);">{{ __('UCCA') }}</p>
                    <p class="body" style="margin: 0;">{{ __('L’OIC est membre de l’Union des Conseils des Chargeurs Africains, aux côtés des conseils de chargeurs du continent.') }}</p>
                </div>
                <div style="padding: 24px; background: var(--surface); border-radius: var(--radius-lg);">
                    <p class="body-strong" style="margin: 0; color: var(--bleu-nuit);">{{ __('Partenaires réglementaires et normatifs') }}</p>
                    <p class="small" style="margin: 4px 0 0; color: var(--ink-muted);">{{ __('Institutionnels, qualité, sécurité de l’information, réglementaire et données personnelles : suivis par le Département juridique.') }}</p>
                </div>
                <div><a href="{{ route('contact.index') }}" class="oic-btn oic-btn--primary oic-btn--md button">{{ __('Devenir partenaire') }}</a></div>
            </div>
        </div>
    </section>
</div>
@endsection
