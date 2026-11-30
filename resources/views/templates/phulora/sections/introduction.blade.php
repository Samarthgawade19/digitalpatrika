@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section pf-section pf-intro reveal" id="introduction">
        <svg class="pf-intro-sprig" viewBox="0 0 240 48" aria-hidden="true" focusable="false"><use href="#pf-sprig"/></svg>
        @if ($invitation->shloka_mr)
            <p class="inv-shloka pf-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($invitation->introduction_mr)
            <p class="inv-intro pf-intro-text">{{ $invitation->introduction_mr }}</p>
        @endif
    </section>
@endif
