@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section sb-intro reveal" id="introduction">
        @if ($invitation->shloka_mr)
            <p class="inv-shloka sb-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($invitation->introduction_mr)
            <blockquote class="sb-quote">
                <span class="sb-quote-mark" aria-hidden="true">“</span>
                <p class="inv-intro">{{ $invitation->introduction_mr }}</p>
            </blockquote>
        @endif
    </section>
@endif
