{{-- Polaroid prints scattered on the sand. --}}
@if ($gallery->isNotEmpty())
    <section class="inv-section kk-gallery-section reveal" id="gallery">
        @include('templates._shared.parts.heading')
        <div class="kk-polaroids">
            @foreach ($gallery as $index => $image)
                @include('templates._shared.parts.gallery-item')
            @endforeach
        </div>
    </section>
@endif
