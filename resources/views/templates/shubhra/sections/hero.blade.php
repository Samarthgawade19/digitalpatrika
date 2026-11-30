<header class="inv-hero sb-hero {{ $heroMedia ? 'sb-hero-has-media' : 'sb-hero-type' }}" id="top">
    <div class="sb-mast">
        <span class="sb-mast-shri">{{ __('invitation.shri') }}</span>
        <span class="sb-mast-line" aria-hidden="true"></span>
        <span class="sb-mast-head">{{ $headline }}</span>
    </div>

    <div class="sb-hero-visual">
        @if ($heroMedia)
            @include('templates._shared.parts.hero-media')
            <div class="sb-hero-shade" aria-hidden="true"></div>
        @else
            <div class="sb-hero-initials" aria-hidden="true">
                <span class="sb-ini-a">{{ $sbFirst($bride) }}</span>
                <span class="sb-ini-amp">&amp;</span>
                <span class="sb-ini-b">{{ $sbFirst($groom) }}</span>
            </div>
        @endif

        @if ($weddingDate && $sbDate['split'])
            <p class="sb-hero-badge" aria-hidden="true">
                <span class="sb-hero-badge-day">{{ $sbDate['day'] }}</span>
                <span class="sb-hero-badge-month">{{ $sbDate['month'] }}<br>{{ $sbDate['year'] }}</span>
            </p>
        @endif
    </div>

    <div class="sb-hero-text">
        <h1 class="sb-names">
            <span class="sb-name">{{ $bride }}</span>
            <span class="sb-and">{{ __('invitation.and') }}</span>
            <span class="sb-name">{{ $groom }}</span>
        </h1>
        <p class="sb-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="sb-hero-date">
                <span>{{ $weddingDate }}</span>
                @if ($weddingTime)<span>{{ $weddingTime }}</span>@endif
            </p>
        @endif
    </div>
</header>
