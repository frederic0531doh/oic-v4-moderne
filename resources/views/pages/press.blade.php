{{--
    Espace presse — version moderne. Source : docs/oic/maquette/Presse.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« press », repris de la v3), via PageController@press ; téléphone : config/oic.php.
    Styles : resources/css/oic/pages/institution.css.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Espace presse'))
@section('description', __('Communiqués, dossiers de presse, photos et logos officiels de l’OIC à disposition des journalistes.'))

@section('content')
<div class="pg" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Espace presse')"
        :title="__('Espace presse')"
        :lead="__('Communiqués, dossiers de presse, photos et logos officiels de l’OIC à disposition des journalistes.')"
    />

    <section style="padding: 56px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 40px; align-items: flex-start;">
            <div style="flex: 1 1 640px; min-width: 0; display: flex; flex-direction: column; gap: 16px;">
                <x-oic.section-title :strong="__('Communiqués')" :light="__('de presse')" />
                @foreach ($releases as $release)
                    <div style="display: flex; flex-wrap: wrap; gap: 16px; align-items: center; justify-content: space-between; padding: 18px 20px; border: 1px solid var(--border); border-radius: var(--radius-md);">
                        <div style="flex: 1 1 360px; min-width: 0;"><p class="caption" style="margin: 0; color: var(--ink-muted);">{{ $release['date'] }}</p><p class="body-strong" style="margin: 2px 0 0; color: var(--bleu-nuit);">{{ $release['title'] }}</p></div>
                        <a href="{{ $release['url'] }}" class="oic-btn oic-btn--secondary oic-btn--sm button">{{ __('PDF') }}<span class="oic-sr"> — {{ $release['title'] }}</span></a>
                    </div>
                @endforeach
            </div>
            <aside style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 16px;">
                <div style="padding: 24px; border-radius: var(--radius-lg); background: var(--bleu-nuit); color: var(--on-inverse); display: flex; flex-direction: column; gap: 8px;">
                    <p class="h4" style="margin: 0; font-family: var(--font-display);">{{ __('Contact presse') }}</p>
                    <p class="small" style="margin: 0; color: var(--on-inverse-muted);">{{ $pressContact }}</p>
                    <p class="small" style="margin: 0;">{{ $pressEmail }} · <a href="tel:{{ config('oic.contact.phone_href') }}" style="color: inherit; text-decoration: none;">{{ $pressPhone }}</a></p>
                </div>
                <div style="padding: 24px; border-radius: var(--radius-lg); border: 1px solid var(--border); display: flex; flex-direction: column; gap: 12px;">
                    <p class="h4" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('Dossier de presse') }}</p>
                    <p class="small" style="margin: 0; color: var(--ink-muted);">{{ __('Présentation de l’OIC, chiffres clés, services et PSD 2025-2029.') }}</p>
                    <a href="{{ $pressKitUrl }}" class="oic-btn oic-btn--primary oic-btn--sm button" style="align-self: flex-start;">{{ __('Télécharger (PDF)') }}</a>
                </div>
            </aside>
        </div>
    </section>

    <section id="logos" style="padding: 64px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
            <x-oic.section-title :strong="__('Logos')" :light="__('officiels')" />
            <p class="small" style="margin: 0; color: var(--ink-muted); max-width: 72ch;">{{ __('Utilisez uniquement ces fichiers, sans les modifier, en respectant la zone de sécurité et une largeur minimale de 60 px à l’écran (charte graphique de l’OIC).') }}</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr)); gap: 20px;">
                @foreach ($logos as $logo)
                    <div style="border-radius: var(--radius-lg); overflow: hidden; background: var(--surface); border: 1px solid var(--border);">
                        <div style="height: 180px; display: flex; align-items: center; justify-content: center; padding: 24px; background: {{ $logo['inverse'] ? 'var(--bleu-nuit)' : 'var(--surface)' }};"><img src="{{ $logo['file'] }}" alt="{{ $logo['alt'] }}" style="max-height: 120px; max-width: 100%;"></div>
                        <div style="padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;"><span class="small">{{ $logo['label'] }}</span><a href="{{ $logo['file'] }}" class="caption" download>{{ $logo['format'] }}<span class="oic-sr"> — {{ $logo['label'] }}</span></a></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section style="padding: 64px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
            <x-oic.section-title :strong="__('Galerie')" :light="__('photos et vidéos')" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 16px;">
                @foreach ($photos as $photo)
                    <figure style="margin: 0; display: flex; flex-direction: column; gap: 6px;"><img src="{{ $photo['file'] }}" alt="{{ $photo['alt'] }}" style="width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: var(--radius-md);"><figcaption class="caption" style="color: var(--ink-muted);">{{ $photo['alt'] }}</figcaption></figure>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
