{{-- Expects: $templates, $selected (template id or null) --}}
<fieldset>
    <legend class="mb-3 text-sm font-medium text-gray-700">{{ __('builder.choose_template') }}</legend>
    <div class="grid gap-3 sm:grid-cols-3">
        @foreach ($templates as $template)
            @php($theme = $template->default_theme ?? [])
            <label class="group relative cursor-pointer">
                <input type="radio" name="template_id" value="{{ $template->id }}" class="peer sr-only"
                    @checked((int) old('template_id', $selected) === $template->id) required>
                <div class="overflow-hidden rounded-xl border-2 border-gray-200 bg-white transition peer-checked:border-brand-600 peer-checked:ring-2 peer-checked:ring-brand-200 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400">
                    @if ($template->preview_image_path)
                        <img src="{{ asset($template->preview_image_path) }}" alt="" loading="lazy" class="aspect-[3/4] w-full object-cover object-top">
                    @else
                        {{-- Colour swatch until template preview images exist --}}
                        <div class="flex aspect-[3/4] w-full flex-col items-center justify-center gap-2 p-4 text-center"
                            style="background: {{ e($theme['background'] ?? '#fbf7f0') }}; color: {{ e($theme['primary'] ?? '#8c2530') }}">
                            <span class="font-display text-2xl">{{ __('invitation.default_headline') }}</span>
                            <span class="h-px w-16" style="background: {{ e($theme['accent'] ?? '#d4a12f') }}"></span>
                            <span class="text-xs opacity-80">{{ $template->displayName() }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between px-3 py-2">
                        <span class="text-sm font-semibold">{{ $template->displayName() }}</span>
                        @if ($template->is_premium)
                            <span class="rounded-full bg-gold-100 px-2 py-0.5 text-xs text-gold-700">{{ __('builder.premium') }}</span>
                        @endif
                    </div>
                </div>
                <span class="absolute right-2 top-2 hidden rounded-full bg-brand-700 px-2 py-0.5 text-xs text-white peer-checked:inline">{{ __('builder.selected') }}</span>
            </label>
        @endforeach
    </div>
    <p data-error-for="template_id" class="mt-2 text-sm text-red-600" @unless ($errors->has('template_id')) hidden @endunless>{{ $errors->first('template_id') }}</p>
</fieldset>
