@if ($gallery->isNotEmpty())
    <section class="inv-section km-section km-gallery-section reveal" id="gallery">
        @include('templates.kamal.parts.heading')
        <div class="inv-gallery km-gallery">
            @foreach ($gallery as $index => $image)
                @include('templates._shared.parts.gallery-item')
            @endforeach
        </div>
    </section>
@endif
