@php($autosaveMessages = ['saving' => __('builder.saving'), 'saved' => __('builder.autosaved'), 'failed' => __('builder.save_failed'), 'network' => __('builder.network_error'), 'unsaved' => __('builder.unsaved_warning')])
<form method="POST" action="{{ route('invitations.update.template', $invitation) }}" x-data="autosaveForm(@js($autosaveMessages))">
    @csrf
    @method('PUT')
    @include('customer.invitations.partials.template-picker', ['templates' => $templates, 'selected' => $invitation->template_id])
    @include('customer.invitations.partials.form-footer')
</form>
