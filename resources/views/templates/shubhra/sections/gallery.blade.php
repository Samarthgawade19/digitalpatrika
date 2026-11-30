@if ($gallery->isNotEmpty())
    <section class="inv-section sb-gallery-section reveal" id="gallery">
        @include('templates._shared.parts.heading')
        <div class="sb-gallery">
            @foreach ($gallery as $index => $image)
                @include('templates._shared.parts.gallery-item')
            @endforeach
        </div>
    </section>
@endif
