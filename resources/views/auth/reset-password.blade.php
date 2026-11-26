<x-layouts.auth :title="__('app.auth.reset_title')">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-input name="email" type="email" :label="__('app.auth.email')" :value="$request->email" required autocomplete="username" />
        <x-input name="password" type="password" :label="__('app.auth.password')" required autofocus autocomplete="new-password" />
        <x-input name="password_confirmation" type="password" :label="__('app.auth.password_confirmation')" required autocomplete="new-password" />
        <x-button class="w-full">{{ __('app.auth.reset_button') }}</x-button>
    </form>
</x-layouts.auth>
