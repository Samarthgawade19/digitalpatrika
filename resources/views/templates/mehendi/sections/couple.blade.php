<section class="inv-section mh-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <figure class="mh-lace mh-couple-photo">
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy">
        </figure>
    @endif

    <div class="mh-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="mh-couple-and" aria-hidden="true">
                    @include('templates.mehendi.parts.art', ['art' => 'paisley', 'class' => 'mh-and-paisley'])
                    <span>{{ __('invitation.and') }}</span>
                    @include('templates.mehendi.parts.art', ['art' => 'paisley', 'class' => 'mh-and-paisley mh-flip'])
                </div>
            @endif
            <div class="mh-person mh-person-{{ $side }}">
                @include('templates.mehendi.parts.frame', ['photo' => $photo, 'alt' => $name, 'initial' => \App\Support\Initial::of($name)])
                <p class="mh-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="mh-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="mh-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
