{{--
    FAQ & Tutoriels — version moderne. Source : docs/oic/maquette/Faq.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« faq », repris de la v3), via ResourceController@faq.
    Styles : resources/css/oic/pages/resources.css.

    Thèmes : Alpine (oicTabs, équivalent de this.state.cat) ; accordéon comme sur SYSANEV (une question ouverte à la fois,
    la première du thème à l'ouverture). Recherche : filtrage pendant la saisie sur tous les thèmes (comme la v3).
    Sans JavaScript, ?theme= et ?q= sont traités par le contrôleur, et toutes les réponses du thème affiché sont lisibles.
    Tutoriels vidéo (comme la v3) : film institutionnel, vidéo du code d'éthique (dès que « transparency.ethics_video » existe)
    et tutoriels fournis (« src ») lus avec x-oic.video ; les tutoriels sans « src » restent en liste simple, « à produire ».
--}}
@extends('layouts.oic-moderne')

@section('title', __('FAQ & Tutoriels'))
@section('description', __('Les réponses aux questions les plus fréquentes sur nos services, et des tutoriels vidéo pour réaliser vos démarches pas à pas.'))

@php
    $slugs = array_column($themes, 'slug');
    $visibleCount = count(array_filter($questions, fn ($q) => $q['visible']));
@endphp

@section('content')
<div class="rs" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Ressources')"
        :title="__('FAQ & Tutoriels')"
        :lead="__('Les réponses aux questions les plus fréquentes sur nos services, et des tutoriels vidéo pour réaliser vos démarches pas à pas.')"
    />

    <section style="padding: 48px 24px 72px;">
        <div x-data="oicTabs(@js($theme), @js($slugs), 'faq')" style="max-width: 960px; margin: 0 auto;">
            <div x-data="oicSearch(@js($query), @js(array_map(fn ($q) => ['group' => $q['theme'], 'text' => $q['search']], $questions)), (item) => item.group === tab, true)">
                <div x-data="{ open: {{ $open }}, toggle(i) { this.open = this.open === i ? -1 : i }, firstVisible() { for (let i = 0; i < this.items.length; i++) { if (this.shows(i)) return i; } return -1; } }"
                     x-init="$watch('tab', () => { q = ''; open = firstVisible() }); $watch('q', () => { open = firstVisible() })"
                     style="display: flex; flex-direction: column; gap: 20px;">
                    <form method="GET" action="{{ route('resources.faq') }}" role="search" @submit.prevent>
                        <x-oic.form-field :label="__('Rechercher dans la FAQ')" type="search" name="q" id="faq-q" :placeholder="__('Posez votre question')" :value="$query" x-model.debounce.200ms="q" />
                    </form>

                    <div role="tablist" aria-label="{{ __('Thème') }}" style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach ($themes as $t)
                            @php($key = $t['slug'])
                            <button type="button" role="tab" id="faq-tab-{{ $key }}" aria-controls="faq-panel"
                                    @class(['small', 'rs-filter', 'on' => $theme === $key]) :class="{ on: tab === '{{ $key }}' }"
                                    aria-selected="{{ $theme === $key ? 'true' : 'false' }}" :aria-selected="tab === '{{ $key }}' ? 'true' : 'false'"
                                    tabindex="{{ $theme === $key ? '0' : '-1' }}" :tabindex="tab === '{{ $key }}' ? '0' : '-1'"
                                    @click="pick('{{ $key }}')" @keydown.right.prevent="move(1)" @keydown.left.prevent="move(-1)"
                                    @keydown.home.prevent="pick(keys[0], true)" @keydown.end.prevent="pick(keys[keys.length - 1], true)">{{ $t['label'] }}</button>
                        @endforeach
                    </div>

                    <div id="faq-panel" role="tabpanel" aria-labelledby="faq-tab-{{ $theme }}" :aria-labelledby="'faq-tab-' + tab" style="display: flex; flex-direction: column; gap: 20px;">
                        @foreach ($questions as $i => $q)
                            <div class="rs-faq" x-show="shows({{ $i }})" @unless ($q['visible']) style="display: none;" @endunless>
                                <h2 style="margin: 0; font: inherit;">
                                    <button type="button" id="faq-q-{{ $i }}" aria-controls="faq-a-{{ $i }}"
                                            aria-expanded="{{ $i === $open ? 'true' : 'false' }}" :aria-expanded="open === {{ $i }} ? 'true' : 'false'"
                                            @click="toggle({{ $i }})"
                                            class="body-strong" style="width: 100%; display: flex; justify-content: space-between; gap: 16px; padding: 18px 20px; border: 0; background: none; cursor: pointer; text-align: left; color: var(--bleu-nuit); font-family: var(--font-body);"><span>{{ $q['question'] }}</span><span aria-hidden="true" x-text="open === {{ $i }} ? '−' : '+'">{{ $i === $open ? '−' : '+' }}</span></button>
                                </h2>
                                {{-- Sans JavaScript, toutes les réponses visibles restent lisibles (x-cloak non utilisé). --}}
                                <div id="faq-a-{{ $i }}" role="region" aria-labelledby="faq-q-{{ $i }}" x-show="open === {{ $i }}">
                                    <p class="small" style="margin: 0; padding: 0 20px 20px; color: var(--ink);">{{ $q['answer'] }}</p>
                                </div>
                            </div>
                        @endforeach
                        <p class="small" style="margin: 0; color: var(--ink-muted);{{ $visibleCount > 0 ? ' display: none;' : '' }}" x-show="count === 0" aria-live="polite">{{ $noResults }}</p>
                    </div>

                    <div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; padding: 20px; border-radius: var(--radius-lg); background: var(--surface-alt);">
                        <span class="body" style="flex: 1 1 320px;">{{ __('Vous n’avez pas trouvé votre réponse ?') }}</span>
                        <a href="{{ route('services.ticketing') }}" class="oic-btn oic-btn--primary oic-btn--md button">{{ __('Créer un ticket') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 64px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 28px;">
            <x-oic.section-title :strong="__('Tutoriels')" :light="__('vidéo et fiches pratiques')" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr)); gap: 24px;">
                @foreach ($videos as $video)
                    <x-oic.video :src="$video['src']" :title="$video['title']" :duration="$video['duration'] ?? null" :poster="$video['poster'] ?? null" :captions="$video['captions'] ?? null" />
                @endforeach
            </div>
            @if ($tutorials)
                {{-- Tutoriels à produire (sans fichier vidéo) : liste simple. --}}
                <ul style="list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px;">
                    @foreach ($tutorials as $t)
                        <li style="padding: 16px 18px; background: var(--surface); border-radius: var(--radius-lg); border: 1px solid var(--border); display: flex; flex-direction: column; gap: 4px;">
                            <span class="caption" style="color: var(--ink-muted); text-transform: uppercase;">{{ $t['kind'] }} · {{ $t['length'] }}</span>
                            <p class="body-strong" style="margin: 0; color: var(--bleu-nuit);">{{ $t['title'] }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</div>
@endsection

@push('scripts')
    @include('pages.partials.tabs-script')
    @include('pages.partials.search-script')
@endpush
