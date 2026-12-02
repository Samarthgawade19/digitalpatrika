<section class="inv-section pw-message reveal" id="message">
    <div class="pw-patra">
        <span class="pw-seal" aria-hidden="true">{{ __('invitation.shri') }}</span>
        @include('templates._shared.parts.heading')
        <p class="inv-message">{{ $message }}</p>
        @if ($invitation->closing_names_mr)
            <p class="inv-closing-label">{{ __('invitation.with_love') }}</p>
            <p class="inv-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
    </div>
</section>
