{{-- Twinkling sparkles for the hero sky (decorative; CSS animates opacity per class). --}}
<svg class="ch-sparkles" viewBox="0 0 400 860" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <defs>
        <path id="ch-sp" d="M0 -10 L2 -2 L10 0 L2 2 L0 10 L-2 2 L-10 0 L-2 -2 Z"/>
    </defs>
    @foreach ([[38, 92, .9, 1], [112, 40, .6, 2], [205, 118, .5, 3], [292, 54, .7, 4], [362, 160, .9, 2], [24, 250, .6, 3], [356, 300, .5, 1], [70, 410, .45, 4], [330, 470, .7, 3], [18, 560, .55, 2], [380, 600, .5, 4], [150, 700, .5, 1], [265, 760, .6, 2], [55, 790, .45, 3], [240, 20, .4, 1], [170, 300, .35, 2]] as [$x, $y, $s, $t])
        <use href="#ch-sp" class="ch-tw ch-tw-{{ $t }}" transform="translate({{ $x }} {{ $y }}) scale({{ $s }})"/>
    @endforeach
    @foreach ([[80, 150, 1.4, 2], [250, 210, 1.1, 1], [140, 520, 1.3, 3], [300, 380, 1.2, 4], [210, 640, 1.4, 1], [95, 330, 1, 4], [345, 720, 1.2, 3], [10, 700, 1, 2], [390, 40, 1.3, 3], [200, 820, 1.1, 4]] as [$x, $y, $r, $t])
        <circle class="ch-tw ch-tw-{{ $t }}" cx="{{ $x }}" cy="{{ $y }}" r="{{ $r }}"/>
    @endforeach
</svg>
