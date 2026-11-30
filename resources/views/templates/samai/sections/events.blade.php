@if ($events->isNotEmpty())
    <section class="inv-section sm-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <ol class="sm-timeline">
            @foreach ($events as $event)
                <li class="sm-event">
                    <span class="sm-event-node">@include('templates.samai.parts.flame')</span>
                    <article class="sm-event-card">
                        <span class="sm-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                        <h3 class="sm-event-title">{{ $event['title'] }}</h3>
                        @if ($event['date'] || $event['time'])
                            <p class="sm-event-when">{{ $event['date'] }}@if ($event['date'] && $event['time']) <span aria-hidden="true">·</span> @endif{{ $event['time'] }}</p>
                        @endif
                        @if ($event['venue'])<p class="sm-event-venue">{{ $event['venue'] }}</p>@endif
                        @if ($event['description'])<p class="sm-event-desc">{{ $event['description'] }}</p>@endif
                        @if ($event['mapUrl'])
                            <a class="sm-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                        @endif
                    </article>
                </li>
            @endforeach
        </ol>
    </section>
@endif
