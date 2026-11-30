<header class="inv-hero pt-hero {{ $heroMedia ? 'pt-hero--photo' : '' }}" id="top">
    @include('templates._shared.parts.hero-media')
    <div class="pt-hero-veil" aria-hidden="true"></div>
    <div class="pt-zari pt-zari-top" aria-hidden="true"></div>

    <div class="pt-hero-inner">
        <p class="pt-invocation">{{ __('invitation.invocation') }}</p>
        @include('templates.paithani.parts.pallu', ['class' => 'pt-pallu-hero'])
        <p class="pt-headline">{{ $headline }}</p>
        <h1 class="pt-names">
            <span class="pt-name">{{ $bride }}</span>
            <span class="pt-and">{{ __('invitation.and') }}</span>
            <span class="pt-name">{{ $groom }}</span>
        </h1>
        <p class="pt-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="pt-hero-date">
                <span>{{ $weddingDate }}</span>
                @if ($weddingTime)<span class="pt-hero-time">{{ $weddingTime }}</span>@endif
            </p>
        @endif
    </div>

    <div class="pt-zari pt-zari-bottom" aria-hidden="true"></div>
</header>
