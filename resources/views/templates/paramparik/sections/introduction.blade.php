@if ($invitation->introduction_mr)
    <section class="pp-quote-band reveal" id="introduction">
        @if ($heroMedia?->isImage())
            <img class="pp-quote-bg" src="{{ $heroMedia->url('md') }}" alt="" loading="lazy" aria-hidden="true">
        @endif
        <p class="pp-quote">{{ $invitation->introduction_mr }}</p>
    </section>
@endif
