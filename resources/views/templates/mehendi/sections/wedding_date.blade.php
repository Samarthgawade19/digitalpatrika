@if ($weddingDate)
    <section class="inv-section mh-muhurat reveal" id="muhurat">
        <div class="mh-lace mh-muhurat-card">
            <div class="mh-muhurat-bg" aria-hidden="true">@include('templates.mehendi.parts.art', ['art' => 'mandala', 'class' => 'mh-muhurat-art'])</div>
            @include('templates._shared.parts.heading')
            <p class="mh-muhurat-date">{{ $weddingDate }}</p>
            @if ($weddingTime)<p class="mh-muhurat-time">{{ $weddingTime }}</p>@endif
            @if ($venueName)<p class="mh-muhurat-venue">{{ $venueName }}</p>@endif
        </div>
    </section>
@endif
