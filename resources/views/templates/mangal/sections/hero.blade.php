<header class="inv-hero mg-hero {{ $heroMedia ? 'mg-hero--photo' : '' }}" id="top">
    @if ($heroMedia)
        @include('templates._shared.parts.hero-media')
        <div class="mg-hero-shade" aria-hidden="true"></div>
    @else
        <div class="mg-sunburst" aria-hidden="true"></div>
    @endif

    @include('templates.mangal.parts.toran')

    {{-- hanging marigold strands at both edges --}}
    <div class="mg-strand mg-strand--l" aria-hidden="true"></div>
    <div class="mg-strand mg-strand--r" aria-hidden="true"></div>

    {{-- banana leaves framing the lower corners --}}
    <div class="mg-banana-pair mg-banana-pair--l" aria-hidden="true">
        @include('templates.mangal.parts.banana', ['class' => 'mg-banana--a'])
        @include('templates.mangal.parts.banana', ['class' => 'mg-banana--b'])
    </div>
    <div class="mg-banana-pair mg-banana-pair--r" aria-hidden="true">
        @include('templates.mangal.parts.banana', ['class' => 'mg-banana--a'])
        @include('templates.mangal.parts.banana', ['class' => 'mg-banana--b'])
    </div>

    <div class="mg-hero-inner">
        <p class="mg-invocation">{{ __('invitation.invocation') }}</p>
        @include('templates.mangal.parts.kalash', ['class' => 'mg-hero-kalash'])
        <p class="mg-headline">{{ $headline }}</p>
        <h1 class="mg-names">
            <span class="mg-name">{{ $bride }}</span>
            <span class="mg-and"><span>{{ __('invitation.and') }}</span></span>
            <span class="mg-name">{{ $groom }}</span>
        </h1>
        <p class="mg-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="mg-hero-date">
                <span class="mg-hero-date-label">{{ __('invitation.muhurat') }}</span>
                <span class="mg-hero-date-value">{{ $weddingDate }}</span>
                @if ($weddingTime)<span class="mg-hero-date-time">{{ $weddingTime }}</span>@endif
            </p>
        @endif
    </div>
</header>
