{{-- Peacock-feather fan (like Shrinathji's mor-mukut) around a gold medallion on a lotus seat. Optional $class, $initials. --}}
<div class="pw-fan {{ $class ?? '' }}" aria-hidden="true">
    <svg class="pw-fan-art" viewBox="0 0 300 300" focusable="false">
        <circle class="pw-fan-halo" cx="150" cy="168" r="140"/>
        @foreach ([-80, -60, -40, -20, 0, 20, 40, 60, 80] as $a)
            <use href="#pw-feather" x="-20" y="-150" width="40" height="150" transform="translate(150 168) rotate({{ $a }}) scale({{ [0 => 1.02, 20 => 1, 40 => .97, 60 => .92, 80 => .86][abs($a)] }})"/>
        @endforeach
        <use href="#pw-lotus" x="64" y="186" width="172" height="143"/>
        <circle class="pw-fan-disc" cx="150" cy="168" r="48"/>
        <circle class="pw-fan-ring" cx="150" cy="168" r="41"/>
        @for ($k = 0; $k < 24; $k++)
            <circle class="pw-fan-bead" cx="{{ round(150 + cos($k * M_PI / 12) * 44.5, 1) }}" cy="{{ round(168 + sin($k * M_PI / 12) * 44.5, 1) }}" r="1.3"/>
        @endfor
    </svg>
    @if (! empty($initials))
        <span class="pw-fan-mono">{{ $initials }}</span>
    @endif
</div>
