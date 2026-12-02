{{-- A caparisoned royal elephant facing right: painted face, jhool, ambari, bells, tassels, chhatri. Optional $class (gj-elephant-flip faces left). --}}
<svg class="gj-elephant {{ $class ?? '' }}" viewBox="0 -42 204 244" aria-hidden="true" focusable="false">
    <ellipse class="gj-e-ground" cx="100" cy="197" rx="86" ry="5"/>

    {{-- chhatri umbrella held over the ambari --}}
    <g class="gj-chhatri">
        <path class="gj-s-gold" d="M116 40V-14" stroke-width="2.6"/>
        <path class="gj-f-jhool" d="M80 -2C82 -18 96 -26 116 -26S150 -18 152 -2Z"/>
        <path class="gj-s-gold" d="M86 -6C92 -17 104 -22 116 -22S140 -17 146 -6M116 -26V-2M100 -24L95 -2M132 -24L137 -2" stroke-width="1.1"/>
        <path class="gj-f-gold" d="M78 -3h76v4H78z"/>
        <path class="gj-f-velvet" d="M78 1h76l-4.75 6-4.75-6-4.75 6-4.75-6-4.75 6-4.75-6-4.75 6-4.75-6-4.75 6-4.75-6-4.75 6-4.75-6-4.75 6-4.75-6-4.75 6z"/>
        <g class="gj-f-gold">
            <circle cx="82.75" cy="10" r="1.8"/><circle cx="97" cy="10" r="1.8"/><circle cx="111.25" cy="10" r="1.8"/>
            <circle cx="120.75" cy="10" r="1.8"/><circle cx="135" cy="10" r="1.8"/><circle cx="149.25" cy="10" r="1.8"/>
            <path d="M113 -34l3-6 3 6-3 4z"/><circle cx="116" cy="-28" r="2.6"/>
        </g>
    </g>

    {{-- far legs and tail --}}
    <rect class="gj-f-gaja-deep" x="66" y="134" width="19" height="60" rx="7"/>
    <rect class="gj-f-gaja-deep" x="104" y="134" width="19" height="60" rx="7"/>
    <path class="gj-s-gaja" d="M30 100C24 116 24 132 22 150" stroke-width="3.4"/>
    <path class="gj-f-gaja-deep" d="M18 148c2-3 7-3 8 0l1 10c-3 2-8 2-10 0z"/>

    {{-- body, head and trunk --}}
    <path class="gj-f-gaja" d="M36 152C20 134 20 98 42 82 66 64 118 62 140 70 152 58 178 62 186 84 190 102 184 126 186 146 187 160 191 170 199 168 204 170 202 182 192 184 180 186 172 174 170 158 169 146 168 136 166 130 158 132 150 138 140 144L140 154C116 162 66 162 36 152Z"/>
    <path class="gj-f-shine" d="M54 84C76 72 112 70 134 76 112 74 78 76 56 90Z"/>

    {{-- near legs with anklets and toenails --}}
    <rect class="gj-f-gaja" x="38" y="128" width="26" height="68" rx="9"/>
    <rect class="gj-f-gaja" x="124" y="128" width="26" height="68" rx="9"/>
    <g class="gj-f-ivory">
        <path d="M41 196a4 4 0 0 1 7 0zM49 196a4 4 0 0 1 7 0zM57 196a3.5 3.5 0 0 1 6 0zM127 196a4 4 0 0 1 7 0zM135 196a4 4 0 0 1 7 0zM143 196a3.5 3.5 0 0 1 6 0z"/>
    </g>
    <g class="gj-f-gold">
        <rect x="38" y="174" width="26" height="5" rx="2"/><rect x="124" y="174" width="26" height="5" rx="2"/>
        <rect x="66" y="176" width="19" height="4" rx="2"/><rect x="104" y="176" width="19" height="4" rx="2"/>
        <circle cx="42" cy="183" r="1.8"/><circle cx="48" cy="184" r="1.8"/><circle cx="54" cy="184" r="1.8"/><circle cx="60" cy="183" r="1.8"/>
        <circle cx="128" cy="183" r="1.8"/><circle cx="134" cy="184" r="1.8"/><circle cx="140" cy="184" r="1.8"/><circle cx="146" cy="183" r="1.8"/>
    </g>
    {{-- painted dots on the near legs --}}
    <g class="gj-f-paint">
        <circle cx="51" cy="146" r="2.2"/><circle cx="45" cy="156" r="1.6"/><circle cx="57" cy="156" r="1.6"/><circle cx="51" cy="164" r="1.6"/>
        <circle cx="137" cy="146" r="2.2"/><circle cx="131" cy="156" r="1.6"/><circle cx="143" cy="156" r="1.6"/><circle cx="137" cy="164" r="1.6"/>
    </g>

    {{-- jhool (caparison cloth) --}}
    <path class="gj-f-jhool" d="M44 84C66 66 116 62 141 72L142 128q-7 10-14 0q-7 10-14 0q-7 10-14 0q-7 10-14 0q-7 10-14 0q-7 10-14 0q-7 10-14 0Z"/>
    <path class="gj-s-gold" d="M50 88C70 73 112 69 135 77L136 122H50Z" stroke-width="2.2"/>
    <path class="gj-s-gold" d="M55 92C73 80 110 76 130 83L131 117H55Z" stroke-width=".9"/>
    <g class="gj-f-gold">
        <circle cx="93" cy="100" r="9"/>
        <circle cx="66" cy="102" r="2"/><circle cx="76" cy="94" r="2"/><circle cx="110" cy="92" r="2"/><circle cx="121" cy="102" r="2"/>
        <circle cx="66" cy="112" r="1.4"/><circle cx="121" cy="112" r="1.4"/><circle cx="80" cy="110" r="1.4"/><circle cx="106" cy="110" r="1.4"/>
    </g>
    <circle class="gj-f-velvet" cx="93" cy="100" r="5"/>
    <circle class="gj-f-gold-light" cx="93" cy="100" r="2"/>
    <g class="gj-tassels">
        <g class="gj-tassel"><path class="gj-s-gold" d="M135 134v8" stroke-width="1.4"/><path class="gj-f-velvet" d="M132 142h6l1 8h-8z"/><circle class="gj-f-gold" cx="135" cy="142" r="2"/></g>
        <g class="gj-tassel"><path class="gj-s-gold" d="M107 134v8" stroke-width="1.4"/><path class="gj-f-velvet" d="M104 142h6l1 8h-8z"/><circle class="gj-f-gold" cx="107" cy="142" r="2"/></g>
        <g class="gj-tassel"><path class="gj-s-gold" d="M79 134v8" stroke-width="1.4"/><path class="gj-f-velvet" d="M76 142h6l1 8h-8z"/><circle class="gj-f-gold" cx="79" cy="142" r="2"/></g>
        <g class="gj-tassel"><path class="gj-s-gold" d="M51 134v8" stroke-width="1.4"/><path class="gj-f-velvet" d="M48 142h6l1 8h-8z"/><circle class="gj-f-gold" cx="51" cy="142" r="2"/></g>
    </g>

    {{-- ambari (howdah) --}}
    <path class="gj-f-jhool-deep" d="M56 56h76l-4 14H60z"/>
    <path class="gj-f-gold" d="M53 54h82v4H53z"/>
    <path class="gj-f-velvet" d="M60 40h68v14H60z"/>
    <path class="gj-s-gold" d="M60 40h68v14H60zM68 40v14M76 40v14M84 40v14M92 40v14M100 40v14M108 40v14M116 40v14M124 40v14M60 47h68" stroke-width="1.1"/>
    <g class="gj-f-gold">
        <rect x="61" y="28" width="3.4" height="12"/><rect x="92.3" y="28" width="3.4" height="12"/><rect x="124" y="28" width="3.4" height="12"/>
        <path d="M54 30C68 18 82 14 94 13 106 14 120 18 134 30Z"/>
    </g>
    <path class="gj-f-velvet" d="M62 30C72 22 84 19 94 18 104 19 116 22 126 30Z" opacity=".6"/>
    <path class="gj-s-gold" d="M56 31q4.75 6 9.5 0q4.75 6 9.5 0q4.75 6 9.5 0q4.75 6 9.5 0q4.75 6 9.5 0q4.75 6 9.5 0q4.75 6 9.5 0q4.75 6 9.5 0" stroke-width="1.6"/>

    {{-- neck rope with bells --}}
    <path class="gj-s-gold" d="M140 78C154 98 152 122 140 140" stroke-width="3.2"/>
    {{-- ear with a painted border --}}
    <path class="gj-f-gaja-deep" d="M148 74C128 72 116 92 120 112 124 130 140 134 150 124 152 108 154 90 148 74Z"/>
    <path class="gj-s-paint" d="M146 80C131 80 124 95 126 110 129 124 140 126 146 120" stroke-width="1.6" stroke-dasharray="0.1 4.5"/>

    <g class="gj-bells">
        <path class="gj-s-gold" d="M146 112v10M144 126v8" stroke-width="1.2"/>
        <path class="gj-f-gold" d="M141 130q0-8 5-9 5 1 5 9zM139 140q0-8 5-9 5 1 5 9z"/>
        <circle class="gj-f-gold-deep" cx="146" cy="131.5" r="1.4"/><circle class="gj-f-gold-deep" cx="144" cy="141.5" r="1.4"/>
    </g>

    {{-- painted face: mukhpatti, trunk rings, eye, tusk --}}
    <path class="gj-f-gold" d="M156 64C172 60 184 72 186 88L184 118 178 136 173 118 171 92C169 80 164 72 156 64Z"/>
    <path class="gj-f-velvet" d="M166 70C174 72 180 80 181 90L179 112 177 120 175 108 174 90C173 82 170 76 166 70Z"/>
    <g class="gj-f-gold-light">
        <circle cx="176" cy="84" r="2.6"/><circle cx="177" cy="98" r="2.2"/><circle cx="176.5" cy="110" r="1.8"/>
    </g>
    <circle class="gj-f-jhool" cx="178" cy="136" r="3"/>
    <path class="gj-s-gold" d="M171 148h14M172 156h14M173 164h14" stroke-width="2.2"/>
    <g class="gj-f-paint">
        <circle cx="158" cy="104" r="1.6"/><circle cx="163" cy="110" r="1.6"/><circle cx="156" cy="114" r="1.6"/><circle cx="161" cy="119" r="1.3"/>
    </g>
    <path class="gj-s-dark" d="M159 86q5-4 10 0" stroke-width="1.4"/>
    <circle class="gj-f-dark" cx="164" cy="89" r="2.4"/>
    <circle class="gj-f-ivory" cx="164.8" cy="88.2" r=".8"/>
    <path class="gj-s-ivory" d="M164 132C170 142 182 145 192 137" stroke-width="5"/>
</svg>
