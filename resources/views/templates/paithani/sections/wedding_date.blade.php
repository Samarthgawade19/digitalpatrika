@if ($weddingDate)
    <section class="inv-section pt-muhurat reveal" id="muhurat">
        <div class="pt-muhurat-panel">
            @include('templates.paithani.parts.lotus', ['class' => 'pt-lotus-sm'])
            @include('templates._shared.parts.heading')
            <p class="pt-muhurat-date">{{ $weddingDate }}</p>
            @if ($weddingTime)<p class="pt-muhurat-time">{{ $weddingTime }}</p>@endif
            @if ($venueName)<p class="pt-muhurat-venue">{{ $venueName }}</p>@endif
        </div>
    </section>
@endif
