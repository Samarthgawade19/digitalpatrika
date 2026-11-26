@if ($gallery->isNotEmpty() || $invitation->shloka_mr)
    <section class="inv-section pp-gallery-section reveal" id="gallery">
        @include('templates._shared.parts.heading')
        @if ($invitation->shloka_mr)
            <p class="pp-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($gallery->isNotEmpty())
            <div class="pp-gallery">
                @foreach ($gallery as $index => $image)
                    @include('templates._shared.parts.gallery-item')
                @endforeach
            </div>
        @endif
    </section>
@endif
