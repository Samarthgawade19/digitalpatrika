{{--
    Hero background: looping muted video (with poster) or image.
    Video autoplay is muted + playsinline so mobile browsers allow it; invitation.js
    pauses it off-screen and for users who prefer reduced motion.
--}}
@if ($heroMedia?->isVideo())
    <video class="inv-hero-media" data-bg-video autoplay muted loop playsinline preload="metadata"
        @if (! empty($heroMedia->conversions['poster'])) poster="{{ $heroMedia->url('poster') }}" @endif
        aria-hidden="true">
        <source src="{{ $heroMedia->url() }}" type="{{ $heroMedia->mime_type }}">
    </video>
@elseif ($heroMedia?->isImage())
    <img class="inv-hero-media" src="{{ $heroMedia->url('lg') }}" alt="" fetchpriority="high" decoding="async">
@endif
