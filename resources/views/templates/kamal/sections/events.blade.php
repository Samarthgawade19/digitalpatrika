@if ($events->isNotEmpty())
    <section class="inv-section km-section km-events-section reveal" id="events">
        @include('templates.kamal.parts.heading')
        <div class="km-events">
            @foreach ($events as $i => $event)
                <article class="km-event km-event--{{ $i % 2 ? 'mint' : 'blush' }}">
                    <span class="km-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <h3 class="km-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'])<p class="km-event-date">{{ $event['date'] }}</p>@endif
                    @if ($event['time'])<p class="km-event-time">{{ $event['time'] }}</p>@endif
                    @if ($event['venue'])<p class="km-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="km-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="km-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
