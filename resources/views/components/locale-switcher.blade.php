@php($current = app()->getLocale())
<form method="POST" action="{{ route('locale.update') }}" {{ $attributes->merge(['class' => 'inline-flex rounded-full border border-gray-200 bg-white p-0.5 text-xs']) }}>
    @csrf
    @foreach (['mr' => 'मराठी', 'en' => 'English'] as $code => $label)
        <button type="submit" name="locale" value="{{ $code }}" lang="{{ $code }}"
            @class([
                'rounded-full px-2.5 py-1 font-medium transition',
                'bg-brand-700 text-white' => $current === $code,
                'text-gray-600 hover:text-brand-700' => $current !== $code,
            ])
            @if ($current === $code) aria-current="true" @endif>
            {{ $label }}
        </button>
    @endforeach
</form>
