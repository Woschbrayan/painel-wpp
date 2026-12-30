<x-app-layout :title="__('Users')">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('users.create') }}"><x-icon name="plus" /> {{ __('New user') }}</a>
    </x-slot:actions>

    <div class="panel">
        @foreach ($users as $user)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-100 px-4 py-4 last:border-0 sm:px-6">
                <div class="min-w-0">
                    <p class="break-words font-semibold">{{ $user->name }}</p>
                    <p class="break-all text-sm text-stone-600">{{ $user->email }} · {{ $user->is_admin ? __('Administrator') : __('Operator') }}</p>
                </div>
                <a class="btn btn-secondary" href="{{ route('users.edit', $user) }}" aria-label="{{ __('Edit :name', ['name' => $user->name]) }}">{{ __('Edit') }}</a>
            </div>
        @endforeach
        <x-pagination :items="$users" />
    </div>
</x-app-layout>
