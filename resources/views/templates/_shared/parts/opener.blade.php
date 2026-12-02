{{--
    Opening cover ("tap to open"). Shown only when JavaScript runs (html.js), so the page is
    never hidden from crawlers or no-JS browsers. Opening it is a user gesture, which lets the
    background music start on phones. A guest name from ?to=… is filled in by invitation.js
    with textContent (never rendered server-side, so it cannot inject markup or break caching).
    Expects $opener (style/panel/trim/ink palette colour names), $bride, $groom.
--}}
@php
    $opStyle = "--op-panel: var(--{$opener['panel']}, #6d1630); --op-trim: var(--{$opener['trim']}, #d4a12f); --op-ink: var(--{$opener['ink']}, #fff8ec);";
@endphp
<div class="inv-opener inv-opener--{{ $opener['style'] }}" data-opener style="{{ $opStyle }}" role="dialog" aria-modal="true" aria-labelledby="inv-opener-names">
    <div class="inv-op-scene" aria-hidden="true">
        @if ($opener['style'] === 'envelope')
            <div class="inv-op-env-back"></div>
            <div class="inv-op-env-side inv-op-env-side--l"></div>
            <div class="inv-op-env-side inv-op-env-side--r"></div>
            <div class="inv-op-env-bottom"></div>
            <div class="inv-op-env-flap"></div>
        @else
            @foreach (['l', 'r'] as $side)
                <div class="inv-op-panel inv-op-panel--{{ $side }}">
                    @if ($opener['style'] === 'doors')
                        <svg class="inv-op-motif" viewBox="0 0 200 520" preserveAspectRatio="xMidYMid meet">
                            <g fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="18" y="18" width="164" height="484" rx="6"/>
                                <rect x="30" y="30" width="140" height="460" rx="4" stroke-width="1"/>
                                <path d="M30 120 Q100 40 170 120"/>
                                <circle cx="100" cy="260" r="58"/>
                                <circle cx="100" cy="260" r="40" stroke-width="1"/>
                                @for ($i = 0; $i < 12; $i++)
                                    <ellipse cx="100" cy="214" rx="7" ry="16" transform="rotate({{ $i * 30 }} 100 260)" stroke-width="1.2"/>
                                @endfor
                                <circle cx="100" cy="260" r="9" fill="currentColor"/>
                                <path d="M30 400 Q100 340 170 400" stroke-width="1"/>
                                <rect x="46" y="420" width="108" height="56" rx="4" stroke-width="1"/>
                            </g>
                            @foreach ([[60, 70], [140, 70], [60, 450], [140, 450], [100, 160], [100, 360]] as [$cx, $cy])
                                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="4" fill="currentColor"/>
                            @endforeach
                        </svg>
                        <span class="inv-op-ring"></span>
                    @endif
                </div>
            @endforeach
            @if ($opener['style'] === 'curtain')
                <div class="inv-op-valance"></div>
            @endif
        @endif
    </div>

    <div class="inv-op-card">
        <p class="inv-op-shri">{{ __('invitation.opener.shri') }}</p>
        <div class="inv-op-seal" aria-hidden="true">
            <svg class="inv-op-seal-ring" viewBox="0 0 120 120">
                <g fill="none" stroke="currentColor">
                    <circle cx="60" cy="60" r="56" stroke-width="1.5"/>
                    <circle cx="60" cy="60" r="49" stroke-width="1" stroke-dasharray="2 4"/>
                    @for ($i = 0; $i < 16; $i++)
                        <path d="M60 4 q5 7 0 12 q-5 -5 0 -12z" transform="rotate({{ $i * 22.5 }} 60 60)" stroke-width="1"/>
                    @endfor
                </g>
            </svg>
            <span class="inv-op-initials">{{ \App\Support\Initial::of($bride) }}<i>❤</i>{{ \App\Support\Initial::of($groom) }}</span>
        </div>
        <p class="inv-op-guest" data-opener-guest hidden>{{ __('invitation.opener.dear') }} <strong data-opener-guest-name></strong></p>
        <p class="inv-op-invite">{{ __('invitation.opener.invite') }}</p>
        <p class="inv-op-names" id="inv-opener-names">{{ $bride }} <span>&amp;</span> {{ $groom }}</p>
        <button type="button" class="inv-op-btn" data-opener-open>{{ __('invitation.opener.open') }}</button>
        <p class="inv-op-hint">{{ __('invitation.opener.hint') }}</p>
    </div>
</div>
