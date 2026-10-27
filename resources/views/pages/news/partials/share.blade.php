{{--
    Barre « Partager » des pages Article et Hommage (Article.dc.html, ArticleHommage.dc.html).
    Variables : $links (réseau => URL de partage), $url (adresse de la page).
    « Copier le lien » : presse-papiers via Alpine ; sans JavaScript, le lien mène à la page elle-même.
--}}
<div x-data="{ copied: false, copy() { navigator.clipboard?.writeText(@js($url)).then(() => { this.copied = true; setTimeout(() => this.copied = false, 3000) }) } }"
     style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center; {{ $style ?? 'padding-top: 8px;' }} border-top: 1px solid var(--border);">
    <span class="small" style="color: var(--ink-muted); margin-right: 8px;">{{ __('Partager :') }}</span>
    @foreach ($links as $network => $href)
        <a href="{{ $href }}" target="_blank" rel="noopener" class="oic-btn oic-btn--secondary oic-btn--sm button">{{ $network }}<span class="oic-sr"> {{ __('oic.common.new_tab') }}</span></a>
    @endforeach
    <a href="{{ $url }}" @click.prevent="copy()" class="oic-btn oic-btn--ghost oic-btn--sm button"><span x-text="copied ? @js(__('oic.share.copied')) : @js(__('oic.share.copy'))">{{ __('oic.share.copy') }}</span></a>
    <span class="oic-sr" role="status" x-text="copied ? @js(__('oic.share.copied')) : ''"></span>
</div>
