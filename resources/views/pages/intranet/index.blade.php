{{--
    Intranet SME — accueil : accès aux quatre pages du système de management d'entreprise (TDR du PSMP).
    Pages exclues du référencement. Contrôleur : App\Http\Controllers\Site\IntranetController@index.
    Styles : resources/css/oic/pages/intranet.css.
--}}
@extends('layouts.oic-moderne')

@section('title', 'Intranet SME')
@section('description', 'Accès des agents de l’OIC aux documents clés du système de management d’entreprise.')

@push('head')
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('content')
<div class="itr" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        crumb="Espace agents"
        title="Intranet SME"
        lead="Le système de management d’entreprise de l’OIC et l’accès direct à ses documents clés dans le Cloud Maîtrise, pour tous les agents du siège, des antennes et des infrastructures."
    />

    <section style="padding: 56px 24px 72px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 40px;">
            <div style="display: flex; flex-direction: column; gap: 12px; max-width: 72ch;">
                <h2 class="h2" style="margin: 0; color: var(--bleu-nuit);">Quatre regards sur le système de management</h2>
                <p class="body" style="margin: 0; font-size: 18px; line-height: 30px;">Chaque page présente le SME sous un angle différent. Survolez ou sélectionnez le bouton <strong>i</strong> d’un élément pour lire sa définition, puis ouvrez le document correspondant.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px;">
                @foreach ($pages as $index => $smePage)
                    <a class="itr-card" href="{{ route('intranet.show', $smePage) }}">
                        <span class="itr-card__num" aria-hidden="true">{{ sprintf('%02d', $index + 1) }}</span>
                        <span class="h3" style="color: var(--bleu-nuit);">{{ $smePage->label() }}</span>
                        <span class="body">{{ $smePage->lead() }}</span>
                        <span class="body-strong" style="margin-top: auto; color: var(--bleu);">{{ $counts->get($smePage->value, 0) }} éléments →</span>
                    </a>
                @endforeach
            </div>

            @include('pages.intranet.partials.help')
        </div>
    </section>
</div>
@endsection
