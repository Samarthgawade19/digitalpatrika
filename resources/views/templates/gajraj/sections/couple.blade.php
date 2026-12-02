<section class="inv-section gj-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <figure class="gj-arch gj-arch-couple">
            <div class="gj-arch-inner">
                <img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy">
            </div>
        </figure>
    @endif

    <div class="gj-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="gj-couple-and" aria-hidden="true">
                    @include('templates.gajraj.parts.chhatri', ['class' => 'gj-chhatri-xs'])
                    <span>{{ __('invitation.and') }}</span>
                </div>
            @endif
            <div class="gj-person gj-person-{{ $side }}">
                <div class="gj-arch gj-arch-person">
                    <div class="gj-arch-inner">
                        @if ($photo)
                            <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                        @else
                            <span class="gj-initial" aria-hidden="true">{{ \App\Support\Initial::of($name) }}</span>
                        @endif
                    </div>
                </div>
                <p class="gj-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="gj-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="gj-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
