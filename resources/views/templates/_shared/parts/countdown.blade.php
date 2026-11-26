{{-- Countdown markup; invitation.js fills the numbers from data-target (ISO-8601 with offset). --}}
@if ($weddingIso)
    <div class="inv-countdown" data-countdown data-target="{{ $weddingIso }}">
        <div class="inv-countdown-grid">
            @foreach (['days', 'hours', 'minutes', 'seconds'] as $unit)
                <div class="inv-countdown-unit">
                    <span class="inv-countdown-num" data-unit="{{ $unit }}">००</span>
                    <span class="inv-countdown-label">{{ __('invitation.countdown.'.$unit) }}</span>
                </div>
            @endforeach
        </div>
        <p class="inv-countdown-done" data-countdown-done hidden>{{ __('invitation.countdown.done') }}</p>
    </div>
@endif
