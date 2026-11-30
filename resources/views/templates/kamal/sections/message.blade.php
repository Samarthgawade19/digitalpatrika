<section class="inv-section km-section km-message reveal" id="message">
    <div class="km-card km-card--message">
        @include('templates.kamal.parts.heading')
        @if ($invitation->shloka_mr && ! $hasSection(\App\Enums\SectionType::Introduction))
            <p class="inv-shloka km-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        <p class="inv-message km-message-text">{{ $message }}</p>
        @if ($invitation->closing_names_mr)
            <p class="km-closing-label">{{ __('invitation.with_love') }}</p>
            <p class="km-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
    </div>
</section>
