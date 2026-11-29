@php($autosaveMessages = ['saving' => __('builder.saving'), 'saved' => __('builder.autosaved'), 'failed' => __('builder.save_failed'), 'network' => __('builder.network_error'), 'unsaved' => __('builder.unsaved_warning')])
<form method="POST" action="{{ route('invitations.update.couple', $invitation) }}" x-data="autosaveForm(@js($autosaveMessages))" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="grid gap-6 md:grid-cols-2">
        @foreach (['bride', 'groom'] as $side)
            <section class="space-y-4 rounded-lg bg-cream/60 p-4">
                <h2 class="font-display text-lg text-brand-800">{{ __('builder.sections.'.$side) }}</h2>
                <x-input :name="$side.'_name_mr'" :label="__('builder.fields.'.$side.'_name_mr')" :value="$invitation->{$side.'_name_mr'}" required maxlength="150" lang="mr" />
                <x-input :name="$side.'_name'" :label="__('builder.fields.'.$side.'_name')" :hint="__('builder.fields.english_hint_'.$side)" :value="$invitation->{$side.'_name'}" maxlength="100" lang="en" />
                <x-input :name="$side.'_title_mr'" :label="__('builder.fields.'.$side.'_title_mr')" :value="$invitation->{$side.'_title_mr'}" :placeholder="__('builder.fields.'.$side.'_title_placeholder')" maxlength="50" lang="mr" />
                <x-input :name="$side.'_about_mr'" :label="__('builder.fields.'.$side.'_about_mr')" :value="$invitation->{$side.'_about_mr'}" maxlength="255" />
            </section>
        @endforeach
    </div>

    <x-textarea name="introduction_mr" :label="__('builder.fields.introduction_mr')" :value="$invitation->introduction_mr" rows="3" maxlength="2000" lang="mr" />

    @include('customer.invitations.partials.form-footer')
</form>
@include('customer.invitations.partials.photo-slots')
