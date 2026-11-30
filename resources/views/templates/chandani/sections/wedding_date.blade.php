@if ($weddingDate)
    <section class="inv-section ch-muhurat reveal" id="muhurat">
        @include('templates._shared.parts.heading')
        <div class="ch-muhurat-ring">
            <span class="ch-muhurat-orbit" aria-hidden="true"></span>
            <div class="ch-muhurat-inner">
                @include('templates.chandani.parts.crescent')
                <p class="inv-date-big">{{ $weddingDate }}</p>
                @if ($weddingTime)<p class="inv-date-time">{{ $weddingTime }}</p>@endif
            </div>
        </div>
        @if ($venueName)<p class="inv-date-venue">{{ $venueName }}</p>@endif
    </section>
@endif
