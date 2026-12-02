@if ($weddingDate)
    <section class="inv-section pw-muhurat reveal" id="muhurat">
        <div class="pw-muhurat-panel">
            @include('templates.pichwai.parts.art', ['art' => 'lotus', 'class' => 'pw-corner pw-corner-l'])
            @include('templates.pichwai.parts.art', ['art' => 'lotus', 'class' => 'pw-corner pw-corner-r'])
            @include('templates._shared.parts.heading')
            <p class="pw-muhurat-date">{{ $weddingDate }}</p>
            @if ($weddingTime)<p class="pw-muhurat-time">{{ $weddingTime }}</p>@endif
            @if ($venueName)<p class="pw-muhurat-venue">{{ $venueName }}</p>@endif
        </div>
    </section>
@endif
