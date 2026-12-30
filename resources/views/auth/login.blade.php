<x-guest-layout :title="__('Sign in')">
    @if (config('whatsapp.driver') === 'demo')
        <div class="mb-6 rounded-lg border border-amber-300 bg-amber-50 p-4 text-sm text-amber-950">
            <p class="font-semibold">{{ __('Demo accounts') }}</p>
            <p class="mt-1">admin@example.com · operator@example.com</p>
            <p>{{ __('Password') }}: password</p>
        </div>
    @endif

    <form class="space-y-5" method="POST" action="{{ route('login') }}">
        @csrf
        <x-field name="email" type="email" :label="__('Email')" required autofocus autocomplete="username" />
        <x-field name="password" type="password" :label="__('Password')" required autocomplete="current-password" />
        <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
            <label class="flex min-h-11 items-center gap-2">
                <input class="checkbox" type="checkbox" name="remember"> {{ __('Remember me') }}
            </label>
            <a class="font-medium text-brand-800 underline" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
        </div>
        <button class="btn btn-primary w-full" type="submit" data-loading="{{ __('Please wait…') }}">{{ __('Sign in') }}</button>
    </form>
</x-guest-layout>
