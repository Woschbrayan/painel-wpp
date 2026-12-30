<x-app-layout :title="__('Contacts')">
    <x-instance-filter :action="route('contacts.index')" :instances="$instances" :selected="$selected" />

    <div class="panel">
        @forelse ($contacts as $contact)
            <div class="flex flex-col gap-3 border-b border-stone-100 px-4 py-4 last:border-0 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div class="min-w-0">
                    <p class="truncate font-semibold">{{ $contact->name ?: __('Unnamed') }}</p>
                    <p class="truncate text-sm text-stone-700">{{ $contact->lastMessage ?: __('No text message') }}</p>
                    <p class="break-all text-sm text-stone-600">{{ $contact->id }}@if ($contact->date) · {{ $contact->date }}@endif</p>
                </div>
                <a class="btn btn-secondary shrink-0" href="{{ route('messages.create', ['instance' => $selected->key, 'number' => $contact->id]) }}">{{ __('Send message') }}</a>
            </div>
        @empty
            <x-empty-state icon="users" :title="$selected ? __('No contacts found') : __('Select an instance')">
                {{ $selected ? __('Contacts appear here after the instance exchanges messages.') : __('Choose an instance above to see its contacts.') }}
            </x-empty-state>
        @endforelse
        <x-pagination :items="$contacts" />
    </div>
</x-app-layout>
