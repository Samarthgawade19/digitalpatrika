@if ($videoEmbed)
    <section class="inv-section inv-s-video reveal" id="video">
        @include('templates._shared.parts.heading')
        <div class="inv-video">
            <iframe src="{{ $videoEmbed }}" title="{{ __('invitation.headings.video') }}" loading="lazy"
                allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    </section>
@endif
