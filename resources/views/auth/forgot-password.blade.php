<x-guest-layout :title="__('Reset password')">
    <p class="mb-5 text-sm text-stone-600">{{ __('Enter your email and we will send you a link to choose a new password.') }}</p>
    <form class="space-y-5" method="POST" action="{{ route('password.email') }}">
        @csrf
        <x-field name="email" type="email" :label="__('Email')" required autofocus autocomplete="username" />
        <button class="btn btn-primary w-full" type="submit" data-loading="{{ __('Please wait…') }}">{{ __('Send link') }}</button>
    </form>
    <a class="mt-5 inline-block text-sm font-medium text-brand-800 underline" href="{{ route('login') }}">{{ __('Back to sign in') }}</a>
</x-guest-layout>
