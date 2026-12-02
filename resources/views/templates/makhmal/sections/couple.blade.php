<section class="inv-section mk-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <figure class="mk-couple-photo">
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy">
        </figure>
    @endif

    <div class="mk-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="mk-couple-and" aria-hidden="true">
                    @include('templates.makhmal.parts.rose', ['class' => 'mk-rose-xs'])
                    <span>{{ __('invitation.and') }}</span>
                </div>
            @endif
            <div class="mk-person">
                @include('templates.makhmal.parts.frame', [
                    'hero' => false, 'photo' => $photo, 'alt' => $name,
                    'class' => 'mk-frame-person', 'initials' => [\App\Support\Initial::of($name)],
                ])
                <p class="mk-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="mk-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="mk-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
