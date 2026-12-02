<header class="inv-hero mh-hero {{ $heroMedia ? 'mh-hero--photo' : '' }}" id="top">
    <div class="mh-band mh-band-top" aria-hidden="true"></div>
    @foreach (['tl', 'tr', 'bl', 'br'] as $corner)
        @include('templates.mehendi.parts.art', ['art' => 'paisley', 'class' => 'mh-corner mh-corner-'.$corner])
    @endforeach

    <div class="mh-hero-inner">
        <p class="mh-invocation">{{ __('invitation.invocation') }}</p>

        <div class="mh-hero-mandala">
            @include('templates.mehendi.parts.art', ['art' => 'mandala', 'class' => 'mh-hero-art'])
            <div class="mh-hero-heart">
                @if ($heroMedia)
                    @include('templates._shared.parts.hero-media')
                @else
                    <span class="mh-hero-mono" aria-hidden="true">
                        <span>{{ \App\Support\Initial::of($bride) }}</span>
                        <span class="mh-hero-mono-dot">❀</span>
                        <span>{{ \App\Support\Initial::of($groom) }}</span>
                    </span>
                @endif
            </div>
        </div>

        <p class="mh-headline">{{ $headline }}</p>
        <h1 class="mh-names">
            <span class="mh-name">{{ $bride }}</span>
            <span class="mh-and">{{ __('invitation.and') }}</span>
            <span class="mh-name">{{ $groom }}</span>
        </h1>
        <p class="mh-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="mh-hero-date">
                <span>{{ $weddingDate }}</span>
                @if ($weddingTime)<span class="mh-hero-time">{{ $weddingTime }}</span>@endif
            </p>
        @endif
    </div>
    <div class="mh-band mh-band-bottom" aria-hidden="true"></div>
</header>
