<section class="inv-section shm-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        @include('templates.sheeshmahal.parts.arch', [
            'hero' => false, 'photo' => $couplePhoto, 'alt' => $bride.' '.__('invitation.and').' '.$groom,
            'class' => 'shm-arch-couple', 'initials' => [],
        ])
    @endif

    <div class="shm-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="shm-couple-and" aria-hidden="true"><span>{{ __('invitation.and') }}</span></div>
            @endif
            <div class="shm-person">
                @include('templates.sheeshmahal.parts.arch', [
                    'hero' => false, 'photo' => $photo, 'alt' => $name,
                    'class' => 'shm-arch-person', 'initials' => [\App\Support\Initial::of($name)],
                ])
                <p class="shm-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="shm-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="shm-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
