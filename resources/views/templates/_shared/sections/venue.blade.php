@if ($venue)
    <section class="inv-section inv-s-venue reveal" id="venue">
        @include('templates._shared.parts.heading')
        <p class="inv-venue-name">{{ $venueName }}</p>
        @if ($venueAddress)<p class="inv-venue-address">{{ $venueAddress }}</p>@endif
        @if ($mapLink && ! $hasSection(\App\Enums\SectionType::Map))
            <a class="inv-btn" href="{{ $mapLink }}" target="_blank" rel="noopener nofollow">📍 {{ __('invitation.view_on_map') }}</a>
        @endif
    </section>
@endif
