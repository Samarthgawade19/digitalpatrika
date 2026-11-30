@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section km-section km-intro reveal" id="introduction">
        <svg class="km-intro-bud" viewBox="0 0 30 70" aria-hidden="true" focusable="false"><use href="#km-bud"/></svg>
        @if ($invitation->shloka_mr)
            <p class="inv-shloka km-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($invitation->introduction_mr)
            <p class="inv-intro km-intro-text">{{ $invitation->introduction_mr }}</p>
        @endif
    </section>
@endif
