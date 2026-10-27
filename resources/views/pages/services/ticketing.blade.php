{{--
    Ticketing & Support — version moderne. Source : docs/oic/maquette/Ticketing.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« ticketing »), via ServiceController@ticketing. Styles : resources/css/oic/pages/services.css.
    Onglets « Créer un ticket » / « Suivre un ticket » : Alpine (oicTabs) ; sans JavaScript, les deux blocs sont affichés.

    Branché sur la base (FormController, App\Support\SubmissionRecorder), comme dans la v3 :
    - « Créer un ticket » envoie en POST vers tickets.store (validation TicketRequest, champ piège, limitation de débit) ;
      le ticket est enregistré et son numéro revient dans session('ticket_number') (« Votre ticket TCK-2026-… a été créé »).
    - « Suivre un ticket » envoie en GET vers tickets.track (?numero=), qui cherche le ticket en base et renvoie
      session('tracked_ticket') = ['number', 'service', 'type', 'status', 'tone', 'step' (1 à 4)],
      ou session('ticket_not_found') = numéro saisi.
--}}
@extends('layouts.oic-moderne')

@section('title', __('Ticketing & Support'))
@section('description', __('Une question, une difficulté ou une réclamation sur un service de l’OIC ? Créez un ticket et suivez son traitement en ligne.'))

@php
    $contact = config('oic.contact');
@endphp

