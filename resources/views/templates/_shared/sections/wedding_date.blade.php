@if ($weddingDate)
    <section class="inv-section inv-s-wedding-date reveal" id="muhurat">
        @include('templates._shared.parts.heading')
        <p class="inv-date-big">{{ $weddingDate }}</p>
        @if ($weddingTime)<p class="inv-date-time">{{ $weddingTime }}</p>@endif
        @if ($venueName)<p class="inv-date-venue">{{ $venueName }}</p>@endif
    </section>
@endif
