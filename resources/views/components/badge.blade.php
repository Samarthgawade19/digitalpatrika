@props(['color' => 'gray'])
@php
    $classes = match ($color) {
        'green' => 'bg-green-50 text-green-700 ring-green-600/20',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'red' => 'bg-red-50 text-red-700 ring-red-600/20',
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
        'gold' => 'bg-gold-50 text-gold-700 ring-gold-600/20',
        default => 'bg-gray-50 text-gray-600 ring-gray-500/20',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset $classes"]) }}>{{ $slot }}</span>
