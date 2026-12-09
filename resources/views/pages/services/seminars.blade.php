{{--
    Séminaires & formations — catalogue. Source : docs/oic/maquette/Seminaires.dc.html, habillée par theme-moderne.css.
    Contenus : formations en base (Seminar::toPresentation()), publiées et à venir (administration › Séminaires),
    regroupées par axe de formation (« groups » : Axe 01 à Axe 05, puis les sessions hors catalogue), avec une navigation
    par axe ; contacts et supports dans config/oic-content.php (« seminars »), via ServiceController@seminars.
    Styles : resources/css/oic/pages/services.css. Pas de trans_choice : sans fr.json, il prendrait le texte anglais (fallback_locale). Un module sans date affiche son numéro à la place de la date.
    Chaque carte mène à la fiche de la formation (seminars.show) et à sa page d'inscription (seminars.registration).
    Vidéo de présentation du catalogue 2026-2028 (x-oic.video, « seminars.video ») avant le catalogue.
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

    <section style="padding: 64px 24px 0;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 40px; align-items: center;">
            <div style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 18px;">
                <x-oic.section-title :strong="__('Catalogue')" :light="__('2026-2028 en vidéo')" />
                <p class="body" style="margin: 0;">{{ $video['lead'] }}</p>
            </div>
            <x-oic.video :src="$video['src']" :title="$video['title']" :duration="$video['duration']" :poster="$video['poster']" :captions="$video['captions']" style="flex: 2 1 560px; min-width: 0;" />
        </div>
    </section>

    <section style="padding: 64px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 32px;">
            <x-oic.section-title :strong="__('Catalogue')" :light="__('des formations')">@if ($sessions !== []){{ count($sessions) === 1 ? __('1 formation. Découvrez son programme, puis inscrivez-vous en ligne.') : __(':count formations. Découvrez le programme de chacune, puis inscrivez-vous en ligne.', ['count' => count($sessions)]) }}@endif</x-oic.section-title>

            @if ($sessions === [])
                <p class="body" style="margin: 0; color: var(--ink-muted);">{{ __('Aucune session n’est programmée pour le moment.') }}</p>
            @else
                @if (count($groups) > 1)
                    <nav class="sem-axes" aria-label="{{ __('Axes de formation') }}">
                        <ul role="list">
                            @foreach ($groups as $group)
                                <li>
                                    <a href="#{{ $group['id'] }}">
                                        @if ($group['number'])<span class="sem-axes__num">{{ __('Axe :number', ['number' => $group['number']]) }}</span>@endif
                                        <span>{{ $group['name'] }}</span>
                                        <span class="sem-axes__count">{{ count($group['sessions']) }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                @endif

                @foreach ($groups as $group)
                    <section id="{{ $group['id'] }}" class="sem-axis" aria-labelledby="{{ $group['id'] }}-title">
                        <header class="sem-axis__head">
                            @if ($group['number'])<span class="sem-axis__num">{{ __('Axe :number', ['number' => $group['number']]) }}</span>@endif
                            <h2 id="{{ $group['id'] }}-title" class="h3" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ $group['name'] }}</h2>
                            <span class="caption" style="color: var(--ink-muted);">{{ count($group['sessions']) === 1 ? __('1 module') : __(':count modules', ['count' => count($group['sessions'])]) }}</span>
                        </header>
                        <div class="sem-grid">
                            @foreach ($group['sessions'] as $s)
                                @php
                                    // Module sans date : son numéro remplace la date ; le lieu (« À préciser ») est omis.
                                    $showsModuleTag = ! $s['dated'] && $s['module'] !== null;
                                    $eyebrow = collect([
                                        $s['module'] !== null && ! $showsModuleTag ? __('Module :number', ['number' => $s['module']]) : $s['kind'],
                                        $showsModuleTag ? null : $s['place'],
                                        $s['duration'] ?: null,
                                    ])->filter()->implode(' · ');
                                @endphp
                                <article class="sem-card">
                                    <img class="sem-card__img" src="{{ $s['image'] }}" alt="" loading="lazy">
                                    <div class="sem-card__body">
                                    <div style="display: flex; gap: 16px; align-items: flex-start;">
                                        <div class="sem-card__tag">
                                            <p class="caption" style="margin: 0; text-transform: uppercase;">{{ $showsModuleTag ? __('Module') : $s['month'] }}</p>
                                            <p class="sem-card__tag-num">{{ $showsModuleTag ? $s['module'] : $s['day'] }}</p>
                                        </div>
                                        <div style="flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 6px;">
                                            <span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ $eyebrow }}</span>
                                            <h3 class="h4" style="margin: 0; font-family: var(--font-display);"><a href="{{ $s['url'] }}" style="color: var(--bleu-nuit); text-decoration: none;">{{ $s['title'] }}</a></h3>
                                        </div>
                                    </div>
                                    @if ($s['summary'] !== '')
                                        <p class="small sem-card__summary" style="margin: 0;">{{ $s['summary'] }}</p>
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
                    </section>
                @endforeach

                @if (collect($sessions)->contains('dated', false))
                    <x-oic.notice tone="info" :title="__('Inscriptions & renseignements')">
                        {{ __('Les dates, lieux et tarifs des sessions sont à préciser. Inscrivez-vous en ligne pour être informé de la programmation, ou contactez l’OIC') }} :
                        @foreach ($contact['phones'] as $phone)
                            <a href="tel:{{ preg_replace('/[^+\d]/', '', $phone) }}" style="white-space: nowrap;">{{ $phone }}</a>@if (! $loop->last) / @endif
                        @endforeach
                    </x-oic.notice>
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
