{{--
    Gouvernance & Équipe dirigeante — version moderne. Source : docs/oic/maquette/Gouvernance.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« governance »), via AboutController@governance. Styles : resources/css/oic/pages/about.css.
    Bandeau sans photo (image="" dans la maquette). Noms des directeurs repris de la v3 ; « [Nom du directeur] » si un nom manque.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Gouvernance & Équipe dirigeante'))
@section('description', __('Trois organes collaborent pour garantir la transparence de la gestion, l’efficacité des activités et la satisfaction des chargeurs.'))

@section('content')
<div class="apr" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('À propos')"
        :title="__('Gouvernance & Équipe dirigeante')"
        :lead="__('Trois organes collaborent pour garantir la transparence de la gestion, l’efficacité des activités et la satisfaction des chargeurs.')"
    />

    <section style="padding: 72px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 40px;">
            <x-oic.section-title :strong="__('Les organes')" :light="__('de gouvernance')" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
                <article style="padding: 28px; border-radius: var(--radius-lg); border: 1px solid var(--border); display: flex; flex-direction: column; gap: 10px;"><span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ __('Organe souverain') }}</span><h3 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('Assemblée générale') }}</h3><p class="small" style="margin: 0;">{{ __('Composée de structures étatiques, des ports, d’auxiliaires de transport, d’organisations professionnelles de chargeurs et d’opérateurs économiques. Elle approuve les orientations de la politique générale.') }}</p></article>
                <article style="padding: 28px; border-radius: var(--radius-lg); border: 1px solid var(--border); display: flex; flex-direction: column; gap: 10px;"><span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ __('Orientation stratégique') }}</span><h3 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('Conseil d’administration') }}</h3><p class="small" style="margin: 0;">{{ __('Approuve la stratégie et ses lignes de mise en œuvre (organigramme, budget) proposées par le Directeur général, et propose la politique générale à l’Assemblée générale.') }}</p></article>
                <article style="padding: 28px; border-radius: var(--radius-lg); border: 2px solid var(--bleu); background: var(--bleu-brume); display: flex; flex-direction: column; gap: 10px;"><span class="eyebrow" style="color: var(--bleu); text-transform: uppercase;">{{ __('Gestion opérationnelle') }}</span><h3 class="h3" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('Direction générale') }}</h3><p class="small" style="margin: 0;">{{ __('Conduit les activités au quotidien avec des conseillers chargés de missions et un comité de direction hebdomadaire. Directeur général par intérim : M. Hugues N’CHO, Directeur financier et comptable.') }}</p></article>
            </div>
        </div>
    </section>

    <section style="padding: 80px 24px; background: var(--surface-alt);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 32px;">
            <x-oic.section-title :strong="__('Organigramme')" :light="__('et équipe dirigeante')">{{ __('Six directions et cinq départements rattachés à la Direction générale.') }}</x-oic.section-title>
            <div style="display: flex; justify-content: center;">
                <div style="padding: 20px 32px; border-radius: var(--radius-lg); background: var(--bleu-nuit); color: var(--on-inverse); text-align: center; min-width: min(320px, 100%); box-sizing: border-box;">
                    <p class="eyebrow" style="margin: 0; color: var(--on-inverse-muted); text-transform: uppercase;">{{ __('Direction générale') }}</p>
                    <p class="h4" style="margin: 4px 0 0; font-family: var(--font-display);">{{ __('M. Hugues N’CHO, Directeur général par intérim') }}</p>
                </div>
            </div>
            <div aria-hidden="true" style="height: 24px; width: 2px; background: var(--bleu-pale); margin: -32px auto -8px;"></div>
            <div style="padding: 20px; border-radius: var(--radius-lg); background: var(--surface); border: 1px dashed var(--border-strong);">
                <p class="eyebrow" style="margin: 0 0 12px; color: var(--ink-muted); text-transform: uppercase;">{{ __('Départements rattachés à la Direction générale') }}</p>
                <ul style="display: flex; flex-wrap: wrap; gap: 8px; list-style: none; margin: 0; padding: 0;">
                    @foreach ($departments as $department)
                        <li class="small" style="padding: 6px 12px; border-radius: var(--radius-pill); background: var(--bleu-brume); color: var(--bleu-nuit);">{{ $department }}</li>
                    @endforeach
                </ul>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 20px;">
                @foreach ($directions as $direction)
                    <article style="padding: 24px; background: var(--surface); border-radius: var(--radius-lg); border-top: 4px solid var(--bleu); display: flex; flex-direction: column; gap: 10px;">
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <span aria-hidden="true" style="flex: none; width: 52px; height: 52px; border-radius: 50%; background: var(--bleu-brume); color: var(--bleu); display: grid; place-items: center; font-family: var(--font-condensed); font-weight: 800; font-size: 15px;">{{ $direction['code'] }}</span>
                            <div><h3 class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ $direction['name'] }}</h3><p class="caption" style="margin: 2px 0 0; color: var(--ink-muted);">{{ $direction['director'] ?? '[Nom du directeur]' }}</p></div>
                        </div>
                        <ul class="small" style="margin: 0; padding-left: 18px; color: var(--ink-muted);">
                            @foreach ($direction['depts'] as $dept)
                                <li>{{ $dept }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section style="padding: 80px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 32px;">
            <x-oic.section-title :strong="__('Les instances')" :light="__('du management responsable')" />
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
                @foreach ($instances as $instance)
                    <div style="padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border); display: flex; flex-direction: column; gap: 6px;"><p class="body-strong" style="margin: 0; color: var(--bleu);">{{ $instance['name'] }}</p><p class="small" style="margin: 0; color: var(--ink-muted);">{{ $instance['text'] }}</p></div>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
