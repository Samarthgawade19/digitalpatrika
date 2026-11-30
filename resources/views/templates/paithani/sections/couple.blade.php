<section class="inv-section pt-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <figure class="pt-couple-photo">
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy">
        </figure>
    @endif

    <div class="pt-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="pt-couple-and" aria-hidden="true">
                    @include('templates.paithani.parts.lotus', ['class' => 'pt-lotus-xs'])
                    <span>{{ __('invitation.and') }}</span>
                </div>
            @endif
            <div class="pt-person pt-person-{{ $side }}">
                <div class="pt-medallion">
                    @if ($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span class="pt-initial" aria-hidden="true">{{ \App\Support\Initial::of($name) }}</span>
                    @endif
                </div>
                <p class="pt-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="pt-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="pt-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
