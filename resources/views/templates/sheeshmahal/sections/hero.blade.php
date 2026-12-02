<header class="inv-hero shm-hero {{ $heroMedia ? 'shm-hero--photo' : '' }}" id="top">
    <div class="shm-lanterns" aria-hidden="true">
        @include('templates.sheeshmahal.parts.lantern', ['len' => 34, 'class' => 'shm-lantern-1', 'delay' => 0])
        @include('templates.sheeshmahal.parts.lantern', ['len' => 120, 'class' => 'shm-lantern-2', 'delay' => -1.6])
        @include('templates.sheeshmahal.parts.lantern', ['len' => 120, 'class' => 'shm-lantern-3', 'delay' => -.8])
        @include('templates.sheeshmahal.parts.lantern', ['len' => 34, 'class' => 'shm-lantern-4', 'delay' => -2.4])
    </div>
    @include('templates.sheeshmahal.parts.sparkles', ['spots' => [[8, 44, 22, 0], [92, 40, 18, 1.1], [16, 64, 14, 2.2], [86, 60, 24, .5], [6, 84, 16, 1.6], [94, 80, 14, 2.8], [30, 6, 12, 3.2], [70, 8, 16, .9], [24, 92, 18, 2], [78, 94, 12, 1.4]]])

    <div class="shm-hero-inner">
        <p class="shm-invocation">{{ __('invitation.invocation') }}</p>

        @include('templates.sheeshmahal.parts.arch', [
            'hero' => true,
            'class' => 'shm-arch-hero',
            'initials' => [\App\Support\Initial::of($bride), \App\Support\Initial::of($groom)],
        ])

        <div class="shm-hero-text">
            <p class="shm-headline">{{ $headline }}</p>
            <h1 class="shm-names">
                <span class="shm-name">{{ $bride }}</span>
                <span class="shm-and">{{ __('invitation.and') }}</span>
                <span class="shm-name">{{ $groom }}</span>
            </h1>
            <p class="shm-tagline">{{ $tagline }}</p>
            @if ($weddingDate)
                <p class="shm-hero-date">
                    <span>{{ $weddingDate }}</span>
                    @if ($weddingTime)<span class="shm-hero-time">{{ $weddingTime }}</span>@endif
                </p>
            @endif
        </div>
    </div>
</header>
