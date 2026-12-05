{{--
    Séminaires & formations — catalogue. Source : docs/oic/maquette/Seminaires.dc.html, habillée par theme-moderne.css.
    Contenus : formations en base (Seminar::toPresentation()), publiées et à venir (administration › Séminaires),
    supports dans config/oic-content.php (« seminars »), via ServiceController@seminars. Styles : resources/css/oic/pages/services.css.
    Chaque carte mène à la fiche de la formation (seminars.show) et à sa page d'inscription (seminars.registration).
    Sans formation, le message de la v3 « Aucune session n’est programmée pour le moment. » remplace la liste.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Séminaires & formations'))
@section('description', __('L’OIC encadre les chargeurs et renforce leurs capacités par la formation continue, des ateliers et des colloques sur le commerce international, la logistique et le management.'))

@section('content')
<div class="svc" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Services')"
        :title="__('Séminaires & formations')"
        :lead="__('L’OIC encadre les chargeurs et renforce leurs capacités par la formation continue, des ateliers et des colloques sur le commerce international, la logistique et le management.')"
        :image="asset('images/oic/photos/seminaire-formation.jpg')"
    />

    <section style="padding: 64px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
            <x-oic.section-title :strong="__('Prochaines')" :light="__('sessions')">@if ($sessions !== []){{ __('Découvrez le programme de chaque formation, puis inscrivez-vous en ligne.') }}@endif</x-oic.section-title>

            @if ($sessions === [])
                <p class="body" style="margin: 0; color: var(--ink-muted);">{{ __('Aucune session n’est programmée pour le moment.') }}</p>
            @else
                <div class="sem-grid">
                    @foreach ($sessions as $s)
                        <article class="sem-card">
                            <img class="sem-card__img" src="{{ $s['image'] }}" alt="" loading="lazy">
                            <div class="sem-card__body">
                            <div style="display: flex; gap: 16px; align-items: flex-start;">
                                <div style="flex: none; width: 76px; text-align: center; padding: 8px 0; border-radius: var(--radius-md); background: var(--bleu-brume);">
                                    <p class="caption" style="margin: 0; color: var(--bleu); text-transform: uppercase;">{{ $s['month'] }}</p>
                                    <p class="stat" style="margin: 0; color: var(--bleu); font-family: var(--font-condensed); font-size: 32px; line-height: 36px;">{{ $s['day'] }}</p>
                                </div>
                                <div style="flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 6px;">
                                    <span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ $s['kind'] }} · {{ $s['place'] }}</span>
                                    <h3 class="h4" style="margin: 0; font-family: var(--font-display);"><a href="{{ $s['url'] }}" style="color: var(--bleu-nuit); text-decoration: none;">{{ $s['title'] }}</a></h3>
                                </div>
                            </div>
                            @if ($s['summary'] !== '')
                                <p class="small" style="margin: 0;">{{ $s['summary'] }}</p>
                            @endif
                            @if ($s['audience'] !== '')
                                <p class="small" style="margin: 0; color: var(--ink-muted);"><strong>{{ __('Public visé') }} :</strong> {{ $s['audience'] }}</p>
                            @endif
                            <div style="margin-top: auto; padding-top: 8px; display: flex; flex-wrap: wrap; gap: 10px;">
                                <a href="{{ $s['url'] }}" class="oic-btn oic-btn--secondary oic-btn--sm button">{{ __('Voir le programme') }}<span class="oic-sr"> : {{ $s['title'] }}</span></a>
                                <a href="{{ $s['register_url'] }}" class="oic-btn oic-btn--primary oic-btn--sm button">{{ __('S’inscrire') }}<span class="oic-sr"> : {{ $s['title'] }}</span></a>
                            </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if (collect($sessions)->contains('dated', false))
                    <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('[Calendrier et lieux à fournir par la DACCSL]') }}</p>
                @endif
            @endif
        </div>
    </section>

    @if ($sessions !== [])
        <section style="padding: 0 24px 64px;">
            <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
                <x-oic.section-title :strong="__('Comment')" :light="__('s’inscrire')" />
                <ol class="sem-steps">
                    @foreach ([
                        [__('Choisissez une formation'), __('Consultez sa fiche : objectifs, programme, dates et lieu.')],
                        [__('Remplissez le formulaire'), __('Indiquez vos coordonnées sur la page d’inscription de la formation.')],
                        [__('Recevez la confirmation'), __('Un numéro de demande s’affiche, puis l’OIC vous confirme votre inscription par e-mail.')],
                    ] as $i => [$stepTitle, $stepText])
                        <li>
                            <span class="sem-steps__num" aria-hidden="true">{{ $i + 1 }}</span>
                            <div>
                                <p class="body-strong" style="margin: 0; color: var(--bleu-nuit);">{{ $stepTitle }}</p>
                                <p class="small" style="margin: 4px 0 0; color: var(--ink-muted);">{{ $stepText }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    <section style="padding: 64px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
            <x-oic.section-title :strong="__('Supports')" :light="__('à télécharger')" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(300px, 100%), 1fr)); gap: 16px;">
                @foreach ($materials as $m)
                    {{-- Supports à fournir par l'OIC : le lien mène au Centre de documentation. --}}
                    <a href="{{ route('resources.docs') }}" style="display: flex; gap: 12px; align-items: center; padding: 18px; background: var(--surface); border-radius: var(--radius-md); text-decoration: none; color: var(--ink);"><span class="caption" style="padding: 4px 8px; border-radius: var(--radius-sm); background: var(--bleu-brume); color: var(--bleu);">{{ $m['format'] }}</span><span class="small">{{ $m['name'] }}</span></a>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
