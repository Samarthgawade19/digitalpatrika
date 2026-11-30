<section class="inv-section ad-couple reveal" id="couple">
    @include('templates._shared.parts.heading')
    <div class="ad-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            <div class="ad-person">
                <div class="ad-portrait">
                    @if ($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span aria-hidden="true">{{ \App\Support\Initial::of($name) }}</span>
                    @endif
                </div>
                <p class="ad-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="ad-person-name"><small>{{ $title }}</small> {{ $name }}</h3>
                @if ($about)<p class="ad-about">{{ $about }}</p>@endif
            </div>
            @if ($i === 0)<span class="ad-couple-amp" aria-hidden="true">&</span>@endif
        @endforeach
    </div>
    @if ($invitation->introduction_mr && ! $hasSection(\App\Enums\SectionType::Introduction))
        <p class="ad-intro">{{ $invitation->introduction_mr }}</p>
    @endif
</section>
