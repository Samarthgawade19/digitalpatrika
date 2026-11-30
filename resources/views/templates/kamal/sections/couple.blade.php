{{-- Bride and groom in lotus-petal rings; an optional couple photo floats below in a rounded frame. --}}
<section class="inv-section km-section km-couple reveal" id="couple">
    @include('templates.kamal.parts.heading')

    <div class="km-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as $i => [$side, $title, $name, $about, $photo])
            @if ($i === 1)
                <div class="km-couple-join" aria-hidden="true">
                    <span class="km-join-line"></span>
                    <svg viewBox="0 0 120 84" focusable="false"><use href="#km-lotus"/></svg>
                    <span class="km-join-line"></span>
                </div>
            @endif
            <div class="km-person km-person--{{ $side }}">
                <div class="km-portrait {{ $photo ? '' : 'km-portrait--art' }}">
                    <svg class="km-portrait-ring" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><use href="#km-ring"/></svg>
                    @if ($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span class="km-portrait-fill" aria-hidden="true">
                            <svg viewBox="0 0 120 84" focusable="false"><use href="#km-lotus"/></svg>
                        </span>
                    @endif
                </div>
                <p class="km-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="km-person-name"><small>{{ $title }}</small> {{ $name }}</h3>
                @if ($about)<p class="km-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>

    @if ($couplePhoto)
        <figure class="km-couple-photo">
            <svg class="km-couple-crown" viewBox="0 0 120 84" aria-hidden="true" focusable="false"><use href="#km-lotus"/></svg>
            <svg class="km-couple-pad km-couple-pad--l" viewBox="0 0 92 30" aria-hidden="true" focusable="false"><use href="#km-pad"/></svg>
            <svg class="km-couple-pad km-couple-pad--r" viewBox="0 0 92 30" aria-hidden="true" focusable="false"><use href="#km-pad"/></svg>
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy">
        </figure>
    @endif
</section>
