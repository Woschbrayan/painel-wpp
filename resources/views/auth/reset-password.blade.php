<x-guest-layout :title="__('Choose a new password')">
    <form class="space-y-5" method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-field name="email" type="email" :label="__('Email')" :value="$request->email" required autofocus autocomplete="username" />
        <x-field name="password" type="password" :label="__('New password')" required autocomplete="new-password" />
        <x-field name="password_confirmation" type="password" :label="__('Confirm password')" required autocomplete="new-password" />
        <button class="btn btn-primary w-full" type="submit" data-loading="{{ __('Please wait…') }}">{{ __('Save password') }}</button>
    </form>
</x-guest-layout>
