{{--
    Recrutement — version moderne. Source : docs/oic/maquette/Recrutement.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« careers », repris de la v3), via PageController@careers.
    Styles : resources/css/oic/pages/institution.css ; onglets en pastille .svc-tab (mêmes styles « on » / « off »
    que Portail Chargeurs et Ticketing, resources/css/oic/pages/services.css).

    Onglets « Offres d’emploi et stages » / « Candidature spontanée » : Alpine (oicTabs) ; sans JavaScript, les deux
    panneaux sont affichés. « Postuler » ouvre l'onglet de candidature (comme la v3).
    Candidature : POST multipart vers careers.apply (CareerApplicationRequest : CV PDF obligatoire, lettre PDF facultative,
    5 Mo maximum chacun ; champ piège ; limitation de débit).
    La candidature est enregistrée (FormController, pièces jointes sur le disque privé) ; le message de succès
    affiche le numéro de référence renvoyé dans session('career_sent').
--}}
@extends('layouts.oic-moderne')

@section('title', __('Rejoindre l’OIC'))
@section('description', __('Contribuez à une logistique nationale moderne et durable, dans une entreprise qui place le professionnalisme, le partage et le bien-être au cœur de son action.'))

@section('content')
<div class="pg" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Recrutement')"
        :title="__('Rejoindre l’OIC')"
        :lead="__('Contribuez à une logistique nationale moderne et durable, dans une entreprise qui place le professionnalisme, le partage et le bien-être au cœur de son action.')"
        :image="asset('images/oic/photos/logistique-durable.jpg')"
    />

    <section style="padding: 56px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px;">
            @foreach ($perks as $perk)
                <div style="padding: 24px; border-radius: var(--radius-lg); background: var(--surface-alt);"><p class="h4" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ $perk['title'] }}</p><p class="small" style="margin: 6px 0 0;">{{ $perk['text'] }}</p></div>
            @endforeach
        </div>
    </section>

    <section style="padding: 24px 24px 72px;">
        <div x-data="oicTabs(@js($tab), ['offers', 'spontaneous'], 'rc')" style="max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
            <div role="tablist" aria-label="{{ __('Recrutement') }}" style="display: flex; flex-wrap: wrap; gap: 8px; padding: 6px; border-radius: var(--radius-pill); background: var(--surface-alt); align-self: flex-start;">
                @foreach (['offers' => 'Offres d’emploi et stages', 'spontaneous' => 'Candidature spontanée'] as $key => $label)
                    <button type="button" role="tab" id="rc-tab-{{ $key }}" aria-controls="rc-panel-{{ $key }}"
                            @class(['button', 'svc-tab', 'on' => $tab === $key]) :class="{ on: tab === '{{ $key }}' }"
                            aria-selected="{{ $tab === $key ? 'true' : 'false' }}" :aria-selected="tab === '{{ $key }}' ? 'true' : 'false'"
                            tabindex="{{ $tab === $key ? '0' : '-1' }}" :tabindex="tab === '{{ $key }}' ? '0' : '-1'"
                            @click="pick('{{ $key }}')" @keydown.right.prevent="move(1)" @keydown.left.prevent="move(-1)"
                            @keydown.home.prevent="pick(keys[0], true)" @keydown.end.prevent="pick(keys[keys.length - 1], true)">{{ __($label) }}</button>
                @endforeach
            </div>

            {{-- Offres d'emploi et stages (exemples de la maquette, entre crochets) --}}
            <div id="rc-panel-offers" role="tabpanel" aria-labelledby="rc-tab-offers" x-show="tab === 'offers'">
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach ($offers as $offer)
                        <article style="display: flex; flex-wrap: wrap; gap: 16px; align-items: center; justify-content: space-between; padding: 20px 24px; border: 1px solid var(--border); border-radius: var(--radius-lg);">
                            <div style="flex: 1 1 420px; min-width: 0; display: flex; flex-direction: column; gap: 4px;">
                                <div style="display: flex; gap: 8px; flex-wrap: wrap;"><x-oic.badge :tone="$offer['tone']" :icon="false">{{ $offer['type'] }}</x-oic.badge><span class="caption" style="color: var(--ink-muted);">{{ $offer['direction'] }} · {{ $offer['place'] }}</span></div>
                                <h3 class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ $offer['title'] }}</h3>
                                <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ __('Date limite : :date', ['date' => $offer['deadline']]) }}</p>
                            </div>
                            <a href="#candidature" @click.prevent="pick('spontaneous', true)" class="oic-btn oic-btn--primary oic-btn--sm button">{{ __('Postuler') }}<span class="oic-sr"> — {{ $offer['title'] }}</span></a>
                        </article>
                    @endforeach
                    <p class="caption" style="margin: 0; color: var(--ink-muted);">{{ $offersNote }}</p>
                </div>
            </div>

            {{-- Candidature spontanée --}}
            <div id="rc-panel-spontaneous" role="tabpanel" aria-labelledby="rc-tab-spontaneous" x-show="tab === 'spontaneous'">
                <div style="display: flex; flex-direction: column; gap: 24px;">
                    @if (session('career_sent'))
                        <x-oic.notice tone="succes" :title="__('oic.forms.career_sent_title')">{{ __('oic.forms.career_sent', ['reference' => session('career_sent')]) }}</x-oic.notice>
                    @endif
                    @if ($errors->any())
                        <x-oic.notice tone="danger" :title="__('La candidature n’a pas été envoyée')">{{ __('Corrigez les champs signalés ci-dessous.') }}</x-oic.notice>
                    @endif

                    <form id="candidature" method="POST" action="{{ route('careers.apply') }}" enctype="multipart/form-data" novalidate style="position: relative; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px; padding: 28px; border: 1px solid var(--border); border-radius: var(--radius-lg);">
                        @csrf
                        <x-oic.honeypot />
                        <x-oic.form-field :label="__('Nom et prénom')" name="nom" id="rc-nom" autocomplete="name" :value="old('nom')" :error="$errors->first('nom')" required />
                        <x-oic.form-field :label="__('Adresse e-mail')" type="email" name="email" id="rc-email" autocomplete="email" :value="old('email')" :error="$errors->first('email')" required />
                        <x-oic.form-field :label="__('Domaine souhaité')" as="select" name="domaine" id="rc-domaine" :options="\App\Support\Localization::options($domains)" :value="old('domaine')" :error="$errors->first('domaine')" />
                        <x-oic.form-field :label="__('Type de contrat')" as="select" name="contrat" id="rc-contrat" :options="\App\Support\Localization::options($contracts)" :value="old('contrat')" :error="$errors->first('contrat')" />
                        <x-oic.form-field :label="__('CV')" type="file" name="cv" id="rc-cv" accept=".pdf,application/pdf" :hint="__('PDF, 5 Mo maximum.')" :error="$errors->first('cv')" required />
                        <x-oic.form-field :label="__('Lettre de motivation')" type="file" name="lettre" id="rc-lettre" accept=".pdf,application/pdf" :hint="__('PDF, 5 Mo maximum.')" :error="$errors->first('lettre')" />
                        <div style="grid-column: 1 / -1; display: flex; flex-wrap: wrap; gap: 16px; justify-content: space-between; align-items: center;">
                            <span class="caption" style="color: var(--ink-muted);">{{ __('Vos données sont conservées :retention puis supprimées.', ['retention' => $retention]) }}</span>
                            <x-oic.button variant="primary" type="submit">{{ __('Envoyer ma candidature') }}</x-oic.button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    @include('pages.partials.tabs-script')
@endpush
