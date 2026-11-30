<section class="inv-section rj-couple reveal" id="couple">
    @include('templates._shared.parts.heading')
    <div class="rj-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as [$side, $title, $name, $about, $photo])
            <div class="rj-panel rj-person">
                <div class="rj-medallion">
                    @if ($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span aria-hidden="true">{{ \App\Support\Initial::of($name) }}</span>
                    @endif
                </div>
                <p class="rj-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="rj-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="rj-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
    @if ($couplePhoto)
        <div class="rj-couple-photo"><img src="{{ $couplePhoto }}" alt="{{ $bride }} ❤ {{ $groom }}" loading="lazy"></div>
    @endif
</section>
