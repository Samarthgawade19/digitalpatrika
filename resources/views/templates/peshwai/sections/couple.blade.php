<section class="inv-section pw-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <figure class="pw-frame pw-couple-photo">
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy">
        </figure>
    @endif

    <div class="pw-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="pw-couple-and" aria-hidden="true">
                    @include('templates.peshwai.parts.kalash', ['class' => 'pw-kalash-xs'])
                    <span>{{ __('invitation.and') }}</span>
                </div>
            @endif
            <div class="pw-person pw-person-{{ $side }}">
                @if ($side === 'groom')
                    @include('templates.peshwai.parts.pagadi', ['class' => 'pw-person-crest'])
                @else
                    @include('templates.peshwai.parts.nath', ['class' => 'pw-person-crest'])
                @endif
                <div class="pw-window">
                    <div class="pw-window-inner">
                        @if ($photo)
                            <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                        @else
                            <span class="pw-initial" aria-hidden="true">{{ \App\Support\Initial::of($name) }}</span>
                        @endif
                    </div>
                </div>
                <p class="pw-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="pw-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="pw-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
