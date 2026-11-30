@if ($events->isNotEmpty())
    <section class="inv-section ch-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="ch-events">
            @foreach ($events as $event)
                <article class="ch-event">
                    <span class="ch-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <h3 class="ch-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'] || $event['time'])
                        <p class="ch-event-when">
                            @if ($event['date'])<span>{{ $event['date'] }}</span>@endif
                            @if ($event['time'])<span>{{ $event['time'] }}</span>@endif
                        </p>
                    @endif
                    @if ($event['venue'])<p class="ch-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="ch-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="ch-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }} ›</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
