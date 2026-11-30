<footer class="sb-footer">
    @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
        <p class="sb-footer-label">{{ __('invitation.with_love') }}</p>
        <p class="sb-footer-closing">{{ $invitation->closing_names_mr }}</p>
    @endif
    <p class="sb-footer-names">
        <span>{{ $bride }}</span>
        <span class="sb-footer-amp" aria-hidden="true">&amp;</span>
        <span>{{ $groom }}</span>
    </p>
    @if ($weddingDate)<p class="sb-footer-date">{{ $weddingDate }}@if ($weddingTime) / {{ $weddingTime }}@endif</p>@endif
    @include('templates._shared.parts.guest-share')
    @unless ($invitation->plan?->removes_branding)
        <p class="sb-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
    @endunless
</footer>
