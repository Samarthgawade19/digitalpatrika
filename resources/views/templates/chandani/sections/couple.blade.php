<section class="inv-section ch-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <figure class="ch-couple-photo">
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} ❤ {{ $groom }}" loading="lazy">
        </figure>
    @endif

    <div class="ch-pair">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            <div class="ch-person ch-person-{{ $side }}">
                <div class="ch-orbit">
                    @if ($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span class="ch-initial" aria-hidden="true">{{ \App\Support\Initial::of($name) }}</span>
                    @endif
                </div>
                <p class="ch-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="ch-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="ch-person-about">{{ $about }}</p>@endif
            </div>
            @if ($i === 0)
                <span class="ch-pair-link" aria-hidden="true">@include('templates.chandani.parts.crescent')</span>
            @endif
        @endforeach
    </div>
</section>
