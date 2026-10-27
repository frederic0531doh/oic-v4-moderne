{{--
    OIC.ServiceCard — carte d'un service. Props : sigle, title, description, href, linkLabel, external.
--}}
@props(['sigle', 'title', 'description' => null, 'href' => '#', 'linkLabel' => null, 'external' => false])

<article {{ $attributes->class(['oic-scard']) }}>
    <div class="oic-scard__sigle">{{ $sigle }}</div>
    <div class="oic-scard__body">
        <h3 class="oic-scard__title h4">{{ $title }}</h3>
        @if ($description)
            <p class="oic-scard__desc small">{{ $description }}</p>
        @endif
        <a class="oic-scard__link button" href="{{ $href }}" @if ($external) target="_blank" rel="noopener" @endif>{{ $linkLabel ?? __('oic.common.read_more') }}<x-oic.icon :name="$external ? 'external-link' : 'arrow-right'" :size="16" />@if ($external)<span class="oic-sr"> {{ __('oic.common.new_tab') }}</span>@endif</a>
    </div>
</article>
