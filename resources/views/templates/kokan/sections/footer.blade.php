<footer class="kk-footer">
    <span class="kk-footer-wave" aria-hidden="true"></span>
    @include('templates.kokan.parts.palm', ['class' => 'kk-footer-palm kk-footer-palm-l'])
    @include('templates.kokan.parts.palm', ['class' => 'kk-footer-palm kk-footer-palm-r'])
    <div class="kk-footer-inner">
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="kk-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="kk-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="kk-footer-names">{{ $bride }} <span aria-hidden="true">❤</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="kk-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="kk-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
