<header class="inv-hero pp-hero" id="top">
    @include('templates._shared.parts.hero-media')
    <div class="pp-hero-overlay" aria-hidden="true"></div>
    <div class="pp-toran" aria-hidden="true"></div>

    <p class="pp-invocation">{{ __('invitation.invocation') }}</p>

    <div class="pp-hero-inner">
        <p class="pp-headline">{{ $headline }}</p>
        <h1 class="pp-names">
            <span>{{ $bride }}</span>
            <span class="pp-heart" aria-hidden="true">❤</span>
            <span>{{ $groom }}</span>
        </h1>
        <p class="pp-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="pp-hero-date">{{ $weddingDate }}@if ($weddingTime)<br>{{ $weddingTime }}@endif</p>
        @endif
    </div>
</header>
