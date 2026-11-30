<footer class="pf-footer">
    @include('templates.phulora.parts.bunch', ['pos' => 'bl', 'class' => 'pf-footer-bunch-bl'])
    @include('templates.phulora.parts.bunch', ['pos' => 'br', 'class' => 'pf-footer-bunch-br'])
    <div class="pf-footer-inner">
        <svg class="pf-footer-sprig" viewBox="0 0 240 48" aria-hidden="true" focusable="false"><use href="#pf-sprig"/></svg>
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="pf-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="pf-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="pf-footer-names">{{ $bride }} <span class="pf-footer-and">{{ __('invitation.and') }}</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="pf-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="pf-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
