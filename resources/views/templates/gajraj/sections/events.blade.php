@if ($events->isNotEmpty())
    <section class="inv-section gj-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="gj-route">
            @include('templates.gajraj.parts.elephant', ['class' => 'gj-route-elephant'])
            <ol class="gj-events">
                @foreach ($events as $i => $event)
                    <li class="gj-event gj-event-{{ $i % 2 ? 'right' : 'left' }}">
                        <span class="gj-event-stop">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                        <article class="gj-event-card">
                            <span class="gj-event-flag" aria-hidden="true"></span>
                            <h3 class="gj-event-title">{{ $event['title'] }}</h3>
                            @if ($event['date'])<p class="gj-event-when">{{ $event['date'] }}</p>@endif
                            @if ($event['time'])<p class="gj-event-time">{{ $event['time'] }}</p>@endif
                            @if ($event['venue'])<p class="gj-event-venue">{{ $event['venue'] }}</p>@endif
                            @if ($event['description'])<p class="gj-event-desc">{{ $event['description'] }}</p>@endif
                            @if ($event['mapUrl'])
                                <a class="gj-event-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                            @endif
                        </article>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif
