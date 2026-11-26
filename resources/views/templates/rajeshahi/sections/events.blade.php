@if ($events->isNotEmpty())
    <section class="inv-section rj-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="rj-events">
            @foreach ($events as $event)
                <article class="rj-event">
                    <span class="rj-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <h3 class="rj-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'])<p class="rj-event-date">{{ $event['date'] }}</p>@endif
                    @if ($event['time'])<p class="rj-event-time">{{ $event['time'] }}</p>@endif
                    @if ($event['venue'])<p class="rj-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="rj-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="rj-link" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
