<x-layouts.auth :title="__('app.auth.confirm_title')" :subtitle="__('app.auth.confirm_subtitle')">
    <form method="POST" action="{{ route('password.confirm.store') }}" class="space-y-4">
        @csrf
        <x-input name="password" type="password" :label="__('app.auth.password')" required autofocus autocomplete="current-password" />
        <x-button class="w-full">{{ __('app.auth.confirm_button') }}</x-button>
    </form>
</x-layouts.auth>
