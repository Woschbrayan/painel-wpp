<x-app-layout :title="__('Overview')">
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('messages.create') }}"><x-icon name="send" /> {{ __('Send message') }}</a>
    </x-slot:actions>

    <dl class="panel mb-8 grid grid-cols-3 divide-x divide-stone-200">
        @foreach ([[__('Total'), $total], [__('Connected'), $connected], [__('Disconnected'), $disconnected]] as [$label, $value])
            <div class="flex flex-col-reverse px-3 py-4 sm:px-6 sm:py-5">
                <dt class="truncate text-xs text-stone-600 sm:text-sm">{{ $label }}</dt>
                <dd class="text-3xl font-bold tabular-nums">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <h2 class="mb-3 text-lg font-semibold">{{ __('Instances') }}</h2>
    <div class="panel">
        @forelse ($instances as $instance)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-100 px-4 py-4 last:border-0 sm:px-6">
                <div class="min-w-0">
                    <p class="break-words font-semibold">{{ $instance->key }}</p>
                    <p class="break-all text-sm text-stone-600">{{ $instance->userId ?? __('No linked number') }}</p>
                </div>
                <x-status-badge :connected="$instance->connected" />
            </div>
        @empty
            <x-empty-state icon="server" :title="__('No instances yet')">{{ __('An administrator can create the first one on the Instances page.') }}</x-empty-state>
        @endforelse
    </div>
</x-app-layout>
