<footer class="km-footer">
    @include('templates.kamal.parts.pond', ['class' => 'km-pond--footer'])
    <div class="km-footer-inner">
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="km-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="km-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="km-footer-names">{{ $bride }} <span class="km-footer-and">{{ __('invitation.and') }}</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="km-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="km-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
