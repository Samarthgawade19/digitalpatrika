{{-- Venue as a little Konkan house with a Mangalore-tile roof. --}}
@if ($venue)
    <section class="inv-section kk-venue reveal" id="venue">
        @include('templates._shared.parts.heading')
        <div class="kk-house">
            @include('templates.kokan.parts.roof')
            <div class="kk-house-wall">
                <div class="kk-house-door">
                    <p class="inv-venue-name">{{ $venueName }}</p>
                    @if ($venueAddress)<p class="inv-venue-address">{{ $venueAddress }}</p>@endif
                    @if ($mapLink && ! $hasSection(\App\Enums\SectionType::Map))
                        <a class="inv-btn" href="{{ $mapLink }}" target="_blank" rel="noopener nofollow">📍 {{ __('invitation.view_on_map') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
