{{--
    Actualités — version moderne. Source : docs/oic/maquette/Actualites.dc.html, habillée par theme-moderne.css.
    Articles : base de données (table « articles », gérée dans /admin), via App\Support\OicNews et NewsController@index.
    Styles : resources/css/oic/pages/news.css.

    Comme la v3 : l'article « À la une » est en tête ; les autres sont filtrés par catégorie et par mot-clé.
    - Sans JavaScript : ?categorie=, ?q= et ?page= sont traités par le contrôleur (6 cartes par page) ;
      la pagination n'apparaît que s'il y a plus d'une page.
    - Avec Alpine : dès qu'un filtre ou la recherche change, toutes les cartes correspondantes sont affichées
      sans rechargement (oicSearch) et la pagination est masquée.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Actualités'))
@section('description', __('Communiqués, événements et nouvelles de l’Office Ivoirien des Chargeurs et de la logistique ivoirienne.'))

@php
    $categoryNames = array_column($categories, 'category', 'slug');
    $pageUrl = fn (?string $cat, ?int $number = null) => route('news.index', array_filter([
        'categorie' => $cat === $categories[0]['slug'] ? null : $cat,
        'q' => $query !== '' ? $query : null,
        'page' => $number > 1 ? $number : null,
    ]));
@endphp

@section('content')
<div class="nw" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Actualités')"
        :title="__('Actualités')"
        :lead="__('Communiqués, événements et nouvelles de l’Office Ivoirien des Chargeurs et de la logistique ivoirienne.')"
    />

    <section style="padding: 48px 24px 72px;">
        <div x-data="{ cat: @js($categoryNames[$category]), dirty: false, initial: @js($pageCards) }" style="max-width: 1200px; margin: 0 auto;">
            <div x-data="oicSearch(@js($query), @js(array_map(fn ($c) => ['group' => $c['category'], 'text' => $c['search']], $cards)), (item) => cat === null || item.group === cat)"
                 x-init="$watch('q', () => { dirty = true })"
                 style="display: flex; flex-direction: column; gap: 28px;">
                @if ($featured)
                    <a href="{{ $featured['href'] }}" class="nw-featured" style="display: flex; flex-wrap: wrap; border-radius: var(--radius-lg); overflow: hidden; background: var(--bleu-nuit); color: var(--on-inverse); text-decoration: none;">
                        @if ($featured['image'])
                            <img src="{{ $featured['image'] }}" alt="{{ $featured['image_alt'] }}" style="flex: 1 1 520px; min-width: 0; height: 360px; object-fit: cover;">
                        @endif
                        <div style="flex: 1 1 420px; min-width: 0; padding: 40px; display: flex; flex-direction: column; gap: 14px; justify-content: center;">
                            <span class="eyebrow" style="color: var(--on-inverse-muted); text-transform: uppercase;">{{ __('À la une') }} · {{ $featured['category'] }} · {{ $featured['date'] }}</span>
                            <h2 class="h2" style="margin: 0; font-family: var(--font-display); color: var(--on-inverse);">{{ $featured['title'] }}</h2>
                            <p class="body" style="margin: 0; color: var(--on-inverse-muted);">{{ $featured['excerpt'] }}</p>
                            <span class="button" style="color: var(--on-inverse);">{{ __('Lire l’article') }} →</span>
                        </div>
                    </a>
                @endif

                <div style="display: flex; flex-wrap: wrap; gap: 16px; justify-content: space-between; align-items: center;">
                    {{-- Filtres : liens (repli sans JavaScript) ; pastilles .rs-filter = styles « on » / « off » de renderVals(), identiques à ceux de Ressources. --}}
                    <nav aria-label="{{ __('Catégorie') }}" style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach ($categories as $c)
                            <a href="{{ $pageUrl($c['slug']) }}"
                               @class(['small', 'rs-filter', 'on' => $c['slug'] === $category]) :class="{ on: cat === @js($c['category']) }"
                               @if ($c['slug'] === $category) aria-current="true" @endif :aria-current="cat === @js($c['category']) ? 'true' : null"
                               @click.prevent="cat = @js($c['category']); dirty = true" style="text-decoration: none;">{{ $c['label'] }}</a>
                        @endforeach
                    </nav>
                    <form method="GET" action="{{ route('news.index') }}" role="search" @submit.prevent>
                        @if ($category !== $categories[0]['slug'])
                            <input type="hidden" name="categorie" value="{{ $category }}">
                        @endif
                        <x-oic.form-field :label="__('Rechercher')" type="search" name="q" id="nw-q" :placeholder="__('Mot-clé')" :value="$query" x-model.debounce.200ms="q" style="min-width: 260px;" />
                    </form>
                </div>

                <div id="nw-list" aria-live="polite" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(320px, 100%), 1fr)); gap: 24px; align-items: start;">
                    @foreach ($cards as $i => $card)
                        <div x-show="dirty ? shows({{ $i }}) : initial.includes({{ $i }})" @unless (in_array($i, $pageCards, true)) style="display: none;" @endunless>
                            <x-oic.news-card :href="$card['href']" :image="$card['image']" :placeholder-src="$placeholderImage" image-alt="" :category="$card['category']" :date="$card['date']" :title="$card['title']" :excerpt="$card['excerpt']" />
                        </div>
                    @endforeach
                </div>
                <p class="small" style="margin: 0; color: var(--ink-muted);{{ $pageCards !== [] ? ' display: none;' : '' }}" x-show="dirty ? count === 0 : initial.length === 0">{{ $noResults }}</p>

                @if ($lastPage > 1)
                    <nav aria-label="Pagination" x-show="! dirty" style="display: flex; gap: 8px; justify-content: center;">
                        @for ($n = 1; $n <= $lastPage; $n++)
                            <a href="{{ $pageUrl($category, $n) }}" class="button nw-page" @if ($n === $page) aria-current="page" @endif>{{ $n }}</a>
                        @endfor
                        @if ($page < $lastPage)
                            <a href="{{ $pageUrl($category, $page + 1) }}" class="button nw-page nw-page--next">{{ __('Suivant') }} →</a>
                        @endif
                    </nav>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    @include('pages.partials.search-script')
@endpush
