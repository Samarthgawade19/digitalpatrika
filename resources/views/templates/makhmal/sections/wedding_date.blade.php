@if ($weddingDate)
    <section class="inv-section mk-muhurat reveal" id="muhurat">
        <div class="mk-satin">
            @include('templates.makhmal.parts.rose', ['class' => 'mk-rose-sm'])
            @include('templates._shared.parts.heading')
            <p class="mk-muhurat-date">{{ $weddingDate }}</p>
            @if ($weddingTime)<p class="mk-muhurat-time">{{ $weddingTime }}</p>@endif
            @if ($venueName)<p class="mk-muhurat-venue">{{ $venueName }}</p>@endif
        </div>
    </section>
@endif
