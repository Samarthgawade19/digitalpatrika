@if ($weddingDate)
    @php
        // "शुक्रवार, २९ जानेवारी २०२७" → weekday / day / month + year (falls back to the whole string)
        [$weekday, $rest] = str_contains($weddingDate, ', ') ? explode(', ', $weddingDate, 2) : [null, $weddingDate];
        $bits = preg_split('/\s+/u', trim($rest));
        $split = count($bits) === 3;
    @endphp
    <section class="inv-section sv-muhurat reveal" id="muhurat">
        @include('templates._shared.parts.heading')
        <div class="sv-plaque">
            @include('templates.suvarna.parts.corners')
            @if ($split)
                <div class="sv-plaque-row">
                    <span class="sv-plaque-side">{{ $weekday ?? '' }}</span>
                    <span class="sv-plaque-day sv-foil">{{ $bits[0] }}</span>
                    <span class="sv-plaque-side">{{ $bits[1] }}<br>{{ $bits[2] }}</span>
                </div>
            @else
                <p class="sv-plaque-full sv-foil">{{ $weddingDate }}</p>
            @endif
            @if ($weddingTime)
                <p class="sv-plaque-time"><span>{{ __('invitation.muhurat') }}</span> {{ $weddingTime }}</p>
            @endif
            @if ($venueName)<p class="sv-plaque-venue">{{ $venueName }}</p>@endif
        </div>
    </section>
@endif
