@if ($weddingDate)
    @php([$weekday, $fullDate] = array_pad(explode(', ', $weddingDate, 2), 2, null))
    <section class="inv-section ad-date reveal" id="muhurat">
        <div class="ad-date-card">
            @include('templates._shared.parts.heading')
            <p class="ad-date-weekday">{{ $fullDate ? $weekday : '' }}</p>
            <p class="ad-date-main">{{ $fullDate ?? $weekday }}</p>
            @if ($weddingTime)<p class="ad-date-time">{{ __('invitation.muhurat') }} · {{ $weddingTime }}</p>@endif
            @if ($venueName)<p class="ad-date-venue">{{ $venueName }}</p>@endif
        </div>
    </section>
@endif
