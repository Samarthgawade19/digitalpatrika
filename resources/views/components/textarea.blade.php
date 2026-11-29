@props(['name', 'label' => null, 'hint' => null, 'value' => null, 'rows' => 4, 'useOld' => true])
@php($id = $attributes->get('id', $name))
@php($error = $useOld ? $errors->first($name) : null)
<div>
    @if ($label)
        <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
        aria-describedby="{{ $id }}-error"
        @if ($error) aria-invalid="true" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-lg border-gray-300 leading-relaxed shadow-sm focus:border-brand-500 focus:ring-brand-500 aria-[invalid=true]:border-red-400',
        ]) }}>{{ $useOld ? old($name, $value) : $value }}</textarea>
    @if ($hint)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
    <p id="{{ $id }}-error" data-error-for="{{ $name }}" class="mt-1 text-sm text-red-600" @if (! $error) hidden @endif>{{ $error }}</p>
</div>
