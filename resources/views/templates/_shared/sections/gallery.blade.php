@if ($gallery->isNotEmpty())
    <section class="inv-section inv-s-gallery reveal" id="gallery">
        @include('templates._shared.parts.heading')
        <div class="inv-gallery">
            @foreach ($gallery as $index => $image)
                @include('templates._shared.parts.gallery-item')
            @endforeach
        </div>
    </section>
@endif
