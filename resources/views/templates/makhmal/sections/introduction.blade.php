@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section mk-intro reveal" id="introduction">
        @include('templates.makhmal.parts.swag', ['class' => 'mk-swag-top'])
        @if ($invitation->shloka_mr)
            <p class="inv-shloka mk-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($invitation->introduction_mr)
            <p class="inv-intro mk-intro-text">{{ $invitation->introduction_mr }}</p>
        @endif
    </section>
@endif
