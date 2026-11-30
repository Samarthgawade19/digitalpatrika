@if ($weddingDate)
    <section class="inv-section pf-section pf-muhurat reveal" id="muhurat">
        <div class="pf-card pf-card--muhurat">
            @include('templates.phulora.parts.bunch', ['pos' => 'tr', 'class' => 'pf-card-bunch-tr'])
            @include('templates.phulora.parts.bunch', ['pos' => 'bl', 'class' => 'pf-card-bunch-bl'])
            @include('templates.phulora.parts.heading')
            <p class="pf-date-big">{{ $weddingDate }}</p>
            @if ($weddingTime)<p class="pf-date-time">{{ $weddingTime }}</p>@endif
            @if ($venueName)<p class="pf-date-venue">{{ $venueName }}</p>@endif
        </div>
    </section>
@endif
