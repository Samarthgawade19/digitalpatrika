{{-- Fixed event icon set (line art, inherits currentColor). Expects $icon key. --}}
<svg class="inv-icon" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($icon)
    @case('haldi')
        {{-- bowl of turmeric --}}
        <path d="M8 24h32a16 14 0 0 1-32 0z"/><path d="M14 24c2-4 6-6 10-6s8 2 10 6"/><circle cx="24" cy="15" r="3"/><path d="M18 42h12"/>
        @break
    @case('mehendi')
        {{-- hand with pattern --}}
        <path d="M17 42V22a3 3 0 0 1 6 0v-8a3 3 0 0 1 6 0v6a3 3 0 0 1 6 0v12c0 6-4 10-10 10h-4c-2 0-4-2-4-4z"/><path d="M17 26l-4-4a3 3 0 0 0-4 4l8 8"/><circle cx="26" cy="31" r="3"/><path d="M26 25v-2M26 39v-2M20 31h-2M34 31h-2"/>
        @break
    @case('sangeet')
        {{-- music notes --}}
        <path d="M18 34V12l20-4v22"/><circle cx="13" cy="34" r="5"/><circle cx="33" cy="30" r="5"/><path d="M18 18l20-4"/>
        @break
    @case('sakharpuda')
        {{-- single ring with gem --}}
        <circle cx="24" cy="30" r="11"/><path d="M19 14l5-6 5 6-5 5z"/>
        @break
    @case('wedding')
        {{-- two rings --}}
        <circle cx="18" cy="28" r="10"/><circle cx="30" cy="28" r="10"/><path d="M27 10l3-4 3 4-3 3z"/>
        @break
    @case('varat')
        {{-- dhol drum --}}
        <ellipse cx="24" cy="16" rx="12" ry="5"/><path d="M12 16v16c0 3 5 5 12 5s12-2 12-5V16"/><path d="M12 22l24 8M36 22l-24 8"/><path d="M6 8l8 6M42 8l-8 6"/>
        @break
    @case('reception')
        {{-- two glasses / celebration --}}
        <path d="M14 8h8l-1 12a3 3 0 0 1-6 0z"/><path d="M18 23v13M14 36h8"/><path d="M26 8h8l-1 12a3 3 0 0 1-6 0z"/><path d="M30 23v13M26 36h8"/><path d="M24 4v2M20 5l1 2M28 5l-1 2"/>
        @break
    @case('puja')
        {{-- kalash --}}
        <path d="M16 20c-3 3-4 7-2 12 2 5 6 8 10 8s8-3 10-8c2-5 1-9-2-12z"/><path d="M15 20h18"/><path d="M18 20c0-4 2-7 6-9 4 2 6 5 6 9"/><path d="M24 11V6M20 8l4-2 4 2"/><circle cx="24" cy="30" r="3"/>
        @break
    @case('ganesh')
        {{-- stylised Om-like swirl --}}
        <path d="M14 20c0-5 4-8 9-8 4 0 7 3 7 6s-3 5-6 5"/><path d="M24 23c5 0 9 3 9 8s-4 9-9 9-9-4-9-8"/><path d="M33 26c3-1 6 1 6 4"/><circle cx="34" cy="10" r="2"/><path d="M28 8c3-2 7-2 9 0"/>
        @break
    @default
        {{-- diya (oil lamp) --}}
        <path d="M8 28h32c-2 7-8 11-16 11S10 35 8 28z"/><path d="M24 28c-4-4-4-9 0-14 4 5 4 10 0 14z"/><path d="M20 42h8"/>
@endswitch
</svg>
