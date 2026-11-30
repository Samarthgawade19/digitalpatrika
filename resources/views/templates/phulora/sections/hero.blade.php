@php($pfParts = $weddingDate ? explode(', ', $weddingDate, 2) : [])
<header class="inv-hero pf-hero" id="top">
    @include('templates.phulora.parts.bunch', ['pos' => 'tl', 'class' => 'pf-hero-bunch-tl'])
    @include('templates.phulora.parts.bunch', ['pos' => 'tr', 'class' => 'pf-hero-bunch-tr'])

    <p class="pf-invocation">{{ __('invitation.invocation') }}</p>

    <div class="pf-frame {{ $heroMedia ? '' : 'pf-frame--mono' }}">
        @if ($heroMedia)
            @include('templates._shared.parts.hero-media')
            <span class="pf-frame-shade" aria-hidden="true"></span>
        @else
            <svg class="pf-frame-wreath" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><use href="#pf-wreath"/></svg>
            @include('templates.phulora.parts.monogram', ['names' => [$bride, $groom]])
        @endif
        <span class="pf-frame-mat" aria-hidden="true"></span>
        @include('templates.phulora.parts.bunch', ['pos' => 'br', 'class' => 'pf-frame-bunch'])
    </div>

    <div class="pf-hero-text">
        <p class="pf-headline">{{ $headline }}</p>
        <h1 class="pf-names">
            <span class="pf-name">{{ $bride }}</span>
            <span class="pf-and">{{ __('invitation.and') }}</span>
            <span class="pf-name">{{ $groom }}</span>
        </h1>
        <p class="pf-tagline">{{ $tagline }}</p>

        @if ($weddingDate)
            <div class="pf-dateline">
                @if (count($pfParts) === 2)<p class="pf-dateline-day">{{ $pfParts[0] }}</p>@endif
                <p class="pf-dateline-date">{{ end($pfParts) }}</p>
                @if ($weddingTime)<p class="pf-dateline-time">{{ $weddingTime }}</p>@endif
            </div>
        @endif
    </div>

    @include('templates.phulora.parts.bunch', ['pos' => 'bl', 'class' => 'pf-hero-bunch-bl'])
    @include('templates.phulora.parts.bunch', ['pos' => 'br', 'class' => 'pf-hero-bunch-br'])
</header>
