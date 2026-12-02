@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section pw-intro reveal" id="introduction">
        <div class="pw-feather-pair" aria-hidden="true">
            @include('templates.pichwai.parts.art', ['art' => 'feather', 'class' => 'pw-feather-l'])
            @include('templates.pichwai.parts.art', ['art' => 'lotus', 'class' => 'pw-lotus-mini'])
            @include('templates.pichwai.parts.art', ['art' => 'feather', 'class' => 'pw-feather-r'])
        </div>
        @if ($invitation->shloka_mr)
            <p class="inv-shloka pw-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        @if ($invitation->introduction_mr)
            <p class="inv-intro pw-intro-text">{{ $invitation->introduction_mr }}</p>
        @endif
    </section>
@endif
