<header class="inv-hero pw-hero {{ $heroMedia ? 'pw-hero--photo' : '' }}" id="top">
    <div class="pw-panel">
        @include('templates.pichwai.parts.garland', ['class' => 'pw-garland-hero'])
        @include('templates.pichwai.parts.art', ['art' => 'kadamba', 'class' => 'pw-tree pw-tree-l'])
        @include('templates.pichwai.parts.art', ['art' => 'kadamba', 'class' => 'pw-tree pw-tree-r'])

        <div class="pw-hero-inner">
            <p class="pw-invocation">{{ __('invitation.invocation') }}</p>

            <div class="pw-window">
                @include('templates.pichwai.parts.art', ['art' => 'lotus', 'class' => 'pw-finial'])
                <div class="pw-window-frame">
                    <div class="pw-window-pane">
                        @if ($heroMedia)
                            @include('templates._shared.parts.hero-media')
                        @else
                            @include('templates.pichwai.parts.fan', ['class' => 'pw-fan-hero', 'initials' => \App\Support\Initial::of($bride).'·'.\App\Support\Initial::of($groom)])
                        @endif
                    </div>
                </div>
            </div>

            <p class="pw-headline">{{ $headline }}</p>
            <h1 class="pw-names">
                <span class="pw-name">{{ $bride }}</span>
                <span class="pw-and">{{ __('invitation.and') }}</span>
                <span class="pw-name">{{ $groom }}</span>
            </h1>
            <p class="pw-tagline">{{ $tagline }}</p>
            @if ($weddingDate)
                <p class="pw-hero-date">
                    <span>{{ $weddingDate }}</span>
                    @if ($weddingTime)<span class="pw-hero-time">{{ $weddingTime }}</span>@endif
                </p>
            @endif
        </div>

        @include('templates.pichwai.parts.pond', ['class' => 'pw-pond-hero', 'cows' => true])
    </div>
</header>
