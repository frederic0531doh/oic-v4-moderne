{{--
    Élément de l'intranet SME (App\Models\SmeEntry) : libellé, info-bulle, repères, texte et liens permanents.
    Variable : $entry.
--}}
@php
    $documentLink = $entry->permalink('document');
    $certificateLink = $entry->permalink('certificat');
    $videoLink = $entry->permalink('video');
    $tipId = 'itr-tip-'.$entry->id;
@endphp

<article @class(['itr-entry', 'itr-entry--'.$entry->source?->value => $entry->source])>
    <div class="itr-entry__head">
        <h3 class="itr-entry__label">{{ $entry->label }}</h3>
        @if ($entry->tooltip)
            <span class="itr-tip">
                <button type="button" class="itr-tip__btn" aria-describedby="{{ $tipId }}" aria-label="Informations sur « {{ $entry->label }} »">i</button>
                <span role="tooltip" id="{{ $tipId }}" class="itr-tip__bubble">{{ $entry->tooltip }}</span>
            </span>
        @endif
    </div>

    @if ($entry->tags || $entry->source)
        <div style="display: flex; flex-wrap: wrap; gap: 8px 12px; align-items: center;">
            @if ($entry->tags)
                <span class="itr-entry__tags">{{ $entry->tags }}</span>
            @endif
            @if ($entry->source)
                <span class="itr-source itr-source--{{ $entry->source->value }}">{{ $entry->source->label() }}</span>
            @endif
        </div>
    @endif

    @if ($entry->details)
        <p class="itr-entry__text">{{ $entry->details }}</p>
    @endif

    <div class="itr-entry__links">
        @if ($documentLink)
            <a class="itr-entry__link" href="{{ $documentLink }}" target="_blank" rel="noopener">Ouvrir le document<span class="itr-sr"> « {{ $entry->label }} » (nouvel onglet)</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"></path></svg></a>
        @endif
        @if ($certificateLink)
            <a class="itr-entry__link" href="{{ $certificateLink }}" target="_blank" rel="noopener">Certificat ou déclaration de conformité<span class="itr-sr"> (nouvel onglet)</span></a>
        @endif
        @if ($videoLink)
            <a class="itr-entry__link" href="{{ $videoLink }}" target="_blank" rel="noopener">Vidéo « Oui Mais Moi »<span class="itr-sr"> (nouvel onglet)</span></a>
        @endif
        @unless ($documentLink || $certificateLink || $videoLink)
            <span class="itr-entry__pending">Lien à venir</span>
        @endunless
    </div>
</article>
