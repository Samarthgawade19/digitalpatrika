@if ($events->isNotEmpty())
    <section class="inv-section mh-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="mh-events">
            @foreach ($events as $i => $event)
                <article class="mh-lace mh-event mh-event-{{ ($i % 2) + 1 }}">
                    <span class="mh-event-icon">
                        @include('templates.mehendi.parts.art', ['art' => 'rosette', 'class' => 'mh-event-rosette'])
                        <span class="mh-event-glyph">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    </span>
                    <h3 class="mh-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'])<p class="mh-event-when">{{ $event['date'] }}</p>@endif
                    @if ($event['time'])<p class="mh-event-time">{{ $event['time'] }}</p>@endif
                    @if ($event['venue'])<p class="mh-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="mh-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="mh-btn" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
