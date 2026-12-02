{{-- Palace silhouette with domes, chhatris and lit jharokhas. Optional $class. --}}
<svg class="gj-palace {{ $class ?? '' }}" viewBox="0 0 400 150" preserveAspectRatio="xMidYMax meet" aria-hidden="true" focusable="false">
    <g class="gj-palace-far">
        <path d="M0 150V96h14V84l6-8 6 8v12h22V70h4l2-8 2 8h4v26h28V150zM400 150V96h-14V84l-6-8-6 8v12h-22V70h-4l-2-8-2 8h-4v26h-28V150z"/>
    </g>
    <g class="gj-palace-near">
        {{-- side wings --}}
        <path d="M70 150V100h10q4-14 14-16 10 2 14 16h8V88h6V80h-4l10-14 10 14h-4v8h6v12h18V150z"/>
        <path d="M330 150V100h-10q-4-14-14-16-10 2-14 16h-8V88h-6V80h4l-10-14-10 14h4v8h-6v12h-18V150z"/>
        {{-- central palace with the great dome --}}
        <path d="M150 150V84h8V72h-4l12-14 12 14h-4v12h8V64h12v-6c0-16 10-26 26-32l-1-8 3-6 3 6-1 8c16 6 26 16 26 32v6h12v20h8V72h-4l12-14 12 14h-4v12h8V150z"/>
    </g>
    <g class="gj-palace-lights">
        <path d="M193 84q7-10 14 0v14h-14zM176 96q4-6 8 0v10h-8zM216 96q4-6 8 0v10h-8zM160 100q3-5 6 0v8h-6zM234 100q3-5 6 0v8h-6z"/>
        <path d="M89 110q5-7 10 0v10H89zM301 110q5-7 10 0v10h-10zM124 108h6v8h-6zM270 108h6v8h-6z"/>
    </g>
</svg>
