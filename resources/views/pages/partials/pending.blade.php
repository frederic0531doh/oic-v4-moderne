{{--
    Bandeau provisoire des pages en attente d'intégration (fondation).
    À supprimer de chaque vue lorsque la page est intégrée depuis son écran source.
    Variable : $source (fichier de docs/oic/maquette).
--}}
<section style="padding: 64px 24px; background: var(--surface)">
    <div style="max-width: 1240px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px">
        @if (session('status'))
            <x-oic.notice tone="attente">{{ session('status') }}</x-oic.notice>
        @endif
        <x-oic.notice tone="info" :title="__('oic.placeholder.title')">
            <p style="margin: 0">{{ __('oic.placeholder.text') }}@if (app()->environment('local') && ! empty($source)) (source : <code>docs/oic/maquette/{{ $source }}</code>)@endif</p>
        </x-oic.notice>
    </div>
</section>
