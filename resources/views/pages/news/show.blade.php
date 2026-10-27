{{-- Vue provisoire (fondation) — source : docs/oic/maquette/Article.dc.html (gabarit d'article, sans bandeau de page).
     Les articles seront fournis par le contrôleur (config/oic-content.php puis modèle Eloquent). --}}
@extends('layouts.oic-moderne')

@section('title', 'Actualités')

@section('content')
    <section style="padding: 64px 24px 0; background: var(--surface)">
        <div style="max-width: 1240px; margin: 0 auto">
            <p class="eyebrow" style="margin: 0 0 8px; color: var(--ink-muted)">Actualités · <code>{{ $slug }}</code></p>
        </div>
    </section>

    @include('pages.partials.pending', ['source' => 'Article.dc.html'])
@endsection
