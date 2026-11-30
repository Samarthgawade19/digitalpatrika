@if ($gallery->isNotEmpty())
    <section class="inv-section pf-section pf-gallery-section reveal" id="gallery">
        @include('templates.phulora.parts.bunch', ['pos' => 'tr', 'class' => 'pf-gallery-bunch'])
        @include('templates.phulora.parts.heading')
        <div class="inv-gallery pf-gallery">
            @foreach ($gallery as $index => $image)
                @include('templates._shared.parts.gallery-item')
            @endforeach
        </div>
    </section>
@endif
