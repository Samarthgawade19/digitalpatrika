<x-layouts.admin :title="__('admin.templates.title')">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($templates as $template)
            <article class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                @if ($template->preview_image_path)
                    <img src="{{ asset($template->preview_image_path) }}" alt="" class="h-48 w-full object-cover object-top" loading="lazy">
                @endif
                <div class="space-y-2 p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-semibold">{{ $template->name }} <span class="text-gray-500">{{ $template->name_mr }}</span></h2>
                        <x-badge :color="$template->is_active ? 'green' : 'gray'">{{ $template->is_active ? __('admin.common.active') : __('admin.common.inactive') }}</x-badge>
                    </div>
                    <p class="font-mono text-xs text-gray-500">{{ $template->key }}
                        @unless ($registry->exists($template->key))<x-badge color="red">{{ __('admin.templates.missing_folder') }}</x-badge>@endunless
                        @if ($template->is_premium)<x-badge color="gold">{{ __('admin.templates.premium') }}</x-badge>@endif
                    </p>
                    <p class="text-sm text-gray-600">{{ __('admin.templates.usage') }}: {{ $template->invitations_count }}</p>
                    <x-button variant="secondary" :href="route('admin.templates.edit', $template)" class="px-3 py-1.5">{{ __('admin.common.edit') }}</x-button>
                </div>
            </article>
        @endforeach
    </div>

    <section class="mt-8 max-w-2xl rounded-xl border border-dashed border-gray-300 bg-white p-5">
        <h2 class="font-semibold">{{ __('admin.templates.register') }}</h2>
        <p class="mb-3 text-sm text-gray-500">{{ __('admin.templates.register_hint') }}</p>
        @if (empty($unregistered))
            <p class="text-sm text-gray-500">{{ __('admin.templates.no_unregistered') }}</p>
        @else
            <form method="POST" action="{{ route('admin.templates.store') }}" class="grid gap-3 sm:grid-cols-3">
                @csrf
                <select name="key" class="rounded-lg border-gray-300" aria-label="{{ __('admin.templates.key') }}">
                    @foreach ($unregistered as $key)<option value="{{ $key }}">{{ $key }}</option>@endforeach
                </select>
                <x-input name="name" :placeholder="__('admin.common.name')" required maxlength="100" aria-label="{{ __('admin.common.name') }}" />
                <x-input name="name_mr" :placeholder="__('admin.templates.name_mr')" maxlength="150" aria-label="{{ __('admin.templates.name_mr') }}" />
                <x-button class="sm:col-span-3 sm:w-fit">{{ __('admin.common.create') }}</x-button>
            </form>
        @endif
    </section>
</x-layouts.admin>
