<header class="inv-hero mk-hero {{ $heroMedia ? 'mk-hero--photo' : '' }}" id="top">
    @include('templates.makhmal.parts.pearls', ['class' => 'mk-pearls-hero'])
    @include('templates.makhmal.parts.pearls', ['class' => 'mk-pearls-wide', 'span' => 16])
    @include('templates.makhmal.parts.sparkles', ['spots' => [[9, 30, 20, 0], [91, 27, 24, 1.2], [20, 50, 14, 2.1], [82, 47, 16, .6], [12, 72, 22, 1.7], [88, 68, 14, 2.6], [27, 21, 12, 3.1], [73, 17, 14, .9], [30, 86, 16, 2.4], [70, 88, 18, 1.4]]])

    <div class="mk-hero-inner">
        <p class="mk-invocation">{{ __('invitation.invocation') }}</p>

        <div class="mk-hero-art">
            @include('templates.makhmal.parts.frame', [
                'hero' => true,
                'class' => 'mk-frame-hero',
                'initials' => [\App\Support\Initial::of($bride), \App\Support\Initial::of($groom)],
            ])
            @include('templates.makhmal.parts.rose', ['class' => 'mk-rose-hero'])
        </div>

        <div class="mk-hero-text">
            <p class="mk-headline">{{ $headline }}</p>
            <h1 class="mk-names">
                <span class="mk-name">{{ $bride }}</span>
                <span class="mk-and">{{ __('invitation.and') }}</span>
                <span class="mk-name">{{ $groom }}</span>
            </h1>
            <p class="mk-tagline">{{ $tagline }}</p>
            @if ($weddingDate)
                <p class="mk-hero-date">
                    <span>{{ $weddingDate }}</span>
                    @if ($weddingTime)<span class="mk-hero-time">{{ $weddingTime }}</span>@endif
                </p>
            @endif
        </div>
    </div>
</header>
