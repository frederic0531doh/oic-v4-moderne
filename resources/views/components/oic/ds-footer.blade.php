{{--
    OIC.Footer — pied de page du design system, d'après components/bundle.js.
    Nommé « ds-footer » car <x-oic.footer> est le pied de page moderne (bloc v-moderne de Footer.dc.html),
    seul utilisé par le site. Props : logoSrc, contact (['address', 'phone', 'email']),
    columns ([['title' => …, 'links' => [libellé | ['label' => …, 'href' => …]]]]), legal.
--}}
@props(['logoSrc' => null, 'contact' => [], 'columns' => [], 'legal' => null])

<footer {{ $attributes->class(['oic-footer']) }}>
    <x-oic.flag-line class="oic-footer__flag" width="100%" />
    <div class="oic-footer__inner">
        <div class="oic-footer__brand">
            @if ($logoSrc)
                <img src="{{ $logoSrc }}" alt="Office Ivoirien des Chargeurs">
            @endif
            <address class="small">
                @if (! empty($contact['address']))
                    <p><x-oic.icon name="map-pin" :size="16" /><span>{{ $contact['address'] }}</span></p>
                @endif
                @if (! empty($contact['phone']))
                    <p><x-oic.icon name="phone" :size="16" /><span>{{ $contact['phone'] }}</span></p>
                @endif
                @if (! empty($contact['email']))
                    <p><x-oic.icon name="mail" :size="16" /><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></p>
                @endif
            </address>
        </div>
        @foreach ($columns as $column)
            <div class="oic-footer__col">
                <p class="oic-footer__head eyebrow">{{ $column['title'] }}</p>
                <ul>
                    @foreach ($column['links'] ?? [] as $link)
                        @php
                            $link = is_string($link) ? ['label' => $link] : $link;
                        @endphp
                        <li><a href="{{ $link['href'] ?? '#' }}" class="small">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
    <div class="oic-footer__legal caption">
        <span>{{ $legal ?? '© Office Ivoirien des Chargeurs (OIC)' }}</span>
        <span>www.oic.ci</span>
    </div>
</footer>
