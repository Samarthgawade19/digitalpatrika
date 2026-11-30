<header class="inv-hero kk-hero {{ $heroMedia ? 'kk-hero-photo' : '' }}" id="top">
    @include('templates._shared.parts.hero-media')
    <div class="kk-hero-shade" aria-hidden="true"></div>

    <div class="kk-scene" aria-hidden="true">
        <span class="kk-sun"></span>
        <svg class="kk-birds" viewBox="0 0 120 40">
            <path d="M4 18 Q10 10 16 18 Q22 10 28 18"/>
            <path d="M40 8 Q45 2 50 8 Q55 2 60 8"/>
            <path d="M70 24 Q74 19 78 24 Q82 19 86 24"/>
        </svg>
        <div class="kk-sea">
            <span class="kk-glint kk-glint-1"></span><span class="kk-glint kk-glint-2"></span><span class="kk-glint kk-glint-3"></span>
        </div>
        @include('templates.kokan.parts.boat')
        <span class="kk-wave kk-wave-1"></span>
        <span class="kk-wave kk-wave-2"></span>
        <span class="kk-wave kk-wave-3"></span>
        @include('templates.kokan.parts.palm', ['class' => 'kk-palm-left'])
        @include('templates.kokan.parts.palm', ['class' => 'kk-palm-right'])
    </div>

    <div class="kk-hero-inner">
        <p class="kk-invocation">{{ __('invitation.invocation') }}</p>
        <p class="kk-headline">{{ $headline }}</p>
        <h1 class="kk-names">
            <span>{{ $bride }}</span>
            <span class="kk-amp">{{ __('invitation.and') }}</span>
            <span>{{ $groom }}</span>
        </h1>
        <p class="kk-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="kk-hero-date">{{ $weddingDate }}@if ($weddingTime)<span class="kk-dot" aria-hidden="true"></span>{{ $weddingTime }}@endif</p>
        @endif
    </div>
</header>
