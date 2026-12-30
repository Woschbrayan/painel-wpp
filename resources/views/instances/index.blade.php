<x-app-layout :title="__('Instances')">
    @can('manage-instances')
        <x-slot:actions>
            <div x-data @if ($errors->any()) x-init="$refs.dialog.showModal()" @endif>
                <button class="btn btn-primary" type="button" @click="$refs.dialog.showModal()"><x-icon name="plus" /> {{ __('New instance') }}</button>
                <dialog class="dialog" x-ref="dialog" aria-labelledby="new-instance-title">
                    <h2 class="mb-5 text-lg font-semibold" id="new-instance-title">{{ __('New instance') }}</h2>
                    <form class="space-y-5" method="POST" action="{{ route('instances.store') }}" x-data="{ webhook: @js((bool) old('webhook')) }">
                        @csrf
                        <x-field name="name" :label="__('Name')" :hint="__('Letters, numbers, hyphens and underscores only.')" required maxlength="64" pattern="[A-Za-z0-9_\-]+" autocomplete="off" />
                        <label class="flex min-h-11 items-center gap-2 text-sm">
                            <input class="checkbox" type="checkbox" name="webhook" value="1" x-model="webhook"> {{ __('Send events to a webhook') }}
                        </label>
                        <fieldset x-show="webhook" x-cloak :disabled="!webhook">
                            <x-field name="webhook_url" type="url" :label="__('Webhook URL')" placeholder="https://" required />
                        </fieldset>
                        <div class="flex flex-wrap justify-end gap-3">
                            <button class="btn btn-secondary" type="button" @click="$refs.dialog.close()">{{ __('Cancel') }}</button>
                            <button class="btn btn-primary" type="submit" data-loading="{{ __('Please wait…') }}">{{ __('Create') }}</button>
                        </div>
                    </form>
                </dialog>
            </div>
        </x-slot:actions>
    @endcan

    <div class="panel">
        @forelse ($instances as $instance)
            <section class="flex flex-col gap-4 border-b border-stone-100 px-4 py-5 last:border-0 sm:px-6 lg:flex-row lg:items-center lg:justify-between" aria-labelledby="instance-{{ $loop->index }}">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="break-words font-semibold" id="instance-{{ $loop->index }}">{{ $instance->key }}</h2>
                        <x-status-badge :connected="$instance->connected" />
                    </div>
                    <p class="mt-1 break-all text-sm text-stone-600">{{ $instance->userId ?? __('No linked number') }}</p>
                </div>
                @can('manage-instances')
                    <div class="flex flex-wrap gap-2">
                        @if ($instance->connected)
                            <x-confirm-dialog :id="'logout-'.$loop->index" :action="route('instances.logout', $instance->key)"
                                :trigger="__('Disconnect')" :title="__('Disconnect :name?', ['name' => $instance->key])" :confirm="__('Disconnect')">
                                {{ __('You will need to scan a new QR code to use this instance again.') }}
                            </x-confirm-dialog>
                        @else
                            <form method="POST" action="{{ route('instances.connect', $instance->key) }}">
                                @csrf
                                <button class="btn btn-secondary" type="submit" data-loading="{{ __('Connecting…') }}"><x-icon name="qr-code" /> {{ __('Connect') }}</button>
                            </form>
                        @endif
                        <x-confirm-dialog :id="'delete-'.$loop->index" :action="route('instances.destroy', $instance->key)" method="DELETE"
                            :trigger="__('Delete')" :title="__('Delete :name?', ['name' => $instance->key])" :confirm="__('Delete')">
                            {{ __('The instance will be removed from the WhatsApp API. This cannot be undone.') }}
                        </x-confirm-dialog>
                    </div>
                @endcan
            </section>
        @empty
            <x-empty-state icon="server" :title="__('No instances yet')">{{ __('Each instance is one WhatsApp number connected to this dashboard.') }}</x-empty-state>
        @endforelse
    </div>
</x-app-layout>
