{{--
    OIC.Timeline — frise chronologique horizontale du design system.
    Prop : items = [['year' => …, 'title' => …, 'text' => …, 'highlight' => bool], …].
    (La page Histoire moderne utilise sa frise verticale .hist-v, voir Histoire.dc.html.)
--}}
@props(['items' => []])

<ol {{ $attributes->class(['oic-tl']) }}>
    @foreach ($items as $item)
        <li @class(['oic-tl__item', 'is-hl' => ! empty($item['highlight'])])>
            <span class="oic-tl__year stat">{{ $item['year'] }}</span>
            <span class="oic-tl__dot" aria-hidden="true"></span>
            <div class="oic-tl__text">
                <p class="oic-tl__title h4">{{ $item['title'] }}</p>
                @if (! empty($item['text']))
                    <p class="small">{{ $item['text'] }}</p>
                @endif
            </div>
        </li>
    @endforeach
</ol>
