{{-- Editorial pair of framed portraits with floral corners; optional couple photo below. --}}
<section class="inv-section pf-section pf-couple reveal" id="couple">
    @include('templates.phulora.parts.heading')

    <div class="pf-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $groomPhoto]] as [$side, $title, $name, $about, $photo])
            <div class="pf-person pf-person--{{ $side }}">
                <div class="pf-portrait">
                    @if ($photo)
                        <img src="{{ $photo }}" alt="{{ $name }}" loading="lazy">
                    @else
                        <span class="pf-portrait-empty">
                            <svg class="pf-portrait-wreath" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><use href="#pf-wreath"/></svg>
                            @include('templates.phulora.parts.monogram', ['names' => [$name]])
                        </span>
                    @endif
                    <span class="pf-portrait-mat" aria-hidden="true"></span>
                    @include('templates.phulora.parts.bunch', ['pos' => $side === 'bride' ? 'tl' : 'tr', 'class' => 'pf-portrait-bunch'])
                </div>
                <p class="pf-person-role">{{ __('invitation.'.$side) }}</p>
                <h3 class="pf-person-name"><small>{{ $title }}</small> {{ $name }}</h3>
                @if ($about)<p class="pf-person-about">{{ $about }}</p>@endif
            </div>
        @endforeach
    </div>

    @if ($couplePhoto)
        <figure class="pf-couple-photo">
            <img src="{{ $couplePhoto }}" alt="{{ $bride }} {{ __('invitation.and') }} {{ $groom }}" loading="lazy">
            <span class="pf-portrait-mat" aria-hidden="true"></span>
            @include('templates.phulora.parts.bunch', ['pos' => 'tr', 'class' => 'pf-couple-bunch-tr'])
            @include('templates.phulora.parts.bunch', ['pos' => 'bl', 'class' => 'pf-couple-bunch-bl'])
        </figure>
    @endif
</section>
