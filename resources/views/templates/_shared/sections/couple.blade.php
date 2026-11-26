<section class="inv-section inv-s-couple reveal" id="couple">
    @include('templates._shared.parts.heading')
    <div class="inv-couple">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as [$side, $title, $name, $about, $photo])
            <div class="inv-person inv-person-{{ $side }}">
                @if ($photo)<img class="inv-person-photo" src="{{ $photo }}" alt="{{ $name }}" loading="lazy">@endif
                <p class="inv-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="inv-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="inv-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
