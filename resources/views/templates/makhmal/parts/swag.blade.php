{{-- A single pearl swag with a centre drop, used on card tops. Optional $class. --}}
<svg class="mk-swag {{ $class ?? '' }}" viewBox="0 0 200 40" aria-hidden="true" focusable="false">
    @foreach (range(0, 18) as $k)
        @php($t = ($k + .5) / 19)
        <circle class="mk-pearl" cx="{{ round(4 + $t * 192, 1) }}" cy="{{ round(4 + 16 * (1 - (2 * $t - 1) ** 2), 1) }}" r="3.4"/>
    @endforeach
    <path class="mk-pearl" d="M100 24c-4 6-5 8-5 11a5 5 0 0 0 10 0c0-3-1-5-5-11z"/>
    <circle class="mk-cap-dot" cx="4" cy="4" r="4"/><circle class="mk-cap-dot" cx="196" cy="4" r="4"/>
</svg>
