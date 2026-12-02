<footer class="gj-footer">
    <div class="gj-toran gj-toran-footer" aria-hidden="true"></div>
    @include('templates.gajraj.parts.palace', ['class' => 'gj-palace-footer'])
    <div class="gj-footer-inner">
        <div class="gj-footer-procession" aria-hidden="true">
            @include('templates.gajraj.parts.elephant', ['class' => ''])
            @include('templates.gajraj.parts.chhatri', ['class' => 'gj-footer-chhatri'])
            @include('templates.gajraj.parts.elephant', ['class' => 'gj-elephant-flip'])
        </div>
        @if ($invitation->closing_names_mr && ! $hasSection(\App\Enums\SectionType::Message))
            <p class="gj-footer-label">{{ __('invitation.with_love') }}</p>
            <p class="gj-footer-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
        <p class="gj-footer-names">{{ $bride }} <span aria-hidden="true">❀</span> {{ $groom }}</p>
        @if ($weddingDate)<p class="gj-footer-date">{{ $weddingDate }}</p>@endif
        @include('templates._shared.parts.guest-share')
        @unless ($invitation->plan?->removes_branding)
            <p class="gj-footer-brand">© {{ now()->year }} <a href="{{ route('home') }}">{{ __('invitation.made_with') }}</a></p>
        @endunless
    </div>
</footer>
