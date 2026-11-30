<section class="inv-section sm-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <figure class="sm-couple-photo">
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy">
        </figure>
    @endif

    <div class="sm-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="sm-couple-and" aria-hidden="true">
                    @include('templates.samai.parts.diya')
                    <span>{{ __('invitation.and') }}</span>
                </div>
            @endif
            <div class="sm-person sm-person-{{ $side }}">
                <div class="sm-portrait">
                    @if ($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span class="sm-initial" aria-hidden="true">{{ \App\Support\Initial::of($name) }}</span>
                    @endif
                </div>
                <p class="sm-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="sm-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="sm-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
