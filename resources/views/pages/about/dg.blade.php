{{--
    Mot du Directeur Général — version moderne. Source : docs/oic/maquette/MotDG.dc.html, habillée par theme-moderne.css.
    Texte fixe repris à l'identique ; bandeau sans photo (image="" dans la maquette). Styles : resources/css/oic/pages/about.css.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Mot du Directeur Général'))
@section('description', __('L’engagement de la Direction générale pour une logistique nationale moderne et durable au service des chargeurs.'))

@section('content')
<div class="apr" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('À propos')"
        :title="__('Mot du Directeur Général')"
        :lead="__('L’engagement de la Direction générale pour une logistique nationale moderne et durable au service des chargeurs.')"
    />

    <section style="padding: 72px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 56px; align-items: flex-start;">
            <aside style="flex: 0 1 320px; display: flex; flex-direction: column; gap: 20px; align-items: center; text-align: center;">
                <img src="{{ asset('images/oic/photos/dg-portrait.jpg') }}" alt="{{ __('M. SIDIBE Issoufou, Directeur Général de l’OIC') }}" style="width: 280px; height: 280px; border-radius: 50%; object-fit: cover; object-position: center top; border: 8px solid var(--surface); box-shadow: 0 0 0 3px var(--bleu); box-sizing: border-box; display: block;">
                <div>
                    <p class="h3" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ __('M. SIDIBE Issoufou') }}</p>
                    <p class="small" style="margin: 4px 0 0; color: var(--ink-muted);">{{ __('Directeur Général de l’Office Ivoirien des Chargeurs') }}</p>
                </div>
                <x-oic.flag-line width="160px" align="center" />
            </aside>

            <article style="flex: 1 1 560px; min-width: 0; display: flex; flex-direction: column; gap: 20px; max-width: 72ch; padding: clamp(24px, 4vw, 44px); border-radius: var(--radius-lg);">
                <p class="lead" style="margin: 0; color: var(--bleu-nuit);">{{ __('L’Office Ivoirien des Chargeurs, à travers son Plan Stratégique de Développement quinquennal 2025-2029, s’est engagé dans une perspective nouvelle avec pour vision d’« être le catalyseur d’une logistique nationale moderne et durable au service des chargeurs ».') }}</p>
                <p class="body" style="margin: 0;">{{ __('Les axes qui sous-tendent cette vision sont les acteurs de la logistique, les actionnaires, le personnel et les partenaires. Les valeurs d’équité, de professionnalisme, de respect, d’intégrité, de succès, de partage et de bien-être cadrent l’action commune vers l’accomplissement de cette vision.') }}</p>
                <p class="body" style="margin: 0;">{{ __('C’est fort de cela que la Direction générale, en collaboration avec les agents et les autres parties intéressées, s’est engagée à :') }}</p>
                <ul class="body" style="margin: 0; padding-left: 22px; display: flex; flex-direction: column; gap: 8px;">
                    <li>{{ __('disposer d’une gouvernance apte au pilotage et à la surveillance des activités ;') }}</li>
                    <li>{{ __('garantir une qualité de service, complétée par la sécurité de l’information, la maîtrise du numérique, le management des projets et la protection des données personnelles ;') }}</li>
                    <li>{{ __('assumer notre responsabilité sociétale, sociale, de santé et sécurité au travail et environnementale ;') }}</li>
                    <li>{{ __('et plus globalement démontrer notre performance, illustrée par le diagnostic de performance globale et durable réalisé chaque année depuis janvier 2018.') }}</li>
                </ul>
                <p class="body" style="margin: 0;">{{ __('Les leviers de notre réussite reposent essentiellement sur les chargeurs, les transitaires, les transporteurs, nos agents, nos partenaires techniques et financiers actuels et à venir, et les autorités. La collaboration et l’appui de chacun sont déterminants.') }}</p>
                <blockquote class="h3" style="margin: 8px 0 0; padding: 24px 28px; border-radius: var(--radius-lg); background: var(--surface-alt); color: var(--bleu); font-family: var(--font-display); font-weight: 400;">{{ __('« À tous, je renouvelle mes vœux de réussite et de succès collectif ! »') }}</blockquote>
                <p class="small" style="margin: 0; color: var(--ink-muted);">{{ __('Fait à Abidjan, le 25 février 2026 — extrait de l’engagement de la Direction générale (Manuel de management, version 20260112).') }}</p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px; padding-top: 8px;">
                    <a href="{{ route('about.values') }}" class="oic-btn oic-btn--primary oic-btn--md button">{{ __('Nos politiques') }}</a>
                    <a href="{{ route('about.missions') }}" class="oic-btn oic-btn--secondary oic-btn--md button">{{ __('Missions & Vision') }}</a>
                </div>
            </article>
        </div>
    </section>
</div>
@endsection
