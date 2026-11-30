@if ($venue)
    <section class="inv-section sv-venue reveal" id="venue">
        @include('templates._shared.parts.heading')
        <div class="sv-venue-card">
            <svg class="sv-venue-pin" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path d="M24 44s14-13 14-25a14 14 0 0 0-28 0c0 12 14 25 14 25z"/><path d="M24 12l5 7-5 7-5-7z"/>
            </svg>
            <p class="inv-venue-name"><span class="sv-foil">{{ $venueName }}</span></p>
            @if ($venueAddress)<p class="inv-venue-address">{{ $venueAddress }}</p>@endif
            @if ($mapLink && ! $hasSection(\App\Enums\SectionType::Map))
                <a class="sv-btn" href="{{ $mapLink }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
            @endif
        </div>
    </section>
@endif
