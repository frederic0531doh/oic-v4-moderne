{{--
    OIC.Quote — bandeau citation. Props : author, role. Slot : la citation, sans guillemets (le composant les ajoute).
--}}
@props(['author', 'role' => null])

<figure {{ $attributes->class(['oic-quote']) }}>
    <blockquote class="oic-quote__text">“{!! trim($slot) !!}”</blockquote>
    <span class="oic-quote__rule" aria-hidden="true"></span>
    <figcaption class="oic-quote__by small"><span>{{ $author }}</span>@if ($role)<span class="oic-quote__role">{{ $role }}</span>@endif</figcaption>
</figure>
