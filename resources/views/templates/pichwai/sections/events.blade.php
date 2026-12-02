@if ($events->isNotEmpty())
    <section class="inv-section pw-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="pw-events">
            @foreach ($events as $i => $event)
                <article class="pw-event pw-event-{{ ($i % 2) + 1 }}">
                    <span class="pw-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    <h3 class="pw-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'])<p class="pw-event-when">{{ $event['date'] }}</p>@endif
                    @if ($event['time'])<p class="pw-event-time">{{ $event['time'] }}</p>@endif
                    @if ($event['venue'])<p class="pw-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="pw-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="pw-btn" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                    @endif
                    <svg class="pw-event-pond" width="100%" height="52" aria-hidden="true" focusable="false"><rect width="100%" height="52" fill="url(#pw-p-pond-sm)"/></svg>
                </article>
            @endforeach
        </div>
    </section>
@endif