@section('content')
<div class="svc" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Services')"
        :title="__('Ticketing & Support')"
        :lead="__('Une question, une difficulté ou une réclamation sur un service de l’OIC ? Créez un ticket et suivez son traitement en ligne.')"
    />

    <section style="padding: 56px 24px 80px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 40px; align-items: flex-start;">
            <div x-data="oicTabs(@js($tab), ['create', 'track'], 'tk')" style="flex: 1 1 640px; min-width: 0; display: flex; flex-direction: column; gap: 24px;">
                <div role="tablist" aria-label="{{ __('Ticket') }}" style="display: flex; flex-wrap: wrap; gap: 8px; padding: 6px; border-radius: var(--radius-pill); background: var(--surface-alt); align-self: flex-start;">
                    @foreach (['create' => 'Créer un ticket', 'track' => 'Suivre un ticket'] as $key => $label)
                        <button type="button" role="tab" id="tk-tab-{{ $key }}" aria-controls="tk-panel-{{ $key }}"
                                @class(['button', 'svc-tab', 'on' => $tab === $key]) :class="{ on: tab === '{{ $key }}' }"
                                aria-selected="{{ $tab === $key ? 'true' : 'false' }}" :aria-selected="tab === '{{ $key }}' ? 'true' : 'false'"
                                tabindex="{{ $tab === $key ? '0' : '-1' }}" :tabindex="tab === '{{ $key }}' ? '0' : '-1'"
                                @click="pick('{{ $key }}')" @keydown.right.prevent="move(1)" @keydown.left.prevent="move(-1)"
                                @keydown.home.prevent="pick(keys[0], true)" @keydown.end.prevent="pick(keys[keys.length - 1], true)">{{ __($label) }}</button>
                    @endforeach
                </div>

                {{-- Créer un ticket --}}
                <div id="tk-panel-create" role="tabpanel" aria-labelledby="tk-tab-create" x-show="tab === 'create'">
                    <div style="display: flex; flex-direction: column; gap: 24px;">
                        @if (session('ticket_number'))
                            <x-oic.notice tone="succes" :title="__('oic.forms.ticket_created_title', ['reference' => session('ticket_number')])">{{ __('oic.forms.ticket_created') }}</x-oic.notice>
                        @endif
                        @if ($tab === 'create' && $errors->any())
                            <x-oic.notice tone="danger" :title="__('Le ticket n’a pas été envoyé')">{{ __('Corrigez les champs signalés ci-dessous.') }}</x-oic.notice>
                        @endif

                        <form method="POST" action="{{ route('tickets.store') }}" novalidate style="position: relative; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px; padding: 28px; border: 1px solid var(--border); border-radius: var(--radius-lg); background: var(--surface);">
                            @csrf
                            <x-oic.honeypot />
                            <x-oic.form-field :label="__('Service concerné')" as="select" name="service" id="tk-service" :options="\App\Support\Localization::options($services)" :value="old('service')" :error="$errors->first('service')" required />
                            <x-oic.form-field :label="__('Type de demande')" as="select" name="type" id="tk-type" :options="\App\Support\Localization::options($kinds)" :value="old('type')" :error="$errors->first('type')" />
                            <x-oic.form-field :label="__('Nom et prénom')" name="nom" id="tk-nom" autocomplete="name" :value="old('nom')" :error="$errors->first('nom')" required />
                            <x-oic.form-field :label="__('Adresse e-mail')" type="email" name="email" id="tk-email" autocomplete="email" :value="old('email')" :error="$errors->first('email')" required />
                            <x-oic.form-field :label="__('Référence du dossier')" name="reference" id="tk-reference" :hint="__('Numéro de BSC, de DUT ou d’opération SYSANEV, si vous en avez un.')" :value="old('reference')" :error="$errors->first('reference')" />
                            <x-oic.form-field :label="__('Téléphone')" type="tel" name="telephone" id="tk-telephone" autocomplete="tel" :value="old('telephone')" :error="$errors->first('telephone')" />
                            <x-oic.form-field :label="__('Description')" as="textarea" name="description" id="tk-description" :value="old('description')" :error="$errors->first('description')" required style="grid-column: 1 / -1;" />
                            <div style="grid-column: 1 / -1; display: flex; flex-wrap: wrap; gap: 16px; justify-content: space-between; align-items: center;">
                                <div style="display: flex; flex-direction: column; gap: 6px;">
                                    <label for="tk-consentement" class="small" style="display: flex; gap: 8px; align-items: center; color: var(--ink);"><input type="checkbox" id="tk-consentement" name="consentement" value="1" @checked(old('consentement')) required @if ($errors->has('consentement')) aria-invalid="true" aria-describedby="tk-consentement-err" @endif> {{ __('J’accepte le traitement de mes données pour le suivi de ma demande.') }}</label>
                                    @error('consentement')
                                        <p id="tk-consentement-err" class="oic-field__err caption" style="margin: 0;"><x-oic.icon name="x" :size="14" />{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit" class="oic-btn oic-btn--primary oic-btn--md button">{{ __('Envoyer le ticket') }}</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Suivre un ticket --}}
                <div id="tk-panel-track" role="tabpanel" aria-labelledby="tk-tab-track" x-show="tab === 'track'">
                    <div style="display: flex; flex-direction: column; gap: 24px; padding: 28px; border: 1px solid var(--border); border-radius: var(--radius-lg);">
                        @if (session('ticket_not_found'))
                            <x-oic.notice tone="attente" :title="__('oic.forms.ticket_not_found_title')">{{ __('oic.forms.ticket_not_found', ['number' => session('ticket_not_found'), 'email' => $contact['email'], 'phone' => $contact['phone']]) }}</x-oic.notice>
                        @endif
                        <form method="GET" action="{{ route('tickets.track') }}" role="search" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;">
                            <x-oic.form-field :label="__('Numéro de ticket')" name="numero" id="tk-numero" :placeholder="__('TCK-2026-0000')" :value="old('numero', request('numero'))" :error="$errors->first('numero')" style="flex: 1 1 280px;" required />
                            <button type="submit" class="oic-btn oic-btn--primary oic-btn--md button">{{ __('Rechercher') }}</button>
                        </form>
                        @if ($tracked)
                            <div style="display: flex; flex-direction: column; gap: 16px;" aria-live="polite">
                                <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center;">
                                    <p class="body-strong" style="margin: 0; color: var(--bleu-nuit);">{{ $tracked['number'] }} · {{ $tracked['service'] }} · {{ $tracked['type'] }}</p>
                                    <x-oic.badge :tone="$tracked['tone'] ?? 'attente'">{{ $tracked['status'] }}</x-oic.badge>
                                </div>
                                <ol style="list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px;">
                                    @foreach ($steps as $n => $step)
                                        @php
                                            $done = $n + 1 <= (int) $tracked['step'];
                                        @endphp
                                        <li @if ($n + 1 === (int) $tracked['step']) aria-current="step" @endif style="padding: 14px; border-radius: var(--radius-md); {{ $done ? 'background: var(--bleu); color: var(--on-inverse);' : 'background: var(--surface-alt); color: var(--ink-muted);' }}"><p class="caption" style="margin: 0;">{{ __('Étape :number', ['number' => $n + 1]) }}</p><p class="body-strong" style="margin: 0;">{{ __($step) }}</p></li>
                                    @endforeach
                                </ol>
                                <p class="small" style="margin: 0; color: var(--ink-muted);">{{ __('Un agent du centre de services traite votre demande. À la clôture, une courte enquête de satisfaction vous sera proposée.') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <aside style="flex: 1 1 320px; min-width: 0; display: flex; flex-direction: column; gap: 16px;">
                <div style="padding: 24px; border-radius: var(--radius-lg); background: var(--bleu-nuit); color: var(--on-inverse); display: flex; flex-direction: column; gap: 10px;">
                    <p class="h4" style="margin: 0; font-family: var(--font-display);">{{ __('Autres canaux') }}</p>
                    <p class="small" style="margin: 0; color: var(--on-inverse-muted);">{{ __('WhatsApp : :value', ['value' => __('[numéro à confirmer]')]) }}</p>
                    <p class="small" style="margin: 0; color: var(--on-inverse-muted);">{{ rtrim(__('Téléphone : :value', ['value' => ''])) }} <a href="tel:{{ $contact['phone_href'] }}" style="color: inherit; text-decoration: none;">{{ $contact['phone'] }}</a></p>
                    <p class="small" style="margin: 0; color: var(--on-inverse-muted);">{{ rtrim(__('E-mail : :value', ['value' => ''])) }} <a href="mailto:{{ $contact['email'] }}" style="color: inherit; text-decoration: none;">{{ $contact['email'] }}</a></p>
                </div>
                <a href="{{ route('resources.faq') }}" style="padding: 24px; border-radius: var(--radius-lg); border: 1px solid var(--border); text-decoration: none; color: var(--ink); display: flex; flex-direction: column; gap: 6px;"><span class="body-strong" style="color: var(--bleu);">{{ __('Consulter la FAQ') }} →</span><span class="small" style="color: var(--ink-muted);">{{ __('La réponse à votre question s’y trouve peut-être déjà.') }}</span></a>
            </aside>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    @include('pages.partials.tabs-script')
@endpush
