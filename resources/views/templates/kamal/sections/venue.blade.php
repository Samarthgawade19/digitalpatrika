@if ($venue)
    <section class="inv-section km-section km-venue reveal" id="venue">
        <div class="km-card km-card--venue">
            @include('templates.kamal.parts.heading')
            <svg class="km-venue-pad" viewBox="0 0 92 30" aria-hidden="true" focusable="false"><use href="#km-pad"/></svg>
            <p class="km-venue-name">{{ $venueName }}</p>
            @if ($venueAddress)<p class="km-venue-address">{{ $venueAddress }}</p>@endif
            @if ($mapLink && ! $hasSection(\App\Enums\SectionType::Map))
                <a class="inv-btn" href="{{ $mapLink }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
            @endif
        </div>
    </section>
@endif
