@if ($mapEmbed)
    <section class="inv-section sv-map reveal" id="map">
        <div class="sv-map-frame">
            <div class="inv-map">
                <iframe src="{{ $mapEmbed }}" title="{{ __('invitation.headings.map') }}: {{ $venueName }}" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </div>
        @if ($mapLink)
            <a class="sv-btn" href="{{ $mapLink }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
        @endif
    </section>
@endif
