@if ($events->isNotEmpty())
    <section class="inv-section sb-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <ol class="sb-events">
            @foreach ($events as $event)
                <li class="sb-event">
                    <span class="sb-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <div class="sb-event-body">
                        @if ($event['date'] || $event['time'])
                            <p class="sb-event-when">{{ $event['date'] }}@if ($event['date'] && $event['time']) <span aria-hidden="true">/</span> @endif{{ $event['time'] }}</p>
                        @endif
                        <h3 class="sb-event-title">{{ $event['title'] }}</h3>
                        @if ($event['venue'])<p class="sb-event-venue">{{ $event['venue'] }}</p>@endif
                        @if ($event['address'])<p class="sb-event-address">{{ $event['address'] }}</p>@endif
                        @if ($event['description'])<p class="sb-event-desc">{{ $event['description'] }}</p>@endif
                        @if ($event['mapUrl'])
                            <a class="sb-link" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }} <span aria-hidden="true">→</span></a>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </section>
@endif
