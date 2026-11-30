{{-- Bride and groom framed in marigold wreaths, joined by a kalash; optional couple photo in a toran arch. --}}
<section class="inv-section mg-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <figure class="mg-couple-photo">
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy">
        </figure>
    @endif

    <div class="mg-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="mg-couple-join" aria-hidden="true">
                    <span class="mg-couple-line"></span>
                    @include('templates.mangal.parts.kalash', ['class' => 'mg-join-kalash'])
                    <span class="mg-couple-line"></span>
                </div>
            @endif
            <div class="mg-person mg-person--{{ $side }}">
                <div class="mg-portrait">
                    @if ($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span class="mg-monogram" aria-hidden="true">{{ \App\Support\Initial::of($name) }}</span>
                    @endif
                    @include('templates.mangal.parts.wreath')
                </div>
                <p class="mg-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="mg-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="mg-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
