@if ($weddingDate)
    <section class="inv-section sb-muhurat reveal" id="muhurat">
        @include('templates._shared.parts.heading')
        @if ($sbDate['split'])
            <div class="sb-datebig">
                <p class="sb-datebig-day" aria-hidden="true">{{ $sbDate['day'] }}</p>
                <div class="sb-datebig-meta">
                    <p class="sb-datebig-main">
                        @if ($sbDate['weekday'])<span class="sb-datebig-weekday">{{ $sbDate['weekday'] }}</span>@endif
                        <span class="sb-datebig-month">{{ $sbDate['day'] }} {{ $sbDate['month'] }} {{ $sbDate['year'] }}</span>
                    </p>
                    @if ($weddingTime)<p class="sb-datebig-row"><span>{{ __('invitation.time') }}</span>{{ $weddingTime }}</p>@endif
                    @if ($venueName)<p class="sb-datebig-row"><span>{{ __('invitation.venue') }}</span>{{ $venueName }}</p>@endif
                </div>
            </div>
        @else
            <p class="sb-datebig-full">{{ $weddingDate }}</p>
            @if ($weddingTime)<p class="sb-datebig-row"><span>{{ __('invitation.time') }}</span>{{ $weddingTime }}</p>@endif
            @if ($venueName)<p class="sb-datebig-row"><span>{{ __('invitation.venue') }}</span>{{ $venueName }}</p>@endif
        @endif
    </section>
@endif
