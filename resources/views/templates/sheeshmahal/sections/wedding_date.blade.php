@if ($weddingDate)
    <section class="inv-section shm-muhurat reveal" id="muhurat">
        <div class="shm-muhurat-arch">
            <div class="shm-muhurat-glass" aria-hidden="true"></div>
            @include('templates.sheeshmahal.parts.arch-art')
            <div class="shm-muhurat-body">
                @include('templates._shared.parts.heading')
                <p class="shm-muhurat-date">{{ $weddingDate }}</p>
                @if ($weddingTime)<p class="shm-muhurat-time">{{ $weddingTime }}</p>@endif
                @if ($venueName)<p class="shm-muhurat-venue">{{ $venueName }}</p>@endif
            </div>
        </div>
    </section>
@endif
