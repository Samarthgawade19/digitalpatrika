<header class="inv-hero ad-hero" id="top">
    <p class="ad-invocation">{{ __('invitation.shri') }}</p>

    <div class="ad-arch">
        @if ($heroMedia)
            @include('templates._shared.parts.hero-media')
        @elseif ($couplePhoto)
            <img class="inv-hero-media" src="{{ $couplePhoto }}" alt="" fetchpriority="high">
        @else
            <div class="ad-monogram" aria-hidden="true">
                <span>{{ \App\Support\Initial::of($bride) }}</span>
                <span class="ad-monogram-amp">&</span>
                <span>{{ \App\Support\Initial::of($groom) }}</span>
            </div>
        @endif
    </div>

    <p class="ad-headline">{{ $headline }}</p>
    <h1 class="ad-names">
        <span>{{ $bride }}</span>
        <span class="ad-and">{{ __('invitation.and') }}</span>
        <span>{{ $groom }}</span>
    </h1>
    <p class="ad-tagline">{{ $tagline }}</p>

    @if ($weddingDate)
        <p class="ad-dateline">
            @foreach (array_filter([...explode(', ', $weddingDate, 2), $weddingTime]) as $part)
                <span>{{ $part }}</span>
            @endforeach
        </p>
    @endif

    @include('templates.adhunik.parts.sprig', ['class' => 'ad-sprig-hero'])
</header>
