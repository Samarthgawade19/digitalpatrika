@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section sm-intro reveal" id="introduction">
        @include('templates.samai.parts.diyas', ['count' => 3, 'class' => 'sm-diyas-small'])
        @if ($invitation->shloka_mr)
            <p class="inv-shloka sm-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($invitation->introduction_mr)
            <p class="inv-intro sm-intro-text">{{ $invitation->introduction_mr }}</p>
        @endif
    </section>
@endif
