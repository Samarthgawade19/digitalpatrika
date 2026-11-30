<footer class="sv-footer">
    <div class="sv-rays sv-rays-footer" aria-hidden="true"></div>
    @include('templates.suvarna.parts.fan', ['class' => 'sv-footer-fan'])
    @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
        <p class="sv-footer-label">{{ __('invitation.with_love') }}</p>
        <p class="sv-footer-closing">{{ $invitation->closing_names_mr }}</p>
    @endif
    <p class="sv-footer-names"><span class="sv-foil">{{ $bride }}</span> <span class="sv-footer-amp">&amp;</span> <span class="sv-foil">{{ $groom }}</span></p>
    @if ($weddingDate)<p class="sv-footer-date">{{ $weddingDate }}</p>@endif
    @include('templates.suvarna.parts.rule')
    @include('templates._shared.parts.guest-share')
    @unless ($invitation->plan?->removes_branding)
        <p class="sv-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
    @endunless
</footer>
