{{--
    Histoire & Chiffres clés — version moderne. Source : docs/oic/maquette/Histoire.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« history »), via AboutController@history.
    Film institutionnel (x-oic.video, « history.film ») avant la frise, comme dans la v3.
    Frise verticale : composant OIC.Timeline dans .hist-v (styles du <helmet> repris dans resources/css/oic/pages/about.css ;
    apparition au défilement en CSS seul, coupée si prefers-reduced-motion).
--}}
@extends('layouts.oic-moderne')

@section('title', __('Histoire & Chiffres clés'))
@section('description', __('Plus de 55 ans au service des opérateurs économiques de la chaîne des transports, du Conseil Ivoirien des Chargeurs de 1969 à SYSANEV en 2026.'))

@section('content')
<div class="apr" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('À propos')"
        :title="__('Histoire & Chiffres clés')"
        :lead="__('Plus de 55 ans au service des opérateurs économiques de la chaîne des transports, du Conseil Ivoirien des Chargeurs de 1969 à SYSANEV en 2026.')"
        :image="asset('images/oic/photos/port-abidjan.jpg')"
    />

    <section style="padding: 72px 24px 0;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 40px; align-items: center;">
            <div style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 18px;">
                <x-oic.section-title :strong="__('Film')" :light="__('institutionnel')" />
                <p class="body" style="margin: 0;">{{ $film['lead'] }}</p>
            </div>
            <x-oic.video :src="$film['src']" :title="$film['title']" :duration="$film['duration']" :poster="$film['poster']" :captions="$film['captions']" style="flex: 2 1 560px; min-width: 0;" />
        </div>
    </section>

    <section style="padding: 72px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 40px;">
            <x-oic.section-title :strong="__('Les grandes')" :light="__('étapes')">{{ __('De la CNUCED de 1968 au lancement de SYSANEV en 2026, l’histoire de l’OIC en neuf dates.') }}</x-oic.section-title>
            <div class="hist-v"><x-oic.timeline :items="$timeline" /></div>
        </div>
    </section>

    <section style="padding: 80px 24px; background: var(--surface-inverse); position: relative; overflow: hidden;">
        <img src="{{ asset('images/oic/motifs/motif-transports-blanc.svg') }}" alt="" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.08;">
        <div style="position: relative; max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 40px;">
            <x-oic.section-title :strong="__('Chiffres')" :light="__('clés')" :inverse="true" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px;">
                @foreach ($stats as $stat)
                    <x-oic.stat-tile :inverse="true" :value="$stat['value']" :unit="$stat['unit']" :label="$stat['label']" />
                @endforeach
            </div>
        </div>
    </section>

    <section style="padding: 80px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 32px;">
            <x-oic.section-title :strong="__('Distinctions')" :light="__('d’octobre 2024')" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
                @foreach ($awards as $award)
                    <div style="padding: 28px; border-radius: var(--radius-lg); background: {{ $award['featured'] ? 'var(--bleu-brume)' : 'var(--surface-alt)' }}; display: flex; flex-direction: column; gap: 8px;"><span class="eyebrow" style="color: {{ $award['featured'] ? 'var(--bleu)' : 'var(--ink-muted)' }}; text-transform: uppercase;">{{ $award['rank'] }}</span><p class="h4" style="margin: 0; font-family: var(--font-display); color: var(--bleu-nuit);">{{ $award['title'] }}</p>@if ($award['note'])<p class="small" style="margin: 0; color: var(--ink-muted);">{{ $award['note'] }}</p>@endif</div>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
