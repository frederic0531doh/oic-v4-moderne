{{--
    Informations pratiques d'une formation (Seminar::toDetail()) : dates, durée, lieu, type, tarif.
    Utilisé par la fiche (seminar) et la page d'inscription (seminar-registration). Une information absente
    affiche « À préciser », comme sur les fiches des modules de l'OIC.
--}}
<dl class="sem-facts small">
    <div>
        <dt><x-oic.icon name="calendar" :size="18" :label="__('Dates')" /></dt>
        <dd>{{ $seminar['dates'] ?? __('À préciser') }}</dd>
    </div>
    <div>
        <dt><x-oic.icon name="clock" :size="18" :label="__('Durée')" /></dt>
        <dd>{{ $seminar['duration'] !== '' ? $seminar['duration'] : __('À préciser') }}</dd>
    </div>
    <div>
        <dt><x-oic.icon name="map-pin" :size="18" :label="__('Lieu')" /></dt>
        <dd>{{ $seminar['place'] }}</dd>
    </div>
    <div>
        <dt><x-oic.icon name="info" :size="18" :label="__('Type')" /></dt>
        <dd>{{ $seminar['kind'] }}</dd>
    </div>
    <div>
        <dt><x-oic.icon name="check" :size="18" :label="__('Tarif')" /></dt>
        <dd>{{ $seminar['fee'] !== '' ? $seminar['fee'] : __('À préciser') }}</dd>
    </div>
</dl>
