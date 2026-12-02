<header class="inv-hero pw-hero {{ $heroMedia ? 'pw-hero--photo' : '' }}" id="top">
    <div class="pw-hero-sky" aria-hidden="true"></div>

    <div class="pw-hero-inner">
        <div class="pw-gate">
            <div class="pw-gate-view">
                @if ($heroMedia)
                    @include('templates._shared.parts.hero-media')
                @else
                    <div class="pw-gate-monogram" aria-hidden="true">
                        @include('templates.peshwai.parts.pagadi', ['class' => 'pw-mono-pagadi'])
                        <span class="pw-mono-letters">{{ \App\Support\Initial::of($bride) }}</span>
                        <span class="pw-mono-and">❖</span>
                        <span class="pw-mono-letters">{{ \App\Support\Initial::of($groom) }}</span>
                    </div>
                @endif
            </div>
            @include('templates.peshwai.parts.gate', ['class' => ''])
            <p class="pw-invocation">{{ __('invitation.invocation') }}</p>
        </div>

        <div class="pw-hero-text">
            <div class="pw-lintel" aria-hidden="true"></div>
            <p class="pw-headline">{{ $headline }}</p>
            <h1 class="pw-names">
                <span class="pw-name">{{ $bride }}</span>
                <span class="pw-and">{{ __('invitation.and') }}</span>
                <span class="pw-name">{{ $groom }}</span>
            </h1>
            <p class="pw-tagline">{{ $tagline }}</p>
            @if ($weddingDate)
                <div class="pw-hero-date">
                    @include('templates.peshwai.parts.kalash', ['class' => 'pw-kalash-date'])
                    <p>
                        <span>{{ $weddingDate }}</span>
                        @if ($weddingTime)<span class="pw-hero-time">{{ $weddingTime }}</span>@endif
                    </p>
                    @include('templates.peshwai.parts.kalash', ['class' => 'pw-kalash-date'])
                </div>
            @endif
        </div>
    </div>
</header>
