{{--
    Informations pratiques d'une formation (Seminar::toDetail()) : dates, durée, lieu, type, tarif.
    Utilisé par la fiche (seminar) et la page d'inscription (seminar-registration). Une information absente
    affiche son emplacement entre crochets, à fournir par la DACCSL.
--}}
<dl class="sem-facts small">
    <div>
        <dt><x-oic.icon name="calendar" :size="18" :label="__('Dates')" /></dt>
        <dd>{{ $seminar['dates'] ?? __('[Date à fournir par la DACCSL]') }}</dd>
    </div>
    <div>
        <dt><x-oic.icon name="clock" :size="18" :label="__('Durée')" /></dt>
        <dd>{{ $seminar['duration'] !== '' ? $seminar['duration'] : __('[Durée à fournir par la DACCSL]') }}</dd>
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
        <dt><x-oic.icon name="check" :size="18" :label="__('Participation')" /></dt>
        <dd>{{ $seminar['fee'] !== '' ? $seminar['fee'] : __('[Frais de participation à fournir par la DACCSL]') }}</dd>
    </div>
</dl>
