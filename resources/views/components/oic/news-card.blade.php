{{--
    OIC.NewsCard — carte d'actualité. Props : title, href, date, category, excerpt, image, imageAlt, placeholderSrc, layout (column · row).
    Le titre est le seul lien de la carte.
--}}
@props(['title', 'href' => '#', 'date' => null, 'category' => null, 'excerpt' => null, 'image' => null, 'imageAlt' => '', 'placeholderSrc' => null, 'layout' => 'column'])

<article {{ $attributes->class(['oic-news', 'oic-news--row' => $layout === 'row']) }}>
    <div class="oic-news__media">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $imageAlt }}">
        @elseif ($placeholderSrc)
            <img class="oic-news__ph" src="{{ $placeholderSrc }}" alt="">
        @endif
    </div>
    <div class="oic-news__body">
        <p class="oic-news__meta caption">@if ($category)<span class="oic-news__cat">{{ $category }}</span>@endif @if ($date)<time>{{ $date }}</time>@endif</p>
        <h3 class="oic-news__title h4"><a href="{{ $href }}">{{ $title }}</a></h3>
        @if ($excerpt)
            <p class="oic-news__ex small">{{ $excerpt }}</p>
        @endif
    </div>
</article>
