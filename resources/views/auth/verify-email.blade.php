<x-guest-layout :title="__('Verify your email')">
    <p class="mb-5 text-sm text-stone-600">{{ __('Open the link we sent to your email. If it did not arrive, request another one.') }}</p>
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn btn-primary w-full" type="submit">{{ __('Send another link') }}</button>
    </form>
    <form class="mt-3" method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-secondary w-full" type="submit">{{ __('Log out') }}</button>
    </form>
</x-guest-layout>
