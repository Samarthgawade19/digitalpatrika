@if ($weddingDate)
    <section class="inv-section km-section km-muhurat reveal" id="muhurat">
        @include('templates.kamal.parts.heading')
        <div class="km-medallion">
            <svg class="km-medallion-ring" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><use href="#km-ring"/></svg>
            <div class="km-medallion-inner">
                <p class="km-date-big">{{ $weddingDate }}</p>
                @if ($weddingTime)<p class="km-date-time">{{ $weddingTime }}</p>@endif
            </div>
        </div>
        @if ($venueName)<p class="km-date-venue">{{ $venueName }}</p>@endif
    </section>
@endif
