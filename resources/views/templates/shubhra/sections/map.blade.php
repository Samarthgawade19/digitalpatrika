@if ($mapEmbed)
    <section class="inv-section sb-map reveal" id="map">
        <div class="inv-map">
            <iframe src="{{ $mapEmbed }}" title="{{ __('invitation.headings.map') }}: {{ $venueName }}" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
        @if ($mapLink)
            <a class="sb-btn" href="{{ $mapLink }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }} <span aria-hidden="true">→</span></a>
        @endif
    </section>
@endif
