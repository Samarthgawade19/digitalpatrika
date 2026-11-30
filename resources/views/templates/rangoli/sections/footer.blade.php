<footer class="rg-footer">
    @include('templates.rangoli.parts.mandala', ['class' => 'rg-footer-mandala'])
    <div class="rg-footer-inner">
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="rg-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="rg-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="rg-footer-names">{{ $bride }} <span aria-hidden="true">❤</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="rg-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="rg-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
