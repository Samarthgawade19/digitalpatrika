@if ($gallery->isNotEmpty())
    <section class="inv-section sv-gallery-section reveal" id="gallery">
        @include('templates._shared.parts.heading')
        <div class="sv-gallery">
            @foreach ($gallery as $index => $image)
                @include('templates._shared.parts.gallery-item')
            @endforeach
        </div>
    </section>
@endif
