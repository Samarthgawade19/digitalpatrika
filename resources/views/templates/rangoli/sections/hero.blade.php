{{-- Hero: a blooming, slowly turning rangoli mandala with the hero photo/video (or a monogram) at its heart. --}}
@php($rgInitial = fn ($n) => \App\Support\Initial::of($n))
<header class="inv-hero rg-hero" id="top">
    <div class="rg-confetti" aria-hidden="true"></div>
    <p class="rg-shri">{{ __('invitation.invocation') }}</p>

    <div class="rg-bloom">
        @include('templates.rangoli.parts.mandala', ['class' => 'rg-hero-mandala'])
        <div class="rg-heart">
            @if ($heroMedia)
                @include('templates._shared.parts.hero-media')
            @else
                <span class="rg-heart-mono" aria-hidden="true">{{ $rgInitial($bride) }}<i>&amp;</i>{{ $rgInitial($groom) }}</span>
            @endif
        </div>
    </div>

    <div class="rg-hero-text">
        <p class="rg-headline">{{ $headline }}</p>
        <h1 class="rg-names">
            <span class="rg-name">{{ $bride }}</span>
            <span class="rg-and">{{ __('invitation.and') }}</span>
            <span class="rg-name">{{ $groom }}</span>
        </h1>
        <p class="rg-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="rg-hero-date">
                <span>{{ $weddingDate }}</span>
                @if ($weddingTime)<span class="rg-hero-time">{{ $weddingTime }}</span>@endif
            </p>
        @endif
    </div>
</header>
