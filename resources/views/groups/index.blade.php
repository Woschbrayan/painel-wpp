<x-app-layout :title="__('Groups')">
    <x-instance-filter :action="route('groups.index')" :instances="$instances" :selected="$selected" />

    <div class="panel">
        @forelse ($groups as $group)
            <div class="flex flex-col gap-3 border-b border-stone-100 px-4 py-4 last:border-0 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div class="min-w-0">
                    <p class="truncate font-semibold">{{ $group->name ?: __('Unnamed') }}</p>
                    <p class="break-all text-sm text-stone-600">{{ $group->id }}</p>
                </div>
                <a class="btn btn-secondary shrink-0" href="{{ route('messages.create', ['instance' => $selected->key, 'number' => $group->id]) }}">{{ __('Send message') }}</a>
            </div>
        @empty
            <x-empty-state icon="message-circle" :title="$selected ? __('No groups found') : __('Select an instance')">
                {{ $selected ? __('This instance does not take part in any group.') : __('Choose an instance above to see its groups.') }}
            </x-empty-state>
        @endforelse
        <x-pagination :items="$groups" />
    </div>
</x-app-layout>
