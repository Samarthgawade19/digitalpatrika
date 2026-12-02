@if ($weddingDate)
    <section class="inv-section gj-muhurat reveal" id="muhurat">
        <div class="gj-muhurat-panel">
            @include('templates.gajraj.parts.chhatri', ['class' => 'gj-chhatri-sm'])
            @include('templates._shared.parts.heading')
            <p class="gj-muhurat-date">{{ $weddingDate }}</p>
            @if ($weddingTime)<p class="gj-muhurat-time">{{ $weddingTime }}</p>@endif
            @if ($venueName)<p class="gj-muhurat-venue">{{ $venueName }}</p>@endif
        </div>
    </section>
@endif
