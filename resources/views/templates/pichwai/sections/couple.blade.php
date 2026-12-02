<section class="inv-section pw-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <figure class="pw-arch pw-arch-wide">
            @include('templates.pichwai.parts.art', ['art' => 'lotus', 'class' => 'pw-finial'])
            <div class="pw-arch-frame"><img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy"></div>
        </figure>
    @endif

    <div class="pw-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="pw-couple-and" aria-hidden="true">
                    @include('templates.pichwai.parts.art', ['art' => 'lotus', 'class' => 'pw-lotus-mini'])
                    <span>{{ __('invitation.and') }}</span>
                </div>
            @endif
            <div class="pw-person pw-person-{{ $side }}">
                <div class="pw-arch">
                    @include('templates.pichwai.parts.art', ['art' => 'lotus', 'class' => 'pw-finial pw-finial-sm'])
                    <div class="pw-arch-frame">
                        @if ($photo)
                            <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                        @else
                            <span class="pw-arch-blank" aria-hidden="true">
                                @include('templates.pichwai.parts.art', ['art' => 'lotus', 'class' => 'pw-arch-lotus'])
                                <span class="pw-initial">{{ \App\Support\Initial::of($name) }}</span>
                            </span>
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
