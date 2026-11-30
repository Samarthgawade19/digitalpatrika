<section class="inv-section pf-section pf-message reveal" id="message">
    <div class="pf-card">
        @include('templates.phulora.parts.bunch', ['pos' => 'tl', 'class' => 'pf-card-bunch-tl'])
        @include('templates.phulora.parts.bunch', ['pos' => 'br', 'class' => 'pf-card-bunch-br'])
        @include('templates.phulora.parts.heading')
        @if ($invitation->shloka_mr && ! $hasSection(\App\Enums\SectionType::Introduction))
            <p class="inv-shloka pf-shloka">{{ $invitation->shloka_mr }}</p>
        @endif
        <p class="inv-message pf-message-text">{{ $message }}</p>
        @if ($invitation->closing_names_mr)
            <p class="pf-closing-label">{{ __('invitation.with_love') }}</p>
            <p class="pf-closing">{{ $invitation->closing_names_mr }}</p>
        @endif
    </div>
</section>
