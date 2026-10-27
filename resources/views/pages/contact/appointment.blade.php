{{--
    Rendez-vous en ligne — version moderne. Source : docs/oic/maquette/RendezVous.dc.html, habillée par theme-moderne.css.
    Contenus : config/oic-content.php (« appointment »), via ContactController@appointment. Styles : resources/css/oic/pages/contact.css.

    Choix de l'objet, de la date et du créneau : Alpine (équivalent de this.state service / day / slot) ; les valeurs
    sont transmises par les champs cachés objet, date et creneau. Sans JavaScript, la sélection par défaut de la
    maquette (ou celle déjà envoyée) est conservée.
    Les jours proposés sont les 10 prochains jours ouvrés ; les disponibilités réelles restent à brancher sur l'agenda de l'OIC.

    Lieux : siège, délégations et antennes publiés dans l'administration (OicDirectory::appointmentSites()).

    POST vers appointments.store (AppointmentRequest, champ piège, limitation de débit, créneau déjà pris refusé) ;
    la demande est enregistrée (FormController) et le message de la maquette (« Rendez-vous confirmé… ») s'affiche
    avec le numéro de référence renvoyé dans session('appointment_confirmed').
--}}
@extends('layouts.oic-moderne')

@php
    $lead = __('Réservez un créneau avec un conseiller de l’OIC, au siège, dans une délégation régionale ou dans l’une de nos :antennas antennes.', ['antennas' => $network['antennas']]);
@endphp

@section('title', __('Rendez-vous en ligne'))
@section('description', $lead)

@php
    $pickIndex = function (array $values, $old, int $fallback): int {
        $i = array_search($old, $values, true);

        return $i === false ? $fallback : $i;
    };
    $dayValues = array_column($days, 'value');
    $service = $pickIndex($services, old('objet'), $default['service']);
    $day = $pickIndex($dayValues, old('date'), $default['day']);
    $slot = $pickIndex($slots, old('creneau'), $default['slot']);
    $dayLabels = array_map(fn ($d) => $d['dow'].' '.$d['label'].' '.$d['year'], $days);
@endphp

