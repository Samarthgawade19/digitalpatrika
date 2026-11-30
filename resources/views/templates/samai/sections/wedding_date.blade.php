@if ($weddingDate)
    <section class="inv-section sm-muhurat reveal" id="muhurat">
        @include('templates._shared.parts.heading')
        {{-- Aarti thali: brass plate ringed with eight small flames --}}
        <div class="sm-thali">
            <div class="sm-thali-flames" aria-hidden="true">
                @for ($f = 0; $f < 8; $f++)
                    <span class="sm-thali-spot">@include('templates.samai.parts.flame')</span>
                @endfor
            </div>
            <div class="sm-thali-plate">
                <p class="sm-thali-label">{{ __('invitation.shri') }}</p>
                <p class="sm-thali-date">{{ $weddingDate }}</p>
                @if ($weddingTime)<p class="sm-thali-time">{{ $weddingTime }}</p>@endif
                @if ($venueName)<p class="sm-thali-venue">{{ $venueName }}</p>@endif
            </div>
        </div>
    </section>
@endif
