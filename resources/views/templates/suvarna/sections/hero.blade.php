<header class="inv-hero sv-hero {{ $heroMedia ? 'sv-hero-has-media' : '' }}" id="top">
    @include('templates._shared.parts.hero-media')
    <div class="sv-hero-shade" aria-hidden="true"></div>
    <div class="sv-rays" aria-hidden="true"></div>

    <div class="sv-frame">
        @include('templates.suvarna.parts.corners')
        @include('templates.suvarna.parts.fan', ['class' => 'sv-frame-fan'])

        <p class="sv-shri">{{ __('invitation.invocation') }}</p>
        <p class="sv-headline">{{ $headline }}</p>

        <h1 class="sv-names">
            <span class="sv-name sv-foil">{{ $bride }}</span>
            <span class="sv-and"><i aria-hidden="true"></i>{{ __('invitation.and') }}<i aria-hidden="true"></i></span>
            <span class="sv-name sv-foil">{{ $groom }}</span>
        </h1>

        <p class="sv-tagline">{{ $tagline }}</p>
        @include('templates.suvarna.parts.rule')

        @if ($weddingDate)
            <p class="sv-hero-date">
                <span>{{ $weddingDate }}</span>
                @if ($weddingTime)<span class="sv-hero-time">{{ $weddingTime }}</span>@endif
            </p>
        @endif
    </div>
</header>
