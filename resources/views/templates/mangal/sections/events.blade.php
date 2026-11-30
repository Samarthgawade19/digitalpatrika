{{-- कार्यक्रम: "patrika" cards with a marigold bead garland on top and a coloured ribbon per event. --}}
@if ($events->isNotEmpty())
    <section class="inv-section mg-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="mg-events">
            @foreach ($events as $i => $event)
                <article class="mg-event mg-event--{{ ($i % 3) + 1 }}">
                    <span class="mg-event-garland" aria-hidden="true">@include('templates.mangal.parts.toran')</span>
                    <span class="mg-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <h3 class="mg-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'] || $event['time'])
                        <p class="mg-event-when">
                            @if ($event['date'])<span>{{ $event['date'] }}</span>@endif
                            @if ($event['time'])<span>{{ $event['time'] }}</span>@endif
                        </p>
                    @endif
                    @if ($event['venue'])<p class="mg-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="mg-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="mg-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">📍 {{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
