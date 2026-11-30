{{-- कार्यक्रम: colourful cards with a patterned side strip; colour cycles per event. --}}
@if ($events->isNotEmpty())
    <section class="inv-section rg-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="rg-events">
            @foreach ($events as $i => $event)
                <article class="rg-event rg-event--{{ ($i % 4) + 1 }}">
                    <div class="rg-event-strip" aria-hidden="true">
                        <span class="rg-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    </div>
                    <div class="rg-event-body">
                        <h3 class="rg-event-title">{{ $event['title'] }}</h3>
                        @if ($event['date'] || $event['time'])
                            <p class="rg-event-when">
                                @if ($event['date'])<span class="rg-chip">{{ $event['date'] }}</span>@endif
                                @if ($event['time'])<span class="rg-chip">{{ $event['time'] }}</span>@endif
                            </p>
                        @endif
                        @if ($event['venue'])<p class="rg-event-venue">{{ $event['venue'] }}</p>@endif
                        @if ($event['description'])<p class="rg-event-desc">{{ $event['description'] }}</p>@endif
                        @if ($event['mapUrl'])
                            <a class="rg-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">📍 {{ __('invitation.view_on_map') }}</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
