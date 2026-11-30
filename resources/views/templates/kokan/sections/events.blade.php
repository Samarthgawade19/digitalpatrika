{{-- कार्यक्रम as Konkan ferry tickets. --}}
@if ($events->isNotEmpty())
    <section class="inv-section kk-events-section reveal" id="events">
        @include('templates._shared.parts.heading')
        <div class="kk-tickets">
            @foreach ($events as $i => $event)
                <article class="kk-ticket kk-ticket-{{ ($i % 3) + 1 }}">
                    <div class="kk-ticket-stub">
                        <span class="kk-ticket-icon">@include('templates._shared.parts.icon', ['icon' => $event['icon']])</span>
                    </div>
                    <div class="kk-ticket-body">
                        <h3 class="kk-ticket-title">{{ $event['title'] }}</h3>
                        @if ($event['date'])<p class="kk-ticket-when">{{ $event['date'] }}</p>@endif
                        @if ($event['time'])<p class="kk-ticket-time">{{ $event['time'] }}</p>@endif
                        @if ($event['venue'])<p class="kk-ticket-venue">{{ $event['venue'] }}</p>@endif
                        @if ($event['description'])<p class="kk-ticket-desc">{{ $event['description'] }}</p>@endif
                        @if ($event['mapUrl'])
                            <a class="kk-ticket-map" href="{{ $event['mapUrl'] }}" target="_blank" rel="noopener nofollow">📍 {{ __('invitation.view_on_map') }}</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
