<footer class="pp-footer">
    @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
        <p class="pp-footer-label">{{ __('invitation.with_love') }}</p>
        <p class="pp-footer-closing">{{ $invitation->closing_names_mr }}</p>
    @endif
    <p class="pp-footer-names">{{ $bride }} <span aria-hidden="true">❤</span> {{ $groom }}</p>
    @include('templates._shared.parts.guest-share')
    @unless ($invitation->plan?->removes_branding)
        <p class="pp-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
    @endunless
</footer>
