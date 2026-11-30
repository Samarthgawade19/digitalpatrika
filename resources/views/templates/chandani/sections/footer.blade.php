<footer class="ch-footer">
    <svg class="ch-footer-hills" viewBox="0 0 400 90" preserveAspectRatio="none" aria-hidden="true">
        <path class="ch-hill-back" d="M0 60 C50 30 90 40 130 52 C170 64 200 30 250 34 C300 38 330 58 400 40 V90 H0 Z"/>
        <path class="ch-hill-front" d="M0 74 C60 56 110 62 160 70 C210 78 260 56 310 60 C350 63 380 70 400 66 V90 H0 Z"/>
    </svg>
    <div class="ch-footer-inner">
        @include('templates.chandani.parts.crescent', ['class' => 'ch-footer-moon'])
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="ch-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="ch-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="ch-footer-names">{{ $bride }} <span aria-hidden="true">✦</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="ch-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="ch-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
