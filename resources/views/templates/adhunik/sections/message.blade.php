<section class="inv-section ad-message reveal" id="message">
    @if ($invitation->shloka_mr && ! $hasSection(\App\Enums\SectionType::Introduction))
        <p class="ad-shloka">{{ $invitation->shloka_mr }}</p>
    @endif
    <p class="inv-message">{{ $message }}</p>
    @if ($invitation->closing_names_mr)
        <p class="ad-closing-label">{{ __('invitation.with_love') }}</p>
        <p class="ad-closing">{{ $invitation->closing_names_mr }}</p>
    @endif
</section>
