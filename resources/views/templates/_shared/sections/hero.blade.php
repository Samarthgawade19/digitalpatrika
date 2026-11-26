<header class="inv-hero" id="top">
    @include('templates._shared.parts.hero-media')
    <div class="inv-hero-inner">
        <p class="inv-hero-headline">{{ $headline }}</p>
        <h1 class="inv-hero-names">{{ $bride }} <span class="inv-heart" aria-hidden="true">❤</span> {{ $groom }}</h1>
        <p class="inv-hero-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="inv-hero-date">{{ $weddingDate }}@if ($weddingTime) · {{ $weddingTime }}@endif</p>
        @endif
    </div>
</header>
