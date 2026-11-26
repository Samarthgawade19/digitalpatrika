@if ($events->isNotEmpty())
    <section class="inv-section inv-s-events reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="inv-events">
            @foreach ($events as $event)
                <article class="inv-event">
                    <span class="inv-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <h3 class="inv-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'] || $event['time'])
                        <p class="inv-event-when">{{ $event['date'] }}@if ($event['date'] && $event['time']) · @endif{{ $event['time'] }}</p>
                    @endif
                    @if ($event['venue'])<p class="inv-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="inv-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="inv-link" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
