{{-- Couple: optional couple photo in a confetti frame, then bride & groom side by side inside petal rings. --}}
<section class="inv-section rg-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    @if ($couplePhoto)
        <figure class="rg-couple-photo">
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy">
        </figure>
    @endif

    <div class="rg-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as [$side, $title, $name, $about, $photo])
            <div class="rg-person rg-person--{{ $side }}">
                <div class="rg-portrait">
                    @include('templates.rangoli.parts.petal-ring')
                    @if ($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span class="rg-monogram" aria-hidden="true">{{ \App\Support\Initial::of($name) }}</span>
                    @endif
                </div>
                <p class="rg-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="rg-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="rg-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>
</section>
