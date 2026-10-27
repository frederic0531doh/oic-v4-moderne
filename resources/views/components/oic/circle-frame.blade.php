{{--
    OIC.CircleFrame — photo en cercle avec arcs (devient une photo arrondie avec halo dans le thème moderne).
    Props : src, alt, size (px, 280 par défaut).
--}}
@props(['src' => null, 'alt' => null, 'size' => 280])

<figure {{ $attributes->class(['oic-circle']) }} style="width: {{ (int) $size }}px; height: {{ (int) $size }}px">
    <span class="oic-circle__img" @if ($src) style="background-image: url('{{ $src }}')" @endif @if ($alt) role="img" aria-label="{{ $alt }}" @endif></span>
    <span class="oic-circle__arc oic-circle__arc--1" aria-hidden="true"></span>
    <span class="oic-circle__arc oic-circle__arc--2" aria-hidden="true"></span>
</figure>
