@props(['name', 'label' => null, 'type' => 'text', 'hint' => null, 'bag' => 'default', 'value' => null])
@php($id = $attributes->get('id', $name))
@php($error = $errors->getBag($bag)->first($name))
<div>
    @if ($label)
        <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
        @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->except('id')->class([
            'block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-500 focus:ring-brand-500',
            'border-red-400' => $error,
        ]) }}>
    @if ($hint && ! $error)
        <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-red-600">{{ $error }}</p>
    @endif
</div>
