@if ($events->isNotEmpty())
    <section class="inv-section pt-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="pt-events">
            @foreach ($events as $i => $event)
                <article class="pt-event pt-event-{{ ($i % 2) + 1 }}">
                    <span class="pt-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <h3 class="pt-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'])<p class="pt-event-when">{{ $event['date'] }}</p>@endif
                    @if ($event['time'])<p class="pt-event-time">{{ $event['time'] }}</p>@endif
                    @if ($event['venue'])<p class="pt-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="pt-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="pt-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
