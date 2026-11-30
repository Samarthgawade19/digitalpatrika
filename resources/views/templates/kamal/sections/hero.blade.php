<header class="inv-hero km-hero {{ $heroMedia ? 'km-hero--photo' : 'km-hero--art' }}" id="top">
    @include('templates._shared.parts.hero-media')
    <div class="km-hero-wash" aria-hidden="true"></div>
    <div class="km-petals" aria-hidden="true">
        @for ($i = 0; $i < 10; $i++)<span></span>@endfor
    </div>

    <p class="km-invocation">{{ __('invitation.invocation') }}</p>

    <div class="km-hero-inner">
        @unless ($heroMedia)
            <div class="km-hero-bloom" aria-hidden="true">
                <svg class="km-hero-ring" viewBox="0 0 200 200" focusable="false"><use href="#km-ring"/></svg>
                <svg class="km-hero-lotus" viewBox="0 0 120 84" focusable="false"><use href="#km-lotus"/></svg>
            </div>
        @endunless
        <p class="km-headline">{{ $headline }}</p>
        <h1 class="km-names">
            <span class="km-name">{{ $bride }}</span>
            <span class="km-and">{{ __('invitation.and') }}</span>
            <span class="km-name">{{ $groom }}</span>
        </h1>
        <p class="km-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="km-hero-date">
                <span>{{ $weddingDate }}</span>
                @if ($weddingTime)<span class="km-hero-time">{{ $weddingTime }}</span>@endif
            </p>
        @endif
    </div>

    @include('templates.kamal.parts.pond', ['class' => 'km-pond--hero'])
</header>
