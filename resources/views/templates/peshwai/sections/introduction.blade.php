@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section pw-intro reveal" id="introduction">
        <div class="pw-patra">
            <span class="pw-seal" aria-hidden="true">{{ __('invitation.shri') }}</span>
            @if ($invitation->shloka_mr)
                <p class="inv-shloka pw-shloka">{{ $invitation->shloka_mr }}</p>
            @endif
            @if ($invitation->introduction_mr)
                <p class="inv-intro pw-intro-text">{{ $invitation->introduction_mr }}</p>
            @endif
        </div>
    </section>
@endif
