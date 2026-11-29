<x-layouts.admin :title="__('admin.templates.title').' — '.$template->name">
    @unless ($folderExists)
        <p class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ __('admin.templates.missing_folder') }}: resources/views/templates/{{ $template->key }}</p>
    @endunless

    <form method="POST" action="{{ route('admin.templates.update', $template) }}" class="max-w-3xl space-y-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        @csrf
        @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="name" :label="__('admin.common.name')" :value="$template->name" required maxlength="100" />
            <x-input name="name_mr" :label="__('admin.templates.name_mr')" :value="$template->name_mr" maxlength="150" lang="mr" />
            <x-textarea name="description" :label="__('admin.templates.description')" :value="$template->description" rows="2" />
            <x-textarea name="description_mr" :label="__('admin.templates.description_mr')" :value="$template->description_mr" rows="2" lang="mr" />
            <x-input name="sort_order" type="number" min="0" :label="__('admin.common.sort_order')" :value="$template->sort_order" required />
            <div>
                <label for="palette" class="mb-1 block text-sm font-medium text-gray-700">{{ __('admin.templates.default_palette') }}</label>
                <select id="palette" name="palette" class="block w-full rounded-lg border-gray-300">
                    @foreach ($palettes as $key => $p)
                        <option value="{{ $key }}" @selected(($template->default_theme['palette'] ?? null) === $key)>{{ $p['label_mr'] }} ({{ $p['label'] }})</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex flex-wrap gap-6 text-sm">
            @foreach (['is_active' => __('admin.common.active'), 'is_premium' => __('admin.templates.premium')] as $flag => $label)
                <label class="flex items-center gap-2">
                    <input type="hidden" name="{{ $flag }}" value="0">
                    <input type="checkbox" name="{{ $flag }}" value="1" class="rounded border-gray-300 text-brand-700" @checked($template->{$flag})>
                    {{ $label }}
                </label>
            @endforeach
        </div>

        <fieldset>
            <legend class="mb-2 font-semibold">{{ __('admin.templates.sections') }}</legend>
            <ol class="divide-y divide-gray-100 rounded-xl border border-gray-200">
                @foreach ($template->sections->sortBy('sort_order') as $section)
                    <li class="flex items-center gap-3 px-3 py-2">
                        <input type="hidden" name="sections[{{ $section->section_type->value }}][type]" value="{{ $section->section_type->value }}">
                        <input type="hidden" name="sections[{{ $section->section_type->value }}][enabled]" value="0">
                        <label class="flex flex-1 items-center gap-3 text-sm">
                            <input type="checkbox" name="sections[{{ $section->section_type->value }}][enabled]" value="1" class="rounded border-gray-300 text-brand-700" @checked($section->is_default_enabled)>
                            {{ $section->section_type->label() }}
                        </label>
                        <span class="flex gap-1" x-data>
                            <button type="button" class="rounded border border-gray-200 px-2 text-sm" aria-label="↑" @click="const li = $el.closest('li'); li.previousElementSibling && li.parentNode.insertBefore(li, li.previousElementSibling)">↑</button>
                            <button type="button" class="rounded border border-gray-200 px-2 text-sm" aria-label="↓" @click="const li = $el.closest('li'); li.nextElementSibling && li.parentNode.insertBefore(li.nextElementSibling, li)">↓</button>
                        </span>
                    </li>
                @endforeach
            </ol>
        </fieldset>

        <div class="flex gap-3">
            <x-button>{{ __('admin.common.save') }}</x-button>
            <x-button variant="secondary" :href="route('admin.templates.index')">{{ __('admin.common.back') }}</x-button>
        </div>
    </form>
</x-layouts.admin>
