@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section shm-intro reveal" id="introduction">
        @include('templates.sheeshmahal.parts.crown', ['class' => 'shm-crown-sm'])
        @if ($invitation->shloka_mr)
            <p class="inv-shloka shm-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($invitation->introduction_mr)
            <p class="inv-intro shm-intro-text">{{ $invitation->introduction_mr }}</p>
        @endif
    </section>
@endif
