@php($initial = fn ($s) => \App\Support\Initial::of($s))
<section class="inv-section sv-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    <div class="sv-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="sv-couple-amp" aria-hidden="true"><span><b>&amp;</b></span></div>
            @endif
            <div class="sv-person sv-person-{{ $side }}">
                <div class="sv-portrait">
                    <div class="sv-portrait-inner">
                        @if ($photo)
                            <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                        @else
                            @include('templates.suvarna.parts.monogram', ['letters' => [$initial($name)]])
                        @endif
                    </div>
                </div>
                <p class="sv-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="sv-person-name">
                    <span class="sv-person-title">{{ $title }}</span>
                    <span class="sv-foil">{{ $name }}</span>
                </h3>
                @if ($about)<p class="sv-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>

    @if ($couplePhoto)
        <figure class="sv-couple-photo">
            @include('templates.suvarna.parts.corners')
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} & {{ $groom }}" loading="lazy">
        </figure>
    @endif
</section>
