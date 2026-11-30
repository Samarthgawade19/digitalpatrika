<section class="inv-section sb-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    <div class="sb-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as [$side, $title, $name, $about, $photo])
            <figure class="sb-person sb-person-{{ $side }}">
                <div class="sb-person-photo">
                    @if ($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span class="sb-person-initial" aria-hidden="true">{{ $sbFirst($name) }}</span>
                    @endif
                </div>
                <figcaption>
                    <p class="sb-person-role">{{ __('invitation.'.$side) }}</p>
                    <h3 class="sb-person-name"><span class="sb-person-title">{{ $title }}</span> {{ $name }}</h3>
                    @if ($about)<p class="sb-person-about">{{ $about }}</p>@endif
                </figcaption>
            </figure>
        @endforeach
    </div>

    @if ($couplePhoto)
        <figure class="sb-couple-photo">
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} & {{ $groom }}" loading="lazy">
            <figcaption>{{ $bride }} <span aria-hidden="true">&amp;</span> {{ $groom }}</figcaption>
        </figure>
    @endif
</section>
