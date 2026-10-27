{{--
    Hommage à M. Issoufou SIDIBÉ — version moderne. Source : docs/oic/maquette/ArticleHommage.dc.html
    (gabarit d'article dédié, sans bandeau de page). La v3 n'a pas d'hommage : textes de la maquette, à l'identique
    (config/oic-content.php, « tribute »). Styles : resources/css/oic/pages/news.css (bloc <helmet> de l'écran, classes .ah-*).

    Galerie : 28 photos, sans légende (non validées). Visionneuse plein écran Alpine (oicLightbox) :
    précédent / suivant / fermer, compteur, Échap, flèches du clavier, focus piégé dans la boîte de dialogue
    et rendu à la vignette à la fermeture. Vignettes = vrais <button> (comme la maquette) : sans JavaScript, la galerie reste visible.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Hommage à Monsieur Issoufou SIDIBÉ'))
@section('description', $tribute['lead'])

@php
    $count = count($photos);
    $encodedUrl = rawurlencode($shareUrl);
    $encodedTitle = rawurlencode($tribute['title']);
    $shareLinks = [
        'Facebook' => 'https://www.facebook.com/sharer/sharer.php?u='.$encodedUrl,
        'LinkedIn' => 'https://www.linkedin.com/sharing/share-offsite/?url='.$encodedUrl,
        'WhatsApp' => 'https://wa.me/?text='.$encodedTitle.'%20'.$encodedUrl,
    ];
@endphp

@section('content')
<div class="nw" x-data="oicLightbox(@js(array_column($photos, 'src')))" @keydown.window="key($event)" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    {{-- En-tête de l'hommage --}}
    <div style="padding: 32px 24px 0">
        <div class="ah-hero" style="position: relative; max-width: 1240px; margin: 0 auto; border-radius: 28px; overflow: hidden; background: linear-gradient(180deg, #E6EEF5 0%, #F5F8FC 70%, #FFFFFF 100%); display: flex; flex-wrap: wrap; align-items: flex-end; min-height: 560px">
            <div aria-hidden="true" style="position: absolute; left: 0; top: 0; right: 0; height: 6px; background: #0D1B2E"></div>
            <div class="ah-in" style="flex: 1 1 520px; min-width: 0; padding: 56px 48px; align-self: center; display: flex; flex-direction: column; gap: 18px">
                <nav aria-label="{{ __('oic.page_head.breadcrumb') }}" class="caption" style="display: flex; flex-wrap: wrap; gap: 8px; color: var(--ink-muted)">
                    <a href="{{ route('home') }}">{{ __('Accueil') }}</a><span aria-hidden="true">›</span><a href="{{ route('news.index') }}">{{ __('Actualités') }}</a><span aria-hidden="true">›</span><span aria-current="page">{{ __('Hommage') }}</span>
                </nav>
                <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center">
                    <span style="display: inline-flex; padding: 6px 14px; border-radius: 999px; background: #0D1B2E; color: #FFFFFF; font-size: 13px; font-weight: 600; letter-spacing: .04em">{{ __('Hommage') }}</span>
                    <span class="caption" style="color: var(--ink-muted)">{{ $tribute['date'] }} · {{ __(':count photos', ['count' => $count]) }}</span>
                </div>
                <h1 class="ah-title" style="margin: 6px 0 0; font-family: Jost, sans-serif; font-weight: 700; font-size: 50px; line-height: 56px; color: #0D1B2E">{{ $tribute['title'] }}</h1>
                <p style="margin: 0; font-family: Jost, sans-serif; font-size: 24px; line-height: 30px; color: #065495">{{ $tribute['dates'] }}</p>
                <span aria-hidden="true" style="display: block; width: 96px; height: 2px; background: #0D1B2E; margin-top: 6px"></span>
            </div>
            <div class="ah-photo ah-in2" style="flex: 0 1 480px; min-width: 300px; display: flex; justify-content: flex-end; align-self: flex-end">
                <img src="{{ asset($tribute['portrait']) }}" alt="{{ $tribute['portrait_alt'] }}" style="display: block; width: 100%; max-width: 480px; height: auto">
            </div>
        </div>
    </div>

    {{-- Texte --}}
    <div style="padding: 56px 24px 24px">
        <div style="max-width: 780px; margin: 0 auto; display: flex; flex-direction: column; gap: 22px">
            <p class="lead" style="margin: 0; font-size: 21px; line-height: 33px; color: #0D1B2E">{{ $tribute['lead'] }}</p>
            @foreach ($tribute['paragraphs'] as $paragraph)
                <p class="body" style="margin: 0">{{ $paragraph }}</p>
            @endforeach
        </div>
    </div>

    {{-- Galerie --}}
    <section aria-labelledby="ah-galerie" style="padding: 24px 24px 56px">
        <div style="max-width: 1240px; margin: 0 auto">
            <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: baseline; margin-bottom: 20px">
                <h2 id="ah-galerie" class="h3" style="margin: 0; color: #0D1B2E; font-family: var(--font-display)">{{ __('Les obsèques en images') }}</h2>
                <span class="small" style="color: var(--ink-muted)">{{ __('Cliquez sur une photo pour l\'agrandir') }}</span>
            </div>
            <div class="ah-grid">
                @foreach ($photos as $k => $photo)
                    <button type="button" @class(['ah-tile', 'ah-wide' => $photo['format'] === 'wide', 'ah-tall' => $photo['format'] === 'tall'])
                            @click="open({{ $k }}, $el)"
                            aria-label="{{ __('Agrandir la photo :number sur :count des obsèques de M. Issoufou SIDIBÉ', ['number' => $k + 1, 'count' => $count]) }}"><img src="{{ $photo['src'] }}" alt="" loading="lazy"></button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Clôture --}}
    <div style="padding: 0 24px 72px">
        <div style="max-width: 780px; margin: 0 auto; display: flex; flex-direction: column; gap: 22px">
            <div style="padding: 44px 32px; border-radius: 24px; background: #0D1B2E; color: #FFFFFF; text-align: center; display: flex; flex-direction: column; gap: 12px; align-items: center">
                <span style="font-family: 'Barlow Condensed', sans-serif; font-weight: 600; font-size: 16px; letter-spacing: .2em; text-transform: uppercase; color: #BDC8DC">{{ $tribute['closing_name'] }}</span>
                <p style="margin: 0; font-family: Jost, sans-serif; font-weight: 500; font-size: 36px; line-height: 44px">{{ $tribute['closing_quote'] }}</p>
                <span aria-hidden="true" style="display: flex; gap: 6px; height: 3px; margin-top: 6px"><span style="width: 32px; background: #F27E2F; border-radius: 3px"></span><span style="width: 32px; background: #FFFFFF; border-radius: 3px"></span><span style="width: 32px; background: #46A24B; border-radius: 3px"></span></span>
            </div>
            @include('pages.news.partials.share', ['links' => $shareLinks, 'url' => $shareUrl, 'style' => 'padding-top: 12px;'])
        </div>
    </div>

    {{-- Visionneuse --}}
    <div class="ah-lb" x-show="index >= 0" x-cloak x-ref="dialog" role="dialog" aria-modal="true" aria-label="{{ __('Visionneuse de photos') }}" @keydown.tab="trap($event)">
        <img :src="index >= 0 ? photos[index] : ''" :alt="@js(__('Obsèques de M. Issoufou SIDIBÉ, photo :number sur :count')).replace(':number', index + 1).replace(':count', photos.length)" alt="">
        <div style="display: flex; gap: 10px; align-items: center">
            <button type="button" class="ah-lbtn" @click="prev()" aria-label="{{ __('Photo précédente') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"></path></svg></button>
            <span aria-live="polite" style="min-width: 80px; text-align: center; color: #D5DEEA; font: 500 15px Montserrat, sans-serif" x-text="(index + 1) + ' / ' + photos.length"></span>
            <button type="button" class="ah-lbtn" @click="next()" aria-label="{{ __('Photo suivante') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
            <button type="button" class="ah-lbtn" x-ref="close" @click="close()" style="margin-left: 12px">{{ __('Fermer') }}</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        // Visionneuse de l'hommage (équivalent de this.state.lb et lbPrev / lbNext / lbClose de la maquette).
        window.Alpine.data('oicLightbox', (photos) => ({
            photos,
            index: -1,
            opener: null,
            open(k, el) {
                this.opener = el;
                this.index = k;
                document.documentElement.style.overflow = 'hidden';
                this.$nextTick(() => this.$refs.close.focus());
            },
            close() {
                this.index = -1;
                document.documentElement.style.overflow = '';
                this.opener?.focus();
            },
            prev() { this.index = (this.index + this.photos.length - 1) % this.photos.length; },
            next() { this.index = (this.index + 1) % this.photos.length; },
            key(e) {
                if (this.index < 0) return;
                if (e.key === 'Escape') { e.preventDefault(); this.close(); }
                else if (e.key === 'ArrowLeft') { e.preventDefault(); this.prev(); }
                else if (e.key === 'ArrowRight') { e.preventDefault(); this.next(); }
            },
            // Focus piégé : Tab et Maj+Tab restent sur les boutons de la visionneuse.
            trap(e) {
                const items = [...this.$refs.dialog.querySelectorAll('button')];
                const i = items.indexOf(document.activeElement);
                const j = e.shiftKey ? (i <= 0 ? items.length - 1 : i - 1) : (i === items.length - 1 ? 0 : i + 1);
                e.preventDefault();
                items[j].focus();
            },
        }));
    });
</script>
@endpush
