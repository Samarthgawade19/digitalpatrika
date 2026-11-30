{{-- Bride & groom in Konkan-house windows with wooden shutters. --}}
<section class="inv-section kk-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <div class="kk-window kk-window-lg">
            <span class="kk-shutter kk-shutter-l" aria-hidden="true"></span>
            <div class="kk-window-pane"><img src="{{ $couplePhoto }}" alt="{{ $bride }} ❤ {{ $groom }}" loading="lazy"></div>
            <span class="kk-shutter kk-shutter-r" aria-hidden="true"></span>
        </div>
    @endif

    <div class="kk-pair">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as [$side, $title, $name, $about, $photo])
            <div class="kk-person kk-person-{{ $side }}">
                <div class="kk-window">
                    <span class="kk-shutter kk-shutter-l" aria-hidden="true"></span>
                    <div class="kk-window-pane">
                        @if ($photo)
                            <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                        @else
                            <span class="kk-initial" aria-hidden="true">{{ \App\Support\Initial::of($name) }}</span>
                        @endif
                    </div>
                    <span class="kk-shutter kk-shutter-r" aria-hidden="true"></span>
                </div>
                <p class="kk-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="kk-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="kk-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
