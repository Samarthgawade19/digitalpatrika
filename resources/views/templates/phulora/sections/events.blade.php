@if ($events->isNotEmpty())
    <section class="inv-section pf-section pf-events-section reveal" id="events">
        @include('templates.phulora.parts.heading')
        <div class="pf-events">
            @foreach ($events as $i => $event)
                <article class="pf-event">
                    <svg class="pf-event-rose" viewBox="0 0 80 80" aria-hidden="true" focusable="false"><use href="#pf-rose"/></svg>
                    <span class="pf-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <h3 class="pf-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'] || $event['time'])
                        <p class="pf-event-when">
                            @if ($event['date'])<span>{{ $event['date'] }}</span>@endif
                            @if ($event['time'])<span>{{ $event['time'] }}</span>@endif
                        </p>
                    @endif
                    @if ($event['venue'])<p class="pf-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="pf-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="pf-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
