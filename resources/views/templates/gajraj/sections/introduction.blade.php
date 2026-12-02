@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section gj-intro reveal" id="introduction">
        <div class="gj-intro-panel">
            @include('templates.gajraj.parts.chhatri', ['class' => 'gj-chhatri-sm'])
            @if ($invitation->shloka_mr)
                <p class="inv-shloka gj-shloka">{{ $invitation->shloka_mr }}</p>
            @endif
            @if ($invitation->introduction_mr)
                <p class="inv-intro gj-intro-text">{{ $invitation->introduction_mr }}</p>
            @endif
        </div>
    </section>
@endif
