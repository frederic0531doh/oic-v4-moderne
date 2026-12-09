{{--
    Fiche d'une formation (Services › Séminaires & formations › formation), d'après le catalogue Seminaires.dc.html.
    Contenu : Seminar::toDetail() via ServiceController@seminar (formation publiée, 404 sinon). Styles : services.css (.sem-*).
    Image de la formation dans le bandeau ; galerie « En images » si des photos ont été ajoutées.
    Problématique (résumé), présentation, objectifs et programme se saisissent dans l'administration › Séminaires ;
    objectifs et programme vides affichent leur emplacement entre crochets, la présentation vide est omise.
    Le programme s'affiche par journée (« Jour 1 — 6 heures »), comme sur les fiches des modules de l'OIC. Le bouton « S'inscrire » mène à la page d'inscription (seminars.registration) ;
    une formation passée reste consultable, avec la mention « Inscriptions closes ».
--}}
@extends('layouts.oic-moderne')

@section('title', $seminar['title'])
@section('description', $seminar['summary'] !== '' ? $seminar['summary'] : __('Séminaires & formations').' — '.$seminar['title'])

@section('content')
<div class="svc" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Séminaires & formations')"
        :title="$seminar['title']"
        :lead="$seminar['description'][0] ?? null"
        :image="$seminar['image']"
    />

    <section style="padding: 48px 24px 72px;">
        <div style="max-width: 1200px; margin: 0 auto 24px;">
            <a href="{{ route('services.seminars') }}" class="small">← {{ __('Toutes les formations') }}</a>
        </div>

        <div class="sem-layout">
            <div class="sem-main">
                <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                    @if ($seminar['module'] !== null)
                        <x-oic.badge tone="info" :icon="false">{{ __('Module :number', ['number' => $seminar['module']]) }}</x-oic.badge>
                    @else
                        <x-oic.badge tone="info" :icon="false">{{ $seminar['kind'] }}</x-oic.badge>
                    @endif
                    @if ($seminar['axis_label'] !== null)
                        <x-oic.badge tone="neutre" :icon="false">{{ $seminar['axis_label'] }}</x-oic.badge>
                    @endif
                    @if ($seminar['closed'])
                        <x-oic.badge tone="neutre" :icon="false">{{ __('Inscriptions closes') }}</x-oic.badge>
                    @endif
                </div>

                @if ($seminar['summary'] !== '')
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <x-oic.section-title :strong="__('Problématique')" />
                        <p class="body sem-problem">{{ $seminar['summary'] }}</p>
                    </div>
                @endif

                @php($overview = array_slice($seminar['description'], 1))
                @if ($overview !== [] || $seminar['audience'] !== '')
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <x-oic.section-title :strong="__('Présentation')" />
                        @foreach ($overview as $paragraph)
                            <p class="body" style="margin: 0;">{{ $paragraph }}</p>
                        @endforeach
                        @if ($seminar['audience'] !== '')
                            <p class="body" style="margin: 0;"><strong style="color: var(--bleu-nuit);">{{ __('Public visé') }} :</strong> {{ $seminar['audience'] }}</p>
                        @endif
                    </div>
                @endif

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <x-oic.section-title :strong="__('Objectifs')" :light="__('pédagogiques')" />
                    @if ($seminar['objectives'] !== [])
                        <ul class="sem-list body">
                            @foreach ($seminar['objectives'] as $objective)
                                <li>{{ $objective }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="body" style="margin: 0; color: var(--ink-muted);">{{ __('[Objectifs à fournir par la DACCSL]') }}</p>
                    @endif
                </div>

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <x-oic.section-title :strong="__('Programme')" />
                    @if (collect($seminar['program'])->contains(fn (array $day): bool => $day['day'] !== null))
                        <div class="sem-days">
                            @foreach ($seminar['program'] as $day)
                                <section class="sem-day">
                                    @if ($day['day'] !== null)
                                        <h3 class="sem-day__title">{{ $day['day'] }}</h3>
                                    @endif
                                    <ol class="sem-program small">
                                        @foreach ($day['items'] as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ol>
                                </section>
                            @endforeach
                        </div>
                    @elseif ($seminar['program'] !== [])
                        <ol class="sem-program body">
                            @foreach ($seminar['program'] as $day)
                                @foreach ($day['items'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            @endforeach
                        </ol>
                    @else
                        <p class="body" style="margin: 0; color: var(--ink-muted);">{{ __('[Programme détaillé à fournir par la DACCSL]') }}</p>
                    @endif
                </div>

                @if ($seminar['gallery'] !== [])
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <x-oic.section-title :strong="__('En')" :light="__('images')" />
                        <ul class="sem-gallery" role="list" style="list-style: none; margin: 0; padding: 0;">
                            @foreach ($seminar['gallery'] as $i => $photo)
                                <li>
                                    <a href="{{ $photo }}" target="_blank" rel="noopener">
                                        <img src="{{ $photo }}" alt="{{ __('Photo :number de la formation « :title »', ['number' => $i + 1, 'title' => $seminar['title']]) }}" loading="lazy">
                                        <span class="oic-sr">{{ __('(agrandir, nouvel onglet)') }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <aside class="sem-aside" aria-labelledby="sem-infos">
                <h2 id="sem-infos" class="h4" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('Informations pratiques') }}</h2>
                @include('pages.services.partials.seminar-facts', ['seminar' => $seminar])
                @if ($seminar['closed'])
                    <x-oic.notice tone="info" :title="__('Inscriptions closes')">{{ __('Cette session est passée. Consultez les prochaines sessions de formation.') }}</x-oic.notice>
                    <a href="{{ route('services.seminars') }}" class="oic-btn oic-btn--secondary oic-btn--md button">{{ __('Voir les prochaines sessions') }}</a>
                @else
                    <a href="{{ $seminar['register_url'] }}" class="oic-btn oic-btn--primary oic-btn--md button" style="justify-content: center;">{{ __('S’inscrire à cette formation') }} <x-oic.icon name="arrow-right" :size="18" /></a>
                    <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('Vous recevrez une confirmation par e-mail, puis une attestation de participation à l’issue de la session.') }}</p>
                @endif
            </aside>
        </div>
    </section>
</div>
@endsection
