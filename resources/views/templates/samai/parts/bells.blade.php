{{-- Hanging brass temple bells (घंटा) on chains. --}}
<div class="sm-bells" aria-hidden="true">
    @for ($b = 0; $b < 4; $b++)
        <span class="sm-bell">
            <svg viewBox="0 0 40 58" focusable="false">
                <circle cx="20" cy="5" r="3.6" fill="none" class="sm-sl" stroke-width="2"/>
                <path class="sm-b" d="M20 9C11 10 8 21 8 33c0 6-3 10-6 12h36c-3-2-6-6-6-12 0-12-3-23-12-24z"/>
                <path class="sm-bl" d="M14 16c-2 5-3 11-3 18" fill="none" stroke-width="2" stroke-linecap="round"/>
                <ellipse class="sm-bd" cx="20" cy="45.5" rx="18.5" ry="3"/>
                <circle class="sm-bl" cx="20" cy="51" r="4"/>
            </svg>
        </span>
    @endfor
</div>
