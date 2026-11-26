@php($autosaveMessages = ['saving' => __('builder.saving'), 'saved' => __('builder.autosaved'), 'failed' => __('builder.save_failed'), 'network' => __('builder.network_error'), 'unsaved' => __('builder.unsaved_warning')])
@php($local = $invitation->wedding_at?->copy()->setTimezone($invitation->timezone))
<form method="POST" action="{{ route('invitations.update.details', $invitation) }}" x-data="autosaveForm(@js($autosaveMessages))" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="grid gap-4 sm:grid-cols-2">
        <x-input name="wedding_date" type="date" :label="__('builder.fields.wedding_date')" :value="$local?->format('Y-m-d')" />
        <x-input name="wedding_time" type="time" :label="__('builder.fields.wedding_time')" :value="$local && $local->format('H:i') !== '00:00' ? $local->format('H:i') : null" :hint="$invitation->timezone" />
    </div>

    <section class="space-y-4">
        <h2 class="font-display text-lg text-brand-800">{{ __('builder.sections.wording') }}</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="headline_mr" :label="__('builder.fields.headline_mr')" :value="$invitation->headline_mr" :placeholder="__('builder.fields.headline_placeholder')" maxlength="150" lang="mr" />
            <x-input name="tagline_mr" :label="__('builder.fields.tagline_mr')" :value="$invitation->tagline_mr" :placeholder="__('builder.fields.tagline_placeholder')" maxlength="255" lang="mr" />
        </div>
        <x-textarea name="message_mr" :label="__('builder.fields.message_mr')" :value="$invitation->message_mr" :placeholder="__('builder.fields.message_placeholder')" rows="5" maxlength="3000" lang="mr" />
        <x-textarea name="shloka_mr" :label="__('builder.fields.shloka_mr')" :value="$invitation->shloka_mr" rows="4" maxlength="2000" lang="mr" />
        <x-input name="closing_names_mr" :label="__('builder.fields.closing_names_mr')" :value="$invitation->closing_names_mr" :placeholder="__('builder.fields.closing_placeholder')" maxlength="500" lang="mr" />
        <x-textarea name="message_en" :label="__('builder.fields.message_en')" :value="$invitation->message_en" rows="3" maxlength="3000" lang="en" />
    </section>

    @include('customer.invitations.partials.form-footer')
</form>
