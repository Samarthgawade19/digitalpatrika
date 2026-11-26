<x-layouts.app :title="__('builder.new')">
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-semibold text-gray-900">{{ __('builder.new') }}</h1>
        <p class="mb-6 text-sm text-gray-500">{{ __('builder.new_subtitle') }}</p>

        <form method="POST" action="{{ route('invitations.store') }}" class="space-y-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            @csrf
            @include('customer.invitations.partials.template-picker', ['templates' => $templates, 'selected' => $templates->first()?->id])

            <div class="grid gap-4 sm:grid-cols-2">
                <x-input name="bride_name_mr" :label="__('builder.fields.bride_name_mr')" required maxlength="150" placeholder="नंदिनी" lang="mr" />
                <x-input name="groom_name_mr" :label="__('builder.fields.groom_name_mr')" required maxlength="150" placeholder="महेंद्र" lang="mr" />
                <x-input name="bride_name" :label="__('builder.fields.bride_name')" :hint="__('builder.fields.english_hint')" maxlength="100" placeholder="Nandini" lang="en" />
                <x-input name="groom_name" :label="__('builder.fields.groom_name')" maxlength="100" placeholder="Mahendra" lang="en" />
            </div>

            <x-button class="w-full sm:w-auto">{{ __('builder.create_button') }}</x-button>
        </form>
    </div>
</x-layouts.app>
