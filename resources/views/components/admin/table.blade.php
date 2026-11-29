{{-- Responsive admin table wrapper. Slots: head (th cells), default (rows), empty (bool) --}}
@props(['empty' => false])
<div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-gray-100 text-sm">
        {{-- No uppercase/letter-spacing: headers are Marathi (tracking breaks Devanagari conjuncts). --}}
        <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500">
            <tr>{{ $head }}</tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            {{ $slot }}
        </tbody>
    </table>
    @if ($empty)
        <p class="px-5 py-10 text-center text-sm text-gray-500">{{ __('admin.common.none') }}</p>
    @endif
</div>
