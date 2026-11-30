@if ($invitation->introduction_mr || $invitation->shloka_mr)
    <section class="inv-section rg-intro reveal" id="introduction">
        <div class="rg-intro-card">
            @include('templates.rangoli.parts.mandala', ['class' => 'rg-corner rg-corner--tl'])
            @include('templates.rangoli.parts.mandala', ['class' => 'rg-corner rg-corner--br'])
            @if ($invitation->shloka_mr)
                <p class="inv-shloka rg-shloka">{{ $invitation->shloka_mr }}</p>
            @endif
            @if ($invitation->shloka_mr && $invitation->introduction_mr)
                <span class="rg-dots-rule" aria-hidden="true"></span>
            @endif
            @if ($invitation->introduction_mr)
                <p class="inv-intro rg-intro-text">{{ $invitation->introduction_mr }}</p>
            @endif
        </div>
    </section>
@endif
