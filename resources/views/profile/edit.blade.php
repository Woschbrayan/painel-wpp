<x-app-layout :title="__('My account')">
    @if (session('status') === 'profile-updated' || session('status') === 'password-updated')
        <x-alert>{{ __('Saved.') }}</x-alert>
    @endif

    <div class="max-w-2xl space-y-6">
        <section class="panel p-4 sm:p-6">
            <h2 class="mb-5 text-lg font-semibold">{{ __('Profile information') }}</h2>
            <form class="space-y-5" method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <x-field name="name" :label="__('Name')" :value="$user->name" required autocomplete="name" />
                <x-field name="email" type="email" :label="__('Email')" :value="$user->email" required autocomplete="username" />
                <button class="btn btn-primary" type="submit" data-loading="{{ __('Please wait…') }}">{{ __('Save') }}</button>
            </form>
        </section>

        <section class="panel p-4 sm:p-6">
            <h2 class="mb-5 text-lg font-semibold">{{ __('Change password') }}</h2>
            <form class="space-y-5" method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')
                <x-field name="current_password" type="password" :label="__('Current password')" bag="updatePassword" required autocomplete="current-password" />
                <x-field name="password" id="new_password" type="password" :label="__('New password')" bag="updatePassword" required autocomplete="new-password" />
                <x-field name="password_confirmation" type="password" :label="__('Confirm password')" bag="updatePassword" required autocomplete="new-password" />
                <button class="btn btn-primary" type="submit" data-loading="{{ __('Please wait…') }}">{{ __('Save password') }}</button>
            </form>
        </section>

        <section class="panel p-4 sm:p-6">
            <h2 class="text-lg font-semibold">{{ __('Delete account') }}</h2>
            <p class="mb-5 mt-1 text-sm text-stone-600">{{ __('Your account will be permanently deleted. This cannot be undone.') }}</p>
            <form class="space-y-5" method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <x-field name="password" id="delete_password" type="password" :label="__('Type your password to confirm')" bag="userDeletion" required autocomplete="current-password" />
                <button class="btn btn-danger" type="submit" data-loading="{{ __('Please wait…') }}">{{ __('Delete account') }}</button>
            </form>
        </section>
    </div>
</x-app-layout>
