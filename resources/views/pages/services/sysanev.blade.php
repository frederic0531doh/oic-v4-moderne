{{--
    SYSANEV — version moderne. Source : docs/oic/maquette/Sysanev.dc.html, habillée par theme-moderne.css.
    SYSANEV remplace le simulateur de coûts. Contenus : config/oic-content.php (« sysanev »), via ServiceController@sysanev.
    Styles inline repris à l'identique (theme-moderne.css s'appuie sur eux). Styles : resources/css/oic/pages/services.css.
    Questions fréquentes : accordéon Alpine (une question ouverte à la fois, la première au chargement, comme la maquette) ;
    sans JavaScript, toutes les réponses sont affichées.
--}}
@extends('layouts.oic-moderne')

@section('title', 'SYSANEV')
@section('description', 'Le Système d’Analyse et d’Évaluation des Opérations d’Importation : un outil moderne d’aide à la décision pour maîtriser et anticiper le coût de vos importations.')

@php
    $isExternal = $platformUrl !== '#';
    $audiences = ['Importateurs', 'Commissionnaires en douane', 'Institutions publiques', 'Banques', 'Organes de régulation'];
    $functions = [
        ['Prévoir', 'Prévision des importations pour planifier les approvisionnements.'],
        ['Évaluer', 'Évaluation des risques douaniers liés à une opération.'],
        ['Simuler', 'Simulation du coût total d’une importation, avant engagement.'],
        ['Optimiser', 'Optimisation des opérations commerciales et des stratégies d’achat.'],
    ];
@endphp

@section('content')
<div class="svc" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        crumb="Services"
        title="SYSANEV"
        lead="Le Système d’Analyse et d’Évaluation des Opérations d’Importation : un outil moderne d’aide à la décision pour maîtriser et anticiper le coût de vos importations."
        :image="asset('images/oic/photos/port-grue.jpg')"
    />

    <section style="padding: 64px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 48px; align-items: center;">
            <div style="flex: 1 1 560px; min-width: 0; display: flex; flex-direction: column; gap: 18px;">
                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    <x-oic.badge tone="info">Nouveau service</x-oic.badge>
                    <x-oic.badge tone="neutre" :icon="false">Lancé le 19 mai 2026 à Abidjan</x-oic.badge>
                </div>
                <h2 class="h2" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">Un espace d’intelligence économique pour les importateurs</h2>
                <p class="body" style="margin: 0;">SYSANEV aide les chargeurs, d’abord les importateurs, à piloter leur chaîne d’approvisionnement de façon efficace et rentable face à l’imprévisibilité des coûts d’importation. Il renforce la transparence de l’information et appuie les stratégies d’approvisionnement des entreprises.</p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    {{-- Plateforme externe : config('oic.platforms.sysanev') (« # » tant que l'OIC ne l'a pas fournie). --}}
                    <a href="{{ $platformUrl }}" @if ($isExternal) target="_blank" rel="noopener" @endif class="oic-btn oic-btn--accent oic-btn--lg button">Accéder à SYSANEV <span aria-hidden="true">↗</span>@if ($isExternal)<span class="oic-sr"> {{ __('oic.common.new_tab') }}</span>@endif</a>
                    <a href="{{ route('services.ticketing') }}" class="oic-btn oic-btn--secondary oic-btn--lg button">Demander une assistance</a>
                </div>
            </div>
            <div style="flex: 1 1 380px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px;">
                <div style="padding: 24px; border-radius: var(--radius-lg); background: var(--bleu-nuit); color: var(--on-inverse);"><p class="h4" style="margin: 0; font-family: var(--font-display);">Planification financière</p><p class="small" style="margin: 6px 0 0; color: var(--on-inverse-muted);">mieux anticipée</p></div>
                <div style="padding: 24px; border-radius: var(--radius-lg); background: var(--bleu-brume);"><p class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">Risque de variation des coûts</p><p class="small" style="margin: 6px 0 0; color: var(--ink-muted);">réduit</p></div>
                <div style="padding: 24px; border-radius: var(--radius-lg); background: var(--bleu-brume);"><p class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">Transparence</p><p class="small" style="margin: 6px 0 0; color: var(--ink-muted);">de l’information renforcée</p></div>
                <div style="padding: 24px; border-radius: var(--radius-lg); background: var(--bleu); color: var(--on-inverse);"><p class="h4" style="margin: 0; font-family: var(--font-display);">Compétitivité</p><p class="small" style="margin: 6px 0 0; color: var(--on-inverse-muted);">des importateurs accrue</p></div>
            </div>
        </div>
    </section>

    <section style="padding: 72px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 32px;">
            <x-oic.section-title number="4" strong="Quatre" light="fonctions" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
                @foreach ($functions as [$name, $text])
                    <div style="padding: 24px; background: var(--surface); border-radius: var(--radius-lg); border-top: 4px solid var(--orange); display: flex; flex-direction: column; gap: 8px;"><p class="h4" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ $name }}</p><p class="small" style="margin: 0;">{{ $text }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <section style="padding: 72px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 48px;">
            <div style="flex: 1 1 420px; min-width: 0; display: flex; flex-direction: column; gap: 20px;">
                <x-oic.section-title strong="Pour" light="qui ?" />
                <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 8px;">
                    @foreach ($audiences as $audience)
                        <li class="small" style="padding: 8px 14px; border-radius: var(--radius-pill); background: var(--bleu-brume); color: var(--bleu-nuit);">{{ $audience }}</li>
                    @endforeach
                </ul>
                <x-oic.section-title strong="Comment" light="y accéder ?" />
                <ol class="body" style="margin: 0; padding-left: 22px; display: flex; flex-direction: column; gap: 10px;">
                    <li>Créez votre compte sur la plateforme SYSANEV.</li>
                    <li>Renseignez votre opération d’importation.</li>
                    <li>Consultez l’analyse, la simulation de coût et l’évaluation des risques.</li>
                </ol>
                <p class="caption" style="margin: 0; color: var(--ink-muted);">[Parcours d’accès à confirmer par la DSI]</p>
            </div>
            <div x-data="{ open: 0, toggle(i) { this.open = this.open === i ? -1 : i } }" style="flex: 1 1 520px; min-width: 0; display: flex; flex-direction: column; gap: 12px;">
                <x-oic.section-title strong="Questions" light="fréquentes" />
                @foreach ($faq as $i => $q)
                    <div style="border: 1px solid var(--border); border-radius: var(--radius-md); background: var(--surface);">
                        <h3 style="margin: 0; font: inherit;">
                            <button type="button" id="sv-q-{{ $i }}" aria-controls="sv-a-{{ $i }}"
                                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" :aria-expanded="open === {{ $i }} ? 'true' : 'false'"
                                    @click="toggle({{ $i }})"
                                    class="body-strong" style="width: 100%; display: flex; justify-content: space-between; gap: 16px; padding: 16px 20px; border: 0; background: none; cursor: pointer; text-align: left; color: var(--bleu-nuit); font-family: var(--font-body);"><span>{{ $q['q'] }}</span><span aria-hidden="true" x-text="open === {{ $i }} ? '−' : '+'">{{ $i === 0 ? '−' : '+' }}</span></button>
                        </h3>
                        <div id="sv-a-{{ $i }}" role="region" aria-labelledby="sv-q-{{ $i }}" x-show="open === {{ $i }}">
                            <p class="small" style="margin: 0; padding: 0 20px 18px; color: var(--ink);">{{ $q['a'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
