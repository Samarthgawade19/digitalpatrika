@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section mh-intro reveal" id="introduction">
        @include('templates.mehendi.parts.art', ['art' => 'rosette', 'class' => 'mh-rosette-sm'])
        @if ($invitation->shloka_mr)
            <p class="inv-shloka mh-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($invitation->introduction_mr)
            <p class="inv-intro mh-intro-text">{{ $invitation->introduction_mr }}</p>
        @endif
    </section>
@endif
