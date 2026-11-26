@if ($events->isNotEmpty())
    <section class="inv-section ad-events reveal" id="events">
        @include('templates._shared.parts.heading')
        <ol class="ad-timeline">
            @foreach ($events as $event)
                <li class="ad-timeline-item">
                    <span class="ad-timeline-dot" aria-hidden="true">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <div class="ad-timeline-body">
                        @if ($event['date'] || $event['time'])
                            <p class="ad-when">{{ $event['date'] }}@if ($event['date'] && $event['time']) · @endif{{ $event['time'] }}</p>
                        @endif
                        <h3 class="ad-event-title">{{ $event['title'] }}</h3>
                        @if ($event['venue'])<p class="ad-event-venue">{{ $event['venue'] }}</p>@endif
                        @if ($event['description'])<p class="ad-event-desc">{{ $event['description'] }}</p>@endif
                        @if ($event['mapUrl'])
                            <a class="ad-link" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }} →</a>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </section>
@endif
