@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section pt-intro reveal" id="introduction">
        @include('templates.paithani.parts.lotus', ['class' => 'pt-lotus-sm'])
        @if ($invitation->shloka_mr)
            <p class="inv-shloka pt-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($invitation->introduction_mr)
            <p class="inv-intro pt-intro-text">{{ $invitation->introduction_mr }}</p>
        @endif
    </section>
@endif
