{{--
    Intranet SME — une des quatre pages (App\Enums\SmePage) : sections dans l'ordre de l'administration,
    enchaînées par des flèches quand la page suit un fil conducteur (composantes, organisation).
    Contrôleur : App\Http\Controllers\Site\IntranetController@show. Styles : resources/css/oic/pages/intranet.css.
--}}
@extends('layouts.oic-moderne')

@section('title', $page->label().' — Intranet SME')
@section('description', $page->lead())

@push('head')
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('content')
<div class="itr" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head crumb="Intranet SME" :title="$page->label()" :lead="$page->lead()" />

    <section style="padding: 40px 24px 72px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 28px;">
            <nav aria-label="Pages de l’intranet SME" class="itr-tabs">
                <a class="itr-tab" href="{{ route('intranet.index') }}">Accueil de l’intranet</a>
                @foreach ($pages as $smePage)
                    <a class="itr-tab" href="{{ route('intranet.show', $smePage) }}" @if ($smePage === $page) aria-current="page" @endif>{{ $smePage->label() }}</a>
                @endforeach
            </nav>

            <h2 class="h2" style="margin: 0; color: var(--bleu-nuit);">{{ $page->title() }}</h2>

            <div class="itr-legend">
                <span class="itr-source itr-source--maitrise">Cloud Maîtrise</span>
                <span class="itr-source itr-source--enregistrement">Cloud Enregistrement</span>
                @if ($page === \App\Enums\SmePage::Themes)
                    <span>[Q] Qualité · [SI] Sécurité de l’information · [E] Environnement · [SS] Santé-sécurité au travail · [RS] Responsabilité sociétale · [C] Continuité</span>
                @elseif ($page === \App\Enums\SmePage::Processes)
                    <span>Dans le Cloud Maîtrise, ces documents peuvent être ciblés par processus, par thème ou par site.</span>
                @endif
            </div>

            @forelse ($sections as $section => $entries)
                @if (! $loop->first && $page->isFlow())
                    <div class="itr-arrow" aria-hidden="true"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v16M6 14l6 6 6-6"></path></svg></div>
                @endif
                <section class="itr-section" aria-labelledby="itr-section-{{ $loop->index }}">
                    <h2 class="itr-section__title" id="itr-section-{{ $loop->index }}">{{ $section }}</h2>
                    <div class="itr-grid">
                        @foreach ($entries as $entry)
                            @include('pages.intranet.partials.entry', ['entry' => $entry])
                        @endforeach
                    </div>
                </section>
            @empty
                <p class="body" style="margin: 0; color: var(--ink-muted);">Le contenu de cette page est en cours de préparation.</p>
            @endforelse

            @include('pages.intranet.partials.help')
        </div>
    </section>
</div>
@endsection
