{{--
    Missions & Vision — version moderne. Source : docs/oic/maquette/Missions.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« missions »), via AboutController@missions. Styles : resources/css/oic/pages/about.css.
    Styles inline repris à l'identique (theme-moderne.css s'appuie sur eux : cartes, filets dégradés, apparition).
--}}
@extends('layouts.oic-moderne')

@section('title', __('Missions & Vision'))
@section('description', __('Premier conseil des chargeurs créé en Afrique au sud du Sahara, l’OIC représente et défend les intérêts des importateurs et exportateurs, utilisateurs des services de transport.'))

@section('content')
<div class="apr" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('À propos')"
        :title="__('Missions & Vision')"
        :lead="__('Premier conseil des chargeurs créé en Afrique au sud du Sahara, l’OIC représente et défend les intérêts des importateurs et exportateurs, utilisateurs des services de transport.')"
        :image="asset('images/oic/photos/corridor-rail-route.jpg')"
    />

    <section style="padding: 72px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 48px;">
            <div style="flex: 1 1 560px; min-width: 0; display: flex; flex-direction: column; gap: 20px;">
                <x-oic.section-title :strong="__('Qui')" :light="__('sommes-nous ?')" />
                <p class="body" style="margin: 0;">{{ __('L’Office Ivoirien des Chargeurs est un conseil de chargeurs : un organisme qui représente et défend les intérêts des importateurs et exportateurs, utilisateurs des services de transport, dans l’acheminement de leurs marchandises.') }}</p>
                <p class="body" style="margin: 0;">{{ __('Créé en juin 1969 sous le nom de Conseil Ivoirien des Chargeurs (CIC), en application des recommandations de la deuxième CNUCED tenue à New Delhi en 1968, il devient l’Office Ivoirien des Chargeurs en 1975. Depuis le 28 mars 2024, l’OIC est une société anonyme à participation financière publique majoritaire.') }}</p>
                <p class="body" style="margin: 0;">{{ __('Fin 2024, l’OIC s’est doté de son deuxième Plan Stratégique de Développement (PSD), qui couvre la période 2025-2029 et fixe sa vision et ses nouvelles ambitions.') }}</p>
            </div>
            <aside aria-label="{{ __('L’OIC en bref') }}" style="flex: 1 1 340px; min-width: 0; padding: 32px; border-radius: var(--radius-lg); background: var(--surface-alt); display: flex; flex-direction: column; gap: 20px;">
                <p class="eyebrow" style="margin: 0; color: var(--ink-muted); text-transform: uppercase;">{{ __('L’OIC en bref') }}</p>
                @foreach ($facts as $fact)
                    <div><p class="small" style="margin: 0; color: var(--ink-muted);">{{ $fact['label'] }}</p><p class="body-strong" style="margin: 0;">{{ $fact['value'] }}</p></div>
                @endforeach
            </aside>
        </div>
    </section>

    <x-oic.quote :author="__('Vision de l’OIC')" :role="__('Plan Stratégique de Développement 2025-2029')">{{ __('Être le catalyseur d’une logistique nationale moderne et durable au service des chargeurs.') }}</x-oic.quote>

    <section style="padding: 80px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 40px;">
            <x-oic.section-title number="5" :strong="__('Nos cinq')" :light="__('missions')" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 24px;">
                @foreach ($missions as $i => $mission)
                    <article style="padding: 28px; border: 1px solid var(--border); border-radius: var(--radius-lg); display: flex; flex-direction: column; gap: 12px;">
                        <span class="stat" style="color: var(--bleu-pale); font-family: var(--font-condensed);" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                        <h3 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ $mission['title'] }}</h3>
                        <ul class="small" style="margin: 0; padding-left: 18px; color: var(--ink-muted);">
                            @foreach ($mission['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section style="padding: 80px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 40px;">
            <x-oic.section-title :strong="__('Les axes')" :light="__('du PSD 2025-2029')">{{ __('Quatre axes sous-tendent la vision et se déclinent en 5 orientations stratégiques et 42 objectifs opérationnels.') }}</x-oic.section-title>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px;">
                @foreach ($axes as $axis)
                    <div style="padding: 24px; background: var(--surface); border-radius: var(--radius-lg); border-top: 4px solid var(--bleu); display: flex; flex-direction: column; gap: 8px;"><p class="h4" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ $axis['name'] }}</p><p class="small" style="margin: 0;">{{ $axis['text'] }}</p></div>
                @endforeach
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                <a href="{{ route('about.values') }}" class="oic-btn oic-btn--primary oic-btn--md button">{{ __('Nos valeurs et engagements') }}</a>
                <a href="{{ route('about.governance') }}" class="oic-btn oic-btn--secondary oic-btn--md button">{{ __('Notre gouvernance') }}</a>
            </div>
        </div>
    </section>
</div>
@endsection
