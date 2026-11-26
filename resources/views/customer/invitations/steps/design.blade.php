@php($autosaveMessages = ['saving' => __('builder.saving'), 'saved' => __('builder.autosaved'), 'failed' => __('builder.save_failed'), 'network' => __('builder.network_error'), 'unsaved' => __('builder.unsaved_warning')])
<form method="POST" action="{{ route('invitations.update.design', $invitation) }}" x-data="autosaveForm(@js($autosaveMessages))" class="space-y-8">
    @csrf
    @method('PUT')

    {{-- Colour palette (only palettes the template defines) --}}
    <fieldset>
        <legend class="font-display text-lg text-brand-800">{{ __('builder.design.palette') }}</legend>
        <p class="mb-3 text-sm text-gray-500">{{ __('builder.design.palette_hint', ['template' => $invitation->template->displayName()]) }}</p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            @foreach ($palettes as $key => $palette)
                <label class="cursor-pointer">
                    <input type="radio" name="palette" value="{{ $key }}" class="peer sr-only" @checked($currentPalette === $key)>
                    <div class="flex items-center gap-3 rounded-xl border-2 border-gray-200 p-3 transition peer-checked:border-brand-600 peer-checked:ring-2 peer-checked:ring-brand-200 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400">
                        <span class="flex -space-x-2" aria-hidden="true">
                            @foreach (array_slice(array_values(array_filter($palette['colors'], fn ($c) => preg_match('/^#[0-9a-fA-F]{6}$/', $c))), 0, 4) as $color)
                                <span class="block h-7 w-7 rounded-full border-2 border-white shadow" style="background: {{ $color }}"></span>
                            @endforeach
                        </span>
                        <span class="text-sm font-medium">{{ app()->getLocale() === 'mr' ? $palette['label_mr'] : $palette['label'] }}</span>
                    </div>
                </label>
            @endforeach
        </div>
        <p data-error-for="palette" class="mt-2 text-sm text-red-600" @unless ($errors->has('palette')) hidden @endunless>{{ $errors->first('palette') }}</p>
    </fieldset>

    {{-- Sections: show/hide + order --}}
    <fieldset>
        <legend class="font-display text-lg text-brand-800">{{ __('builder.design.sections') }}</legend>
        <p class="mb-3 text-sm text-gray-500">{{ __('builder.design.sections_hint') }}</p>

        <ol class="divide-y divide-gray-100 rounded-xl border border-gray-200" x-ref="list">
            @foreach ($sectionRows as $row)
                @php($type = $row->section_type)
                @php($locked = $type === \App\Enums\SectionType::Hero)
                @php($pinned = in_array($type, [\App\Enums\SectionType::Hero, \App\Enums\SectionType::Footer], true))
                <li class="flex items-center gap-3 px-3 py-2.5" data-section @if ($pinned) data-pinned @endif>
                    <input type="hidden" name="sections[{{ $type->value }}][type]" value="{{ $type->value }}">
                    <input type="hidden" name="sections[{{ $type->value }}][enabled]" value="{{ $locked ? 1 : 0 }}">
                    <label class="flex flex-1 items-center gap-3">
                        <input type="checkbox" name="sections[{{ $type->value }}][enabled]" value="1"
                            class="h-5 w-5 rounded border-gray-300 text-brand-700 focus:ring-brand-500"
                            @checked($row->enabled || $locked) @disabled($locked)>
                        <span class="text-sm font-medium">{{ $type->label() }}</span>
                        @if ($locked)<span class="text-xs text-gray-400">{{ __('builder.design.always_on') }}</span>@endif
                    </label>
                    @unless ($pinned)
                        {{-- Rows never move past the pinned cover (first) or footer (last). --}}
                        <span class="flex gap-1">
                            <button type="button" class="rounded-md border border-gray-200 px-2 py-1 text-sm hover:bg-gray-50"
                                aria-label="{{ __('builder.design.move_up', ['section' => $type->label()]) }}"
                                @click="const li = $el.closest('li'), prev = li.previousElementSibling; if (prev && ! prev.hasAttribute('data-pinned')) { li.parentNode.insertBefore(li, prev); $root.dispatchEvent(new Event('change')); $el.focus(); }">↑</button>
                            <button type="button" class="rounded-md border border-gray-200 px-2 py-1 text-sm hover:bg-gray-50"
                                aria-label="{{ __('builder.design.move_down', ['section' => $type->label()]) }}"
                                @click="const li = $el.closest('li'), next = li.nextElementSibling; if (next && ! next.hasAttribute('data-pinned')) { li.parentNode.insertBefore(next, li); $root.dispatchEvent(new Event('change')); $el.focus(); }">↓</button>
                        </span>
                    @endunless
                </li>
            @endforeach
        </ol>
        <p data-error-for="sections" class="mt-2 text-sm text-red-600" hidden></p>
    </fieldset>

    @include('customer.invitations.partials.form-footer')
</form>
