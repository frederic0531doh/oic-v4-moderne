{{--
    Nous contacter — version moderne. Source : docs/oic/maquette/Contact.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« contact »), config('oic.contact') (complétée par le siège de l'administration)
    et délégations publiées (App\Support\OicDirectory), via ContactController@index.
    Styles : resources/css/oic/pages/contact.css.

    Le formulaire envoie en POST vers contact.store (ContactMessageRequest, champ piège, limitation de débit) ;
    la demande est enregistrée (FormController) et le message de succès de la maquette (« Message envoyé »)
    s'affiche avec le numéro de référence renvoyé dans session('contact_sent').
--}}
@extends('layouts.oic-moderne')

@section('title', __('Nous contacter'))
@php
    $contact = config('oic.contact');
    $lead = __('Un siège à Abidjan, :delegations délégations régionales et :antennas antennes : choisissez le canal qui vous convient, nos équipes vous répondent.', ['delegations' => $network['delegations'], 'antennas' => $network['antennas']]);
@endphp

@section('description', $lead)

@section('content')
<div class="ct" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Contact & Support')"
        :title="__('Nous contacter')"
        :lead="$lead"
    />

    <section style="padding: 56px 24px;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 20px;">
            <div style="padding: 24px; border-radius: var(--radius-lg); background: var(--bleu-nuit); color: var(--on-inverse); display: flex; flex-direction: column; gap: 8px;">
                <span class="eyebrow" style="color: var(--on-inverse-muted); text-transform: uppercase;">{{ __('Siège') }}</span>
                <h2 class="h4" style="margin: 0; font-family: var(--font-display);">{{ $contact['city'] }}</h2>
                <p class="small" style="margin: 0; color: var(--on-inverse-muted);">{{ $contact['address'] }}<br>{{ $contact['postal'] }}</p>
                <p class="small" style="margin: 0;"><a href="tel:{{ $contact['phone_href'] }}" style="color: inherit; text-decoration: none;">{{ $contact['phone'] }}</a> · <a href="mailto:{{ $contact['email'] }}" style="color: inherit; text-decoration: none;">{{ $contact['email'] }}</a></p>
            </div>
            @foreach ($delegations as $delegation)
                <div style="padding: 24px; border-radius: var(--radius-lg); border: 1px solid var(--border); display: flex; flex-direction: column; gap: 8px;">
                    <span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ __('Délégation régionale') }}</span>
                    <h2 class="h4" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ $delegation['city'] }}</h2>
                    <p class="small" style="margin: 0; color: var(--ink-muted);">{{ $delegation['info'] }}</p>
                </div>
            @endforeach
            <div style="padding: 24px; border-radius: var(--radius-lg); background: var(--surface-alt); display: flex; flex-direction: column; gap: 8px;">
                <span class="eyebrow" style="color: var(--ink-muted); text-transform: uppercase;">{{ __('Messagerie') }}</span>
                <h2 class="h4" style="margin: 0; color: var(--bleu); font-family: var(--font-display);">{{ __('WhatsApp') }}</h2>
                <p class="small" style="margin: 0; color: var(--ink-muted);">{{ __($whatsapp['number']) }}</p>
                {{-- Lien WhatsApp à fournir par l'OIC (OIC_URL_WHATSAPP) : « # » tant qu'il est inconnu. --}}
                <a href="{{ $whatsapp['url'] }}" class="button" style="color: var(--bleu-nuit);" @if ($whatsapp['url'] !== '#') target="_blank" rel="noopener" @endif>{{ __('Démarrer une conversation') }} →</a>
            </div>
        </div>
    </section>

    <section style="padding: 24px 24px 80px;">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 48px;">
            <div style="flex: 1 1 360px; min-width: 0; display: flex; flex-direction: column; gap: 20px;">
                <x-oic.section-title :strong="__('Écrivez-nous')" />
                <p class="body" style="margin: 0;">{{ __('Pour une question générale, une demande de partenariat ou une demande presse, utilisez ce formulaire. Pour un problème sur une plateforme (BSC, DUT, SYSANEV, Bourse de Fret), créez plutôt un ticket : il sera suivi par notre centre de services.') }}</p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <a href="{{ route('services.ticketing') }}" class="oic-btn oic-btn--secondary oic-btn--md button">{{ __('Créer un ticket') }}</a>
                    <a href="{{ route('contact.appointment') }}" class="oic-btn oic-btn--secondary oic-btn--md button">{{ __('Prendre rendez-vous') }}</a>
                    <a href="{{ route('contact.map') }}" class="oic-btn oic-btn--ghost oic-btn--md button">{{ __('Trouver une antenne') }}</a>
                </div>
            </div>

            <form method="POST" action="{{ route('contact.store') }}" novalidate aria-label="{{ __('Écrivez-nous') }}" style="position: relative; flex: 1 1 560px; min-width: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(min(240px, 100%), 1fr)); gap: 20px; padding: 32px; border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); background: var(--surface);">
                @csrf
                <x-oic.honeypot />
                @if (session('contact_sent'))
                    <div style="grid-column: 1 / -1;"><x-oic.notice tone="succes" :title="__('oic.forms.contact_sent_title')">{{ __('oic.forms.contact_sent', ['reference' => session('contact_sent')]) }}</x-oic.notice></div>
                @endif
                @if ($errors->any())
                    <div style="grid-column: 1 / -1;"><x-oic.notice tone="danger" :title="__('Le message n’a pas été envoyé')">{{ __('Corrigez les champs signalés ci-dessous.') }}</x-oic.notice></div>
                @endif
                <x-oic.form-field :label="__('Nom et prénom')" name="nom" id="ct-nom" autocomplete="name" :value="old('nom')" :error="$errors->first('nom')" required />
                <x-oic.form-field :label="__('Raison sociale')" name="raison_sociale" id="ct-raison-sociale" autocomplete="organization" :value="old('raison_sociale')" :error="$errors->first('raison_sociale')" />
                <x-oic.form-field :label="__('Adresse e-mail')" type="email" name="email" id="ct-email" autocomplete="email" :value="old('email')" :error="$errors->first('email')" required />
                <x-oic.form-field :label="__('Téléphone')" type="tel" name="telephone" id="ct-telephone" autocomplete="tel" :value="old('telephone')" :error="$errors->first('telephone')" />
                <x-oic.form-field :label="__('Objet')" as="select" name="objet" id="ct-objet" :options="\App\Support\Localization::options($subjects)" :value="old('objet')" :error="$errors->first('objet')" style="grid-column: 1 / -1;" />
                <x-oic.form-field :label="__('Message')" as="textarea" name="message" id="ct-message" :value="old('message')" :error="$errors->first('message')" required style="grid-column: 1 / -1;" />
                <div style="grid-column: 1 / -1; display: flex; flex-wrap: wrap; gap: 16px; justify-content: space-between; align-items: center;">
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label for="ct-consentement" class="small" style="display: flex; gap: 8px; align-items: center;"><input type="checkbox" id="ct-consentement" name="consentement" value="1" @checked(old('consentement')) required @if ($errors->has('consentement')) aria-invalid="true" aria-describedby="ct-consentement-err" @endif> <span>{{ __('J’accepte le traitement de mes données (voir la') }} <a href="{{ route('legal', 'confidentialite') }}">{{ __('politique de confidentialité') }}</a>).</span></label>
                        @error('consentement')
                            <p id="ct-consentement-err" class="oic-field__err caption" style="margin: 0;"><x-oic.icon name="x" :size="14" />{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="oic-btn oic-btn--primary oic-btn--md button">{{ __('Envoyer') }}</button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
