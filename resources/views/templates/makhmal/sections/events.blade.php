@if ($events->isNotEmpty())
    <section class="inv-section mk-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="mk-events">
            @foreach ($events as $event)
                <article class="mk-event">
                    @include('templates.makhmal.parts.swag', ['class' => 'mk-swag-card'])
                    <span class="mk-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <h3 class="mk-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'])<p class="mk-event-when">{{ $event['date'] }}</p>@endif
                    @if ($event['time'])<p class="mk-event-time">{{ $event['time'] }}</p>@endif
                    @if ($event['venue'])<p class="mk-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="mk-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="mk-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
