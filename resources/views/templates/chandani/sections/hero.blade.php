<header class="inv-hero ch-hero" id="top">
    <div class="ch-hero-sky" aria-hidden="true">
        @include('templates.chandani.parts.stars')
        <span class="ch-shooting"></span>
        <span class="ch-shooting ch-shooting-2"></span>
    </div>

    <p class="ch-invocation">{{ __('invitation.invocation') }}</p>

    <div class="ch-moon {{ $heroMedia ? 'ch-moon-photo' : '' }}">
        <span class="ch-moon-halo" aria-hidden="true"></span>
        <div class="ch-moon-disc">
            @if ($heroMedia)
                @include('templates._shared.parts.hero-media')
                <span class="ch-moon-tint" aria-hidden="true"></span>
            @else
                <span class="ch-crater ch-crater-1" aria-hidden="true"></span>
                <span class="ch-crater ch-crater-2" aria-hidden="true"></span>
                <span class="ch-crater ch-crater-3" aria-hidden="true"></span>
                <span class="ch-monogram" aria-hidden="true">{{ \App\Support\Initial::of($bride) }}<i>✦</i>{{ \App\Support\Initial::of($groom) }}</span>
            @endif
        </div>
    </div>

    <div class="ch-hero-text">
        <p class="ch-headline">{{ $headline }}</p>
        <h1 class="ch-names">
            <span class="ch-name">{{ $bride }}</span>
            <span class="ch-and">{{ __('invitation.and') }}</span>
            <span class="ch-name">{{ $groom }}</span>
        </h1>
        <p class="ch-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="ch-hero-date">
                @include('templates.chandani.parts.crescent')
                <span class="ch-hero-when"><span>{{ $weddingDate }}</span>@if ($weddingTime)<b aria-hidden="true">✦</b><span>{{ $weddingTime }}</span>@endif</span>
            </p>
        @endif
    </div>

    <svg class="ch-clouds" viewBox="0 0 400 80" preserveAspectRatio="none" aria-hidden="true">
        <path class="ch-cloud-back" d="M0 50 C40 30 70 44 100 36 C130 20 170 30 190 40 C220 26 260 22 290 38 C320 28 360 30 400 44 V80 H0 Z"/>
        <path class="ch-cloud-front" d="M0 64 C30 52 60 60 90 54 C120 44 150 56 180 58 C210 48 250 46 280 56 C310 50 350 54 400 60 V80 H0 Z"/>
    </svg>
</header>
