{{--
    Article — version moderne. Source : docs/oic/maquette/Article.dc.html (gabarit d'article, sans bandeau de page),
    habillée par theme-moderne.css. Styles : resources/css/oic/pages/news.css.
    Article lu en base par son slug (App\Support\OicNews, NewsController@show) ; 404 s'il est absent ou non publié.
    $content : contenu de la page article (Article::toPresentation()['article']). Sans corps fourni, l'emplacement
    entre crochets de la v3 reste visible.
    Article repris d'un média ($article['source']) : lien « Source » sous le corps, et URL de la source en URL canonique.
    Partage : liens réels des réseaux (comme la v3) ; « Copier le lien » utilise le presse-papiers (Alpine).
--}}
@extends('layouts.oic-moderne')

@php
    $title = $content['title'] ?? $article['title'];
    $encodedUrl = rawurlencode($shareUrl);
    $encodedTitle = rawurlencode($title);
    $shareLinks = [
        'Facebook' => 'https://www.facebook.com/sharer/sharer.php?u='.$encodedUrl,
        'LinkedIn' => 'https://www.linkedin.com/sharing/share-offsite/?url='.$encodedUrl,
        'X' => 'https://twitter.com/intent/tweet?url='.$encodedUrl.'&text='.$encodedTitle,
        'WhatsApp' => 'https://wa.me/?text='.$encodedTitle.'%20'.$encodedUrl,
    ];
    $cta = $content['cta'] ?? null;
    $ctaHref = $cta ? (isset($cta['route']) && Route::has($cta['route']) ? route($cta['route'], $cta['params'] ?? []) : ($cta['url'] ?? '#')) : null;
@endphp

@section('title', $title)
@section('description', $content['lead'] ?? $article['excerpt'])
@if ($article['source'])
    @section('canonical', $article['source']['url'])
@endif

@section('content')
<div class="nw" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <article style="padding: 40px 24px 72px;">
        <div style="max-width: 820px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
            <nav aria-label="{{ __('oic.page_head.breadcrumb') }}" class="caption" style="display: flex; flex-wrap: wrap; gap: 8px; color: var(--ink-muted);">
                <a href="{{ route('home') }}">{{ __('Accueil') }}</a><span aria-hidden="true">›</span><a href="{{ route('news.index') }}">{{ __('Actualités') }}</a><span aria-hidden="true">›</span><span aria-current="page">{{ $content['crumb'] ?? $article['title'] }}</span>
            </nav>
            <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                <x-oic.badge tone="info" :icon="false">{{ $article['category'] }}</x-oic.badge>
                <span class="caption" style="color: var(--ink-muted);">{{ $article['date'] }}@if (! empty($content['reading_time'])) · {{ $content['reading_time'] }}@endif</span>
            </div>
            <h1 class="h1" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ $title }}</h1>
            <p class="lead" style="margin: 0; color: var(--ink);">{{ $content['lead'] ?? $article['excerpt'] }}</p>
            <x-oic.flag-line width="160px" />
        </div>

        @if ($article['image'])
            <figure style="max-width: 1040px; margin: 32px auto;">
                <img src="{{ $article['image'] }}" alt="{{ $content['image_alt'] ?: $article['image_alt'] }}" style="width: 100%; height: 480px; object-fit: cover; border-radius: var(--radius-lg); display: block;">
                @if (! empty($content['image_caption']))
                    <figcaption class="caption" style="margin: 8px 0 0; color: var(--ink-muted);">{{ $content['image_caption'] }}</figcaption>
                @endif
            </figure>
        @else
            <div style="height: 32px;" aria-hidden="true"></div>
        @endif

        <div style="max-width: 820px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px;">
            @forelse ($content['body'] ?? [] as $block)
                @switch($block['type'])
                    @case('h2')
                        <h2 class="h3" style="margin: 8px 0 0; color: var(--bleu); font-family: var(--font-display);">{{ $block['text'] }}</h2>
                        @break
                    @case('quote')
                        <blockquote style="margin: 8px 0; padding: 24px 28px; border-radius: var(--radius-lg); background: var(--surface-alt);">
                            <p class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display); font-weight: 400;">{{ $block['text'] }}</p>
                        </blockquote>
                        @break
                    @default
                        <p class="body" style="margin: 0;">{{ $block['text'] }}</p>
                @endswitch
            @empty
                <p class="body" style="margin: 0; color: var(--ink-muted);">{{ $bodyPlaceholder }}</p>
            @endforelse

            @if ($article['source'])
                <p class="caption" style="margin: 8px 0 0; color: var(--ink-muted);">{{ __('Source :') }} <a href="{{ $article['source']['url'] }}" target="_blank" rel="noopener" style="color: var(--bleu); text-decoration: underline;">{{ $article['source']['name'] }}</a></p>
            @endif

            @if ($cta)
                <div style="display: flex; flex-wrap: wrap; gap: 12px; padding: 24px; border-radius: var(--radius-lg); background: var(--bleu-nuit); color: var(--on-inverse); align-items: center; justify-content: space-between;">
                    <span class="body-strong">{{ $cta['text'] }}</span>
                    <a href="{{ $ctaHref }}" class="oic-btn oic-btn--accent oic-btn--md button">{{ $cta['label'] }}</a>
                </div>
            @endif

            @include('pages.news.partials.share', ['links' => $shareLinks, 'url' => $shareUrl])
        </div>
    </article>

    @if ($related !== [])
        <section style="padding: 64px 24px; background: var(--surface-alt);">
            <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
                <x-oic.section-title :strong="__('À lire')" :light="__('aussi')" />
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(320px, 100%), 1fr)); gap: 24px; align-items: start;">
                    @foreach ($related as $item)
                        <x-oic.news-card :href="$item['href']" :image="$item['image']" :placeholder-src="$placeholderImage" :category="$item['category']" :date="$item['date']" :title="$item['title']" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
@endsection
