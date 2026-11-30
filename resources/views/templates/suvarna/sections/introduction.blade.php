@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section sv-intro reveal" id="introduction">
        <div class="sv-panel">
            @include('templates.suvarna.parts.corners')
            @include('templates.suvarna.parts.fan', ['class' => 'sv-panel-fan'])
            @if ($invitation->shloka_mr)
                <p class="inv-shloka sv-verse">{{ $invitation->shloka_mr }}</p>
            @endif
            @if ($invitation->shloka_mr && $invitation->introduction_mr)
                @include('templates.suvarna.parts.rule')
            @endif
            @if ($invitation->introduction_mr)
                <p class="inv-intro sv-intro-text">{{ $invitation->introduction_mr }}</p>
            @endif
        </div>
    </section>
@endif
