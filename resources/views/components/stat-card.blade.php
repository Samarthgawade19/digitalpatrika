@props(['label', 'value', 'tone' => 'brand'])
<div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
    <p class="text-sm text-gray-500">{{ $label }}</p>
    <p @class([
        'mt-1 text-2xl font-bold sm:text-3xl',
        'text-brand-700' => $tone === 'brand',
        'text-green-700' => $tone === 'green',
        'text-gold-700' => $tone === 'gold',
        'text-gray-800' => $tone === 'gray',
    ])>{{ $value }}</p>
</div>
