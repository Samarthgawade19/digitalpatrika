{{-- Lotus pond strip (hero bottom / footer top). Optional $class. --}}
<div class="km-pond {{ $class ?? '' }}" aria-hidden="true">
    <svg class="km-pond-svg" viewBox="0 0 400 150" preserveAspectRatio="xMidYMax slice" focusable="false">
        <path class="km-water" d="M0 64C40 56 80 68 120 62S200 54 240 62 330 70 400 60V150H0Z"/>
        <path class="km-water-line" d="M0 64C40 56 80 68 120 62S200 54 240 62 330 70 400 60"/>
        <path class="km-water-line km-water-line-2" d="M30 96C70 90 110 100 150 95M230 88C270 82 310 92 360 86M90 136C140 130 190 140 250 134"/>
        <ellipse class="km-ripple" cx="92" cy="128" rx="58" ry="9"/>
        <ellipse class="km-ripple km-ripple-2" cx="92" cy="128" rx="58" ry="9"/>
        <ellipse class="km-ripple km-ripple-3" cx="300" cy="106" rx="46" ry="7"/>
        <ellipse class="km-ripple km-ripple-4" cx="300" cy="106" rx="46" ry="7"/>
        <use href="#km-pad" x="-6" y="84" width="84" height="27"/>
        <use href="#km-pad" x="318" y="118" width="96" height="31"/>
        <use href="#km-pad" x="176" y="124" width="76" height="25"/>
        <use href="#km-pad" x="224" y="70" width="56" height="18"/>
        <use class="km-bob-2" href="#km-bud" x="34" y="38" width="22" height="52"/>
        <use class="km-bob-3" href="#km-bud" x="364" y="52" width="20" height="46"/>
        <use class="km-bob-1" href="#km-lotus" x="48" y="70" width="90" height="63"/>
        <use class="km-bob-2" href="#km-lotus" x="264" y="54" width="74" height="52"/>
        <use class="km-bob-3" href="#km-lotus" x="168" y="98" width="56" height="39"/>
    </svg>
</div>
