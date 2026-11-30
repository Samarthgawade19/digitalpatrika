<header class="inv-hero sm-hero {{ $heroMedia ? 'sm-hero--photo' : '' }}" id="top">
    @include('templates._shared.parts.hero-media')
    <div class="sm-hero-veil" aria-hidden="true"></div>
    @include('templates.samai.parts.bells')

    <div class="sm-hero-inner">
        <p class="sm-invocation">{{ __('invitation.invocation') }}</p>
        <p class="sm-headline">{{ $headline }}</p>
        <h1 class="sm-names">
            <span class="sm-name">{{ $bride }}</span>
            <span class="sm-and">{{ __('invitation.and') }}</span>
            <span class="sm-name">{{ $groom }}</span>
        </h1>
        <p class="sm-tagline">{{ $tagline }}</p>

        <div class="sm-hero-lamps">
            @include('templates.samai.parts.samai', ['class' => 'sm-samai-hero'])
            @if ($weddingDate)
                <p class="sm-hero-date">
                    <span>{{ $weddingDate }}</span>
                    @if ($weddingTime)<span class="sm-hero-time">{{ $weddingTime }}</span>@endif
                </p>
            @endif
            @include('templates.samai.parts.samai', ['class' => 'sm-samai-hero'])
        </div>
    </div>

    @include('templates.samai.parts.diyas', ['count' => 7, 'class' => 'sm-diyas-ledge'])
</header>
