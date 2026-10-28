{{--
    Informations légales — version moderne. Source : docs/oic/maquette/Legal.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« legal », repris de la v3) ; coordonnées insérées depuis config/oic.php
    par PageController@legal. Styles : resources/css/oic/pages/institution.css.

    Rubriques : liens vers /informations-legales/{section} (fonctionnent sans JavaScript) ; avec Alpine, la rubrique
    change sur place et l'adresse est mise à jour (history.replaceState), comme la v3.
    ISO 27701 : référentiel cité par la politique de confidentialité (pas une certification).
--}}
@extends('layouts.oic-moderne')

@section('title', __('Informations légales'))
@section('description', __('Mentions légales, politique de confidentialité, conditions générales d’utilisation et gestion des cookies du site oic.ci.'))

@section('content')
<div class="pg" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Informations légales')"
        :title="__('Informations légales')"
        :lead="__('Mentions légales, politique de confidentialité, conditions générales d’utilisation et gestion des cookies du site oic.ci.')"
    />

    <section style="padding: 72px 24px 96px;">
        <div x-data="{ section: @js($section) }" style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 40px; align-items: flex-start;">
            <nav aria-label="{{ __('Rubriques') }}" style="flex: 1 1 240px; min-width: 0; display: flex; flex-direction: column; gap: 6px;">
                @foreach ($documents as $slug => $document)
                    @php($url = route('legal', ['section' => $slug]))
                    <a href="{{ $url }}" class="body pg-legal-tab"
                       @if ($slug === $section) aria-current="page" @endif
                       :aria-current="section === @js($slug) ? 'page' : null"
                       @click.prevent="section = @js($slug); history.replaceState(null, '', @js($url))">{{ $document['label'] }}</a>
                @endforeach
            </nav>
            @foreach ($documents as $slug => $document)
                <article id="{{ $slug }}" x-show="section === @js($slug)" style="flex: 999 1 560px; min-width: 0; max-width: 76ch; padding: clamp(24px, 4vw, 48px); border: 1px solid var(--border); border-radius: var(--radius-lg); transform: none;{{ $slug !== $section ? ' display: none;' : '' }}">
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <h2 class="h2" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ $document['title'] }}</h2>
                        <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('Dernière mise à jour : :date', ['date' => $updatedAt]) }}</p>
                        @foreach ($document['sections'] as $part)
                            <section style="display: flex; flex-direction: column; gap: 8px;">
                                <h3 class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ $part['heading'] }}</h3>
                                <p class="body" style="margin: 0;">{{ $part['text'] }}</p>
                            </section>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</div>
@endsection
