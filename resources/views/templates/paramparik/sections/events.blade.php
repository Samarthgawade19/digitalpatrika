@if ($events->isNotEmpty())
    <section class="pp-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="pp-events">
            @foreach ($events as $i => $event)
                <article class="pp-event pp-event-{{ ($i % 3) + 1 }}">
                    <span class="pp-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <h3 class="pp-event-title">।। {{ $event['title'] }} ।।</h3>
                    @if ($event['date'])<p class="pp-event-when">{{ $event['date'] }}</p>@endif
                    @if ($event['time'])<p class="pp-event-when">{{ $event['time'] }}</p>@endif
                    @if ($event['venue'])<p class="pp-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="pp-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="pp-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">📍 {{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
