{{-- Signalement des incidents de l'intranet SME (lien cassé, document introuvable). Variable : $incidentEmail. --}}
<div class="itr-help">
    <div style="flex: 1 1 420px; display: flex; flex-direction: column; gap: 4px;">
        <p class="body-strong" style="margin: 0; color: var(--bleu-nuit);">Un lien ne fonctionne pas ou un document est introuvable ?</p>
        <p class="body" style="margin: 0;">Signalez l’incident en indiquant la page et le document concernés : <a href="mailto:{{ $incidentEmail }}?subject={{ rawurlencode('Intranet SME : signalement d’incident') }}">{{ $incidentEmail }}</a>.</p>
    </div>
    <a href="mailto:{{ $incidentEmail }}?subject={{ rawurlencode('Intranet SME : signalement d’incident') }}" class="oic-btn oic-btn--primary oic-btn--md button">Signaler un incident</a>
</div>
