<header class="inv-hero rj-hero" id="top">
    @if ($heroMedia)
        @include('templates._shared.parts.hero-media')
        <div class="rj-hero-shade" aria-hidden="true"></div>
    @endif

    <div class="rj-arch">
        {{-- Palace arch (mehrab) frame drawn in gold --}}
        <svg class="rj-arch-frame" viewBox="0 0 300 420" preserveAspectRatio="none" fill="none" aria-hidden="true">
            <path d="M8 412 V170 C8 120 40 80 90 60 C120 48 138 30 150 8 C162 30 180 48 210 60 C260 80 292 120 292 170 V412 Z" stroke="currentColor" stroke-width="2.2"/>
            <path d="M20 400 V174 C20 130 50 94 96 74 C124 62 140 46 150 28 C160 46 176 62 204 74 C250 94 280 130 280 174 V400 Z" stroke="currentColor" stroke-width="1" opacity=".7"/>
            <circle cx="150" cy="8" r="5" fill="currentColor"/>
        </svg>

        <div class="rj-arch-inner">
            <p class="rj-shri">{{ __('invitation.shri') }}</p>
            <p class="rj-headline">{{ $headline }}</p>
            <h1 class="rj-names">
                <span>{{ $bride }}</span>
                <span class="rj-and">{{ __('invitation.and') }}</span>
                <span>{{ $groom }}</span>
            </h1>
            <p class="rj-tagline">{{ $tagline }}</p>
        </div>
    </div>

    @if ($weddingDate)
        <p class="rj-ribbon">{{ $weddingDate }}@if ($weddingTime) · {{ $weddingTime }}@endif</p>
    @endif
</header>