@section('content')
<div class="ct" style="font-family: var(--font-body); color: var(--ink); background: var(--surface);">
    <x-oic.page-head
        :crumb="__('Contact & Support')"
        :title="__('Rendez-vous en ligne')"
        :lead="$lead"
    />

    <section style="padding: 56px 24px 80px;">
        <form method="POST" action="{{ route('appointments.store') }}" novalidate aria-label="{{ __('Rendez-vous en ligne') }}"
              x-data="{ service: {{ $service }}, day: {{ $day }}, slot: {{ $slot }}, services: @js($services), serviceLabels: @js(array_map('__', $services)), days: @js($dayValues), dayLabels: @js($dayLabels), slots: @js($slots) }"
              style="position: relative; max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 40px; align-items: flex-start;">
            @csrf
            <x-oic.honeypot />
            <input type="hidden" name="objet" value="{{ $services[$service] }}" :value="services[service]">
            <input type="hidden" name="date" value="{{ $dayValues[$day] }}" :value="days[day]">
            <input type="hidden" name="creneau" value="{{ $slots[$slot] }}" :value="slots[slot]">

            <div style="flex: 1 1 680px; min-width: 0; display: flex; flex-direction: column; gap: 32px;">
                @if ($errors->any())
                    <x-oic.notice tone="danger" :title="__('Le rendez-vous n’a pas été enregistré')">{{ __('Corrigez les champs signalés ci-dessous.') }}</x-oic.notice>
                @endif

                <div role="group" aria-labelledby="rdv-h-objet" style="display: flex; flex-direction: column; gap: 12px;">
                    <h2 id="rdv-h-objet" class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ __('1. Objet du rendez-vous') }}</h2>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach ($services as $i => $label)
                            <button type="button" @click="service = {{ $i }}"
                                    aria-pressed="{{ $i === $service ? 'true' : 'false' }}" :aria-pressed="service === {{ $i }} ? 'true' : 'false'"
                                    @class(['small', 'rdv-chip', 'on' => $i === $service]) :class="{ on: service === {{ $i }} }">{{ __($label) }}</button>
                        @endforeach
                    </div>
                    @error('objet')
                        <p class="oic-field__err caption" style="margin: 0;"><x-oic.icon name="x" :size="14" />{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <h2 class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ __('2. Lieu') }}</h2>
                    <x-oic.form-field :label="__('Site OIC')" as="select" name="site" id="rdv-site" :options="$sites" :value="old('site')" :error="$errors->first('site')" />
                </div>

                <div role="group" aria-labelledby="rdv-h-date" style="display: flex; flex-direction: column; gap: 12px;">
                    <h2 id="rdv-h-date" class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ __('3. Date') }}</h2>
                    <div class="rdv-days">
                        @foreach ($days as $i => $d)
                            <button type="button" @click="day = {{ $i }}"
                                    aria-pressed="{{ $i === $day ? 'true' : 'false' }}" :aria-pressed="day === {{ $i }} ? 'true' : 'false'"
                                    @class(['rdv-day', 'on' => $i === $day]) :class="{ on: day === {{ $i }} }">
                                <span class="caption" style="display: block;">{{ $d['dow'] }}</span>
                                <span class="body-strong" style="display: block;">{{ $d['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                    @error('date')
                        <p class="oic-field__err caption" style="margin: 0;"><x-oic.icon name="x" :size="14" />{{ $message }}</p>
                    @enderror
                </div>

                <div role="group" aria-labelledby="rdv-h-creneau" style="display: flex; flex-direction: column; gap: 12px;">
                    <h2 id="rdv-h-creneau" class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ __('4. Créneau') }}</h2>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach ($slots as $i => $label)
                            <button type="button" @click="slot = {{ $i }}"
                                    aria-pressed="{{ $i === $slot ? 'true' : 'false' }}" :aria-pressed="slot === {{ $i }} ? 'true' : 'false'"
                                    @class(['small', 'rdv-chip', 'on' => $i === $slot]) :class="{ on: slot === {{ $i }} }">{{ $label }}</button>
                        @endforeach
                    </div>
                    @error('creneau')
                        <p class="oic-field__err caption" style="margin: 0;"><x-oic.icon name="x" :size="14" />{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <h2 class="h4" style="margin: 0; color: var(--bleu-nuit); font-family: var(--font-display);">{{ __('5. Vos coordonnées') }}</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(240px, 100%), 1fr)); gap: 16px;">
                        <x-oic.form-field :label="__('Nom et prénom')" name="nom" id="rdv-nom" autocomplete="name" :value="old('nom')" :error="$errors->first('nom')" required />
                        <x-oic.form-field :label="__('Entreprise')" name="entreprise" id="rdv-entreprise" autocomplete="organization" :value="old('entreprise')" :error="$errors->first('entreprise')" />
                        <x-oic.form-field :label="__('Adresse e-mail')" type="email" name="email" id="rdv-email" autocomplete="email" :value="old('email')" :error="$errors->first('email')" required />
                        <x-oic.form-field :label="__('Téléphone (pour le rappel SMS)')" type="tel" name="telephone" id="rdv-telephone" autocomplete="tel" :value="old('telephone')" :error="$errors->first('telephone')" />
                    </div>
                </div>
            </div>

            <aside aria-label="{{ __('Récapitulatif') }}" style="flex: 1 1 320px; min-width: 0; position: relative; display: flex; flex-direction: column; gap: 16px; padding: 28px; border-radius: var(--radius-lg); background: var(--bleu-nuit); color: var(--on-inverse);">
                <p class="eyebrow" style="margin: 0; color: var(--on-inverse-muted); text-transform: uppercase;">{{ __('Récapitulatif') }}</p>
                <div aria-live="polite" style="display: flex; flex-direction: column; gap: 16px;">
                    <div><p class="caption" style="margin: 0; color: var(--on-inverse-muted);">{{ __('Objet') }}</p><p class="body-strong" style="margin: 0;" x-text="serviceLabels[service]">{{ __($services[$service]) }}</p></div>
                    <div><p class="caption" style="margin: 0; color: var(--on-inverse-muted);">{{ __('Date') }}</p><p class="body-strong" style="margin: 0;" x-text="dayLabels[day]">{{ $dayLabels[$day] }}</p></div>
                    <div><p class="caption" style="margin: 0; color: var(--on-inverse-muted);">{{ __('Créneau') }}</p><p class="body-strong" style="margin: 0;" x-text="slots[slot]">{{ $slots[$slot] }}</p></div>
                </div>
                <button type="submit" class="oic-btn oic-btn--accent oic-btn--md button" style="justify-content: center;">{{ __('Confirmer le rendez-vous') }}</button>
                @if (session('appointment_confirmed'))
                    <p class="small" role="status" style="margin: 0; padding: 12px; border-radius: var(--radius-md); background: var(--bleu-fonce);">{{ __('oic.forms.appointment_confirmed', ['reference' => session('appointment_confirmed')]) }}</p>
                @endif
                <p class="caption" style="margin: 0; color: var(--on-inverse-muted);">{{ __('Horaires d’accueil : :hours', ['hours' => $openingHours]) }}</p>
            </aside>
        </form>
    </section>
</div>
@endsection
