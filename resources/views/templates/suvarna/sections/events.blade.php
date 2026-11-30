@if ($events->isNotEmpty())
    <section class="inv-section sv-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="sv-events">
            @foreach ($events as $event)
                <article class="sv-event">
                    <span class="sv-event-icon"><span>@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span></span>
                    <h3 class="sv-event-title"><span class="sv-foil">{{ $event['title'] }}</span></h3>
                    @include('templates.suvarna.parts.rule', ['class' => 'sv-rule-sm'])
                    @if ($event['date'])<p class="sv-event-date">{{ $event['date'] }}</p>@endif
                    @if ($event['time'])<p class="sv-event-time">{{ $event['time'] }}</p>@endif
                    @if ($event['venue'])<p class="sv-event-venue">{{ $event['venue'] }}</p>@endif
                    @if ($event['address'])<p class="sv-event-address">{{ $event['address'] }}</p>@endif
                    @if ($event['description'])<p class="sv-event-desc">{{ $event['description'] }}</p>@endif
                    @if ($event['mapUrl'])
                        <a class="sv-btn sv-btn-sm" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">{{ __('invitation.view_on_map') }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
