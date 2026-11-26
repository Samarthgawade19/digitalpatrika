@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section inv-s-introduction reveal" id="introduction">
        @if ($invitation->shloka_mr)
            <p class="inv-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($invitation->introduction_mr)
            <p class="inv-intro">{{ $invitation->introduction_mr }}</p>
        @endif
    </section>
@endif
