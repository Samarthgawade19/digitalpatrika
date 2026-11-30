@if ($venue)
    <section class="inv-section pf-section pf-venue reveal" id="venue">
        @include('templates.phulora.parts.heading')
        <p class="pf-venue-name">{{ $venueName }}</p>
        @if ($venueAddress)<p class="pf-venue-address">{{ $venueAddress }}</p>@endif
        @if ($mapLink && ! $hasSection(\App\Enums\SectionType::Map))
            <a class="inv-btn" href="{{ $mapLink }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
        @endif
    </section>
@endif
