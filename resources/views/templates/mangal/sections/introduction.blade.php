@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section mg-intro reveal" id="introduction">
        <div class="mg-intro-card">
            @include('templates.mangal.parts.swastik', ['class' => 'mg-intro-swastik mg-intro-swastik--l'])
            @include('templates.mangal.parts.swastik', ['class' => 'mg-intro-swastik mg-intro-swastik--r'])
            <p class="mg-intro-shri">{{ __('invitation.shri') }}</p>
            @if ($invitation->shloka_mr)
                <p class="inv-shloka mg-shloka">{{ $invitation->shloka_mr }}</p>
            @endif
            @if ($invitation->shloka_mr && $invitation->introduction_mr)
                <span class="mg-bead-rule" aria-hidden="true"></span>
            @endif
            @if ($invitation->introduction_mr)
                <p class="inv-intro mg-intro-text">{{ $invitation->introduction_mr }}</p>
            @endif
        </div>
    </section>
@endif
