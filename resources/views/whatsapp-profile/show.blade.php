<x-app-layout :title="__('WhatsApp profile')">
    <x-instance-filter :action="route('whatsapp-profile.show')" :instances="$instances" :selected="$selected" />

    <div class="panel">
        @if ($profile)
            <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center">
                @if ($profile->picture && \Illuminate\Support\Str::isUrl($profile->picture, ['https']))
                    <img class="h-20 w-20 rounded-full object-cover" src="{{ $profile->picture }}" alt="" referrerpolicy="no-referrer">
                @else
                    <span class="flex h-20 w-20 items-center justify-center rounded-full bg-stone-100 text-stone-500"><x-icon name="circle-user" class="h-10 w-10" /></span>
                @endif
                <div class="min-w-0">
                    <h2 class="break-words text-lg font-semibold">{{ $profile->name ?: $selected->key }}</h2>
                    <p class="mb-2 break-all text-sm text-stone-600">{{ $profile->id ?: __('No linked number') }}</p>
                    <x-status-badge :connected="$profile->connected" />
                </div>
            </div>
        @else
            <x-empty-state icon="smartphone" :title="$selected ? __('Profile not available') : __('Select an instance')">
                {{ $selected ? __('Connect the instance and try again.') : __('Choose an instance above to see its profile.') }}
            </x-empty-state>
        @endif
    </div>
</x-app-layout>
