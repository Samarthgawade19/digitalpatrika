@props(['name', 'label' => null, 'type' => 'text', 'hint' => null, 'bag' => 'default', 'value' => null, 'useOld' => true])
@php($id = $attributes->get('id', $name))
@php($error = $useOld ? $errors->getBag($bag)->first($name) : null)
<div>
    @if ($label)
        <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @if ($type !== 'password') value="{{ $useOld ? old($name, $value) : $value }}" @endif
        aria-describedby="{{ $id }}-error"
        @if ($error) aria-invalid="true" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 aria-[invalid=true]:border-red-400',
        ]) }}>
    @if ($hint)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
    {{-- Always present so client-side autosave can show server validation errors here. --}}
    <p id="{{ $id }}-error" data-error-for="{{ $name }}" class="mt-1 text-sm text-red-600" @if (! $error) hidden @endif>{{ $error }}</p>
</div>
