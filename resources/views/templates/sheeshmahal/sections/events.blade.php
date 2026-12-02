@if ($events->isNotEmpty())
    <section class="inv-section shm-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="shm-events">
            @foreach ($events as $event)
                <article class="shm-event">
                    <div class="shm-arch shm-arch-event">
                        <div class="shm-arch-window">
                            <span class="shm-event-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                        </div>
                        @include('templates.sheeshmahal.parts.arch-art')
                    </div>
                    <h3 class="shm-event-title">{{ $event['title'] }}</h3>
                    @if ($event['date'])<p class="shm-event-when">{{ $event['date'] }}</p>@endif
                    @if ($event['time'])<p class="shm-event-time">{{ $event['time'] }}</p>@endif
                    @if ($event['venue'])<p class="shm-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['description'])<p class="shm-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="shm-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
