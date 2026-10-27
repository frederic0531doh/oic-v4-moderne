{{-- Vue provisoire (fondation) — source : docs/oic/maquette/ArticleHommage.dc.html (gabarit d'article dédié, sans bandeau de page). --}}
@extends('layouts.oic-moderne')

@section('title', 'Hommage à Monsieur Issoufou SIDIBÉ')

@section('content')
    <section style="padding: 64px 24px 0; background: var(--surface)">
        <div style="max-width: 1240px; margin: 0 auto">
            <h1 style="margin: 0; font-family: Jost, sans-serif; font-weight: 700; font-size: 50px; line-height: 56px; letter-spacing: -0.02em; color: #0D1B2E">Hommage à Monsieur Issoufou SIDIBÉ, Directeur Général de l'OIC</h1>
        </div>
    </section>

    @include('pages.partials.pending', ['source' => 'ArticleHommage.dc.html'])
@endsection
