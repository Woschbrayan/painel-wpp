<x-guest-layout :title="__('Confirm your password')">
    <p class="mb-5 text-sm text-stone-600">{{ __('This is a protected area. Confirm your password to continue.') }}</p>
    <form class="space-y-5" method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <x-field name="password" type="password" :label="__('Password')" required autocomplete="current-password" />
        <button class="btn btn-primary w-full" type="submit">{{ __('Confirm') }}</button>
    </form>
</x-guest-layout>
