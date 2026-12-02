<header class="inv-hero gj-hero {{ $heroMedia ? 'gj-hero--photo' : '' }}" id="top">
    <div class="gj-hero-sky" aria-hidden="true"></div>
    <div class="gj-petals" aria-hidden="true">
        @for ($i = 0; $i < 14; $i++)<span></span>@endfor
    </div>
    <div class="gj-valance" aria-hidden="true"></div>
    <div class="gj-toran" aria-hidden="true"></div>

    <div class="gj-hero-inner">
        <p class="gj-invocation">{{ __('invitation.invocation') }}</p>

        <div class="gj-stage">
            @include('templates.gajraj.parts.palace', ['class' => 'gj-palace-hero'])
            <div class="gj-arch gj-arch-hero">
                <div class="gj-arch-inner">
                    @if ($heroMedia)
                        @include('templates._shared.parts.hero-media')
                    @else
                        <div class="gj-arch-monogram" aria-hidden="true">
                            @include('templates.gajraj.parts.chhatri', ['class' => 'gj-mono-chhatri'])
                            <span class="gj-mono-letters">{{ \App\Support\Initial::of($bride) }}<small>❀</small>{{ \App\Support\Initial::of($groom) }}</span>
                        </div>
                    @endif
                </div>
            </div>
            @include('templates.gajraj.parts.elephant', ['class' => 'gj-elephant-left'])
            @include('templates.gajraj.parts.elephant', ['class' => 'gj-elephant-right gj-elephant-flip'])
        </div>

        <p class="gj-headline">{{ $headline }}</p>
        <h1 class="gj-names">
            <span class="gj-name">{{ $bride }}</span>
            <span class="gj-and">{{ __('invitation.and') }}</span>
            <span class="gj-name">{{ $groom }}</span>
        </h1>
        <p class="gj-tagline">{{ $tagline }}</p>
        @if ($weddingDate)
            <p class="gj-hero-date">
                <span>{{ $weddingDate }}</span>
                @if ($weddingTime)<span class="gj-hero-time">{{ $weddingTime }}</span>@endif
            </p>
        @endif
    </div>
</header>
