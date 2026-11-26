@props(['variant' => 'primary', 'href' => null])
@php
    $classes = match ($variant) {
        'secondary' => 'bg-white text-gray-800 border border-gray-300 hover:bg-gray-50',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'gold' => 'bg-gold-500 text-brand-900 hover:bg-gold-300',
        default => 'bg-brand-700 text-white hover:bg-brand-800',
    };
    $classes = 'inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold shadow-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 disabled:opacity-60 '.$classes;
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => $classes]) }}>{{ $slot }}</button>
@endif
