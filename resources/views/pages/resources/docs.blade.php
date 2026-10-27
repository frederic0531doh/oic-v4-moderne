{{--
    Centre de documentation — version moderne. Source : docs/oic/maquette/Documentation.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« docs », repris de la v3), via ResourceController@docs.
    Styles : resources/css/oic/pages/resources.css.

    Catégories : Alpine (oicTabs, équivalent de this.state.cat) ; recherche : filtrage pendant la saisie (titre, catégorie,
    référence). Sans JavaScript, le formulaire envoie ?q= et ?categorie=, traités par le contrôleur.
    Fichiers : aucun PDF fictif, liens « # » tant que l'OIC ne les a pas fournis.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Centre de documentation'))
@section('description', __('Guides pratiques, textes réglementaires, formulaires, bulletins statistiques et rapports : tous les documents utiles aux chargeurs.'))

@php
    $slugs = array_column($categories, 'slug');
    $visibleCount = count(array_filter($documents, fn ($d) => $d['visible']));
@endphp

@section('content')
<div class="rs" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Ressources')"
        :title="__('Centre de documentation')"
        :lead="__('Guides pratiques, textes réglementaires, formulaires, bulletins statistiques et rapports : tous les documents utiles aux chargeurs.')"
    />

    <section style="padding: 48px 24px 72px;">
        <div x-data="oicTabs(@js($category), @js($slugs), 'doc')" style="max-width: 1200px; margin: 0 auto;">
            <div x-data="oicSearch(@js($query), @js(array_map(fn ($d) => ['group' => $d['category'], 'text' => $d['search']], $documents)), (item) => tab === 'tous' || item.group === tab)"
                 style="display: flex; flex-direction: column; gap: 24px;">
                <form method="GET" action="{{ route('resources.docs') }}" role="search" @submit.prevent style="display: flex; flex-wrap: wrap; gap: 16px; align-items: flex-end;">
                    <input type="hidden" name="categorie" value="{{ $category }}" :value="tab">
                    <x-oic.form-field :label="__('Rechercher un document')" type="search" name="q" id="doc-q" :placeholder="__('Ex. : DUT, entrepôt, IM 7')" :value="$query" x-model="q" style="flex: 1 1 360px;" />
                    <button type="submit" class="oic-btn oic-btn--primary oic-btn--md button">{{ __('Rechercher') }}</button>
                </form>

                <div role="tablist" aria-label="{{ __('Catégorie') }}" style="display: flex; flex-wrap: wrap; gap: 8px;">
                    @foreach ($categories as $c)
                        @php($key = $c['slug'])
                        <button type="button" role="tab" id="doc-tab-{{ $key }}" aria-controls="doc-panel"
                                @class(['small', 'rs-filter', 'on' => $category === $key]) :class="{ on: tab === '{{ $key }}' }"
                                aria-selected="{{ $category === $key ? 'true' : 'false' }}" :aria-selected="tab === '{{ $key }}' ? 'true' : 'false'"
                                tabindex="{{ $category === $key ? '0' : '-1' }}" :tabindex="tab === '{{ $key }}' ? '0' : '-1'"
                                @click="pick('{{ $key }}')" @keydown.right.prevent="move(1)" @keydown.left.prevent="move(-1)"
                                @keydown.home.prevent="pick(keys[0], true)" @keydown.end.prevent="pick(keys[keys.length - 1], true)">{{ $c['label'] }}</button>
                    @endforeach
                </div>

                <div id="doc-panel" role="tabpanel" aria-labelledby="doc-tab-{{ $category }}" :aria-labelledby="'doc-tab-' + tab" style="display: flex; flex-direction: column; gap: 24px;">
                    <p class="small" style="margin: 0; color: var(--ink-muted);" aria-live="polite" x-text="count + ' ' + (count > 1 ? @js(__('oic.search.document_plural')) : @js(__('oic.search.document_singular')))">{{ $visibleCount }} {{ $visibleCount > 1 ? __('oic.search.document_plural') : __('oic.search.document_singular') }}</p>
                    <ul style="list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 10px;">
                        @foreach ($documents as $i => $d)
                            <li class="rs-doc" x-show="shows({{ $i }})" @unless ($d['visible']) style="display: none;" @endunless>
                                <span class="caption" style="flex: none; width: 48px; text-align: center; padding: 8px 0; border-radius: var(--radius-sm); background: var(--bleu-brume); color: var(--bleu);">{{ $d['format'] }}</span>
                                <div style="flex: 1 1 360px; min-width: 0;">
                                    <p class="body-strong" style="margin: 0; color: var(--bleu-nuit);">{{ $d['title'] }}</p>
                                    <p class="caption" style="margin: 2px 0 0; color: var(--ink-muted);">{{ $d['category_label'] }} · {{ $d['meta'] }}</p>
                                </div>
                                {{-- Fichier à fournir par l'OIC (« # » en attendant). --}}
                                <a href="{{ $d['url'] }}" class="oic-btn oic-btn--secondary oic-btn--sm button">{{ __('Télécharger') }}<span class="oic-sr"> : {{ $d['title'] }} ({{ $d['format'] }})</span></a>
                            </li>
                        @endforeach
                    </ul>
                    <p class="small" style="margin: 0; color: var(--ink-muted);{{ $visibleCount > 0 ? ' display: none;' : '' }}" x-show="count === 0">{{ $noResults }}</p>
                </div>
                <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('[Titres, dates et tailles des documents à fournir par chaque direction]') }}</p>
            </div>
        </div>
    </section>

    <section style="padding: 64px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
            <x-oic.section-title :strong="__('Glossaire')" :light="__('du chargeur')" />
            <dl style="margin: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr)); gap: 16px;">
                @foreach ($glossary as $g)
                    <div style="padding: 18px 20px; background: var(--surface); border-radius: var(--radius-md);">
                        <dt class="body-strong" style="color: var(--bleu);">{{ $g['term'] }}</dt>
                        <dd class="small" style="margin: 4px 0 0;">{{ $g['definition'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    @include('pages.partials.tabs-script')
    @include('pages.partials.search-script')
@endpush
