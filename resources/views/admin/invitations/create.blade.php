<x-layouts.admin :title="__('admin.invitations.create')">
    <form method="POST" action="{{ route('admin.invitations.store') }}" class="max-w-3xl space-y-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        @csrf

        <section class="space-y-4">
            <h2 class="font-semibold">{{ __('admin.invitations.client') }}</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-input name="client_name" :label="__('admin.invitations.client_name')" maxlength="150" />
                <x-input name="client_phone" type="tel" :label="__('admin.invitations.client_phone')" inputmode="tel" maxlength="15" placeholder="98XXXXXXXX" />
            </div>
            <x-textarea name="client_notes" :label="__('admin.invitations.client_notes')" rows="2" maxlength="1000" />
        </section>

        <section class="space-y-4 border-t border-gray-100 pt-5">
            @include('customer.invitations.partials.template-picker', ['templates' => $templates, 'selected' => $templates->first()?->id])
            <div class="grid gap-4 sm:grid-cols-2">
                <x-input name="bride_name_mr" :label="__('builder.fields.bride_name_mr')" required maxlength="150" lang="mr" />
                <x-input name="groom_name_mr" :label="__('builder.fields.groom_name_mr')" required maxlength="150" lang="mr" />
                <x-input name="bride_name" :label="__('builder.fields.bride_name')" :hint="__('builder.fields.english_hint_bride')" maxlength="100" lang="en" />
                <x-input name="groom_name" :label="__('builder.fields.groom_name')" :hint="__('builder.fields.english_hint_groom')" maxlength="100" lang="en" />
            </div>
        </section>

        <div class="flex gap-3">
            <x-button>{{ __('builder.create_button') }} →</x-button>
            <x-button variant="secondary" :href="route('admin.invitations.index')">{{ __('admin.common.back') }}</x-button>
        </div>
    </form>
</x-layouts.admin>
