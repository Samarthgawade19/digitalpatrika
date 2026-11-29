{{-- Event form fields. Expects: $p (id prefix), $event (Event|null), $useOld (bool) --}}
@php($e = $event)
<div class="grid gap-4 sm:grid-cols-2">
    <x-input name="title_mr" :id="$p.'title_mr'" :label="__('content.events.title_mr')" :value="$e?->title_mr" :use-old="$useOld" required maxlength="150" lang="mr" x-ref="title_mr" />
    <x-input name="title" :id="$p.'title'" :label="__('content.events.title')" :value="$e?->title" :use-old="$useOld" maxlength="150" lang="en" x-ref="title" />
    <x-input name="event_date" :id="$p.'event_date'" type="date" :label="__('content.events.event_date')" :value="$e?->event_date?->format('Y-m-d')" :use-old="$useOld" />
    <x-input name="start_time" :id="$p.'start_time'" type="time" :label="__('content.events.start_time')" :value="$e?->start_time ? substr($e->start_time, 0, 5) : null" :use-old="$useOld" />
    <div class="sm:col-span-2">
        <x-input name="date_text_mr" :id="$p.'date_text_mr'" :label="__('content.events.date_text_mr')" :value="$e?->date_text_mr" :use-old="$useOld" :placeholder="__('content.events.date_text_placeholder')" maxlength="255" lang="mr" />
    </div>
    <x-input name="venue_name" :id="$p.'venue_name'" :label="__('content.events.venue_name')" :hint="__('content.events.venue_hint')" :value="$e?->venue_name" :use-old="$useOld" maxlength="200" />
    <x-input name="map_url" :id="$p.'map_url'" type="url" :label="__('content.events.map_url')" :value="$e?->map_url" :use-old="$useOld" maxlength="2048" placeholder="https://maps.app.goo.gl/…" inputmode="url" />
    <div class="sm:col-span-2">
        <x-textarea name="address" :id="$p.'address'" :label="__('content.events.address')" :value="$e?->address" :use-old="$useOld" rows="2" maxlength="1000" />
    </div>
    <div class="sm:col-span-2">
        <x-textarea name="description_mr" :id="$p.'description_mr'" :label="__('content.events.description_mr')" :value="$e?->description_mr" :use-old="$useOld" :placeholder="__('content.events.description_placeholder')" rows="2" maxlength="1000" lang="mr" />
    </div>
    <div class="sm:col-span-2">
        <label for="{{ $p }}icon" class="mb-1 block text-sm font-medium text-gray-700">{{ __('content.events.icon') }}</label>
        <select id="{{ $p }}icon" name="icon" x-ref="icon" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
            @foreach (config('nimantran.event_icons') as $icon)
                <option value="{{ $icon }}" @selected(($useOld ? old('icon', $e?->icon) : $e?->icon) === $icon)>{{ __('content.events.icons.'.$icon) }}</option>
            @endforeach
        </select>
    </div>
</div>
