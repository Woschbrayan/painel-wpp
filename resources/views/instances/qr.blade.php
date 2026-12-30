<x-app-layout :title="__('Connect :name', ['name' => $instanceKey])">
    <x-slot:actions>
        <a class="btn btn-secondary" href="{{ route('instances.index') }}">{{ __('Back to instances') }}</a>
    </x-slot:actions>

    <div class="panel grid items-center gap-8 p-6 sm:p-8 md:grid-cols-2">
        @if ($qrCode)
            <img class="mx-auto w-full max-w-xs rounded-lg border border-stone-200" src="{{ $qrCode }}" alt="{{ __('QR code to connect :name', ['name' => $instanceKey]) }}">
            <div>
                @if (config('whatsapp.driver') === 'demo')
                    <p>{{ __('In demo mode the instance connects by itself. With the real API, a scannable code appears here.') }}</p>
                @else
                    <ol class="list-decimal space-y-3 pl-5">
                        <li>{{ __('Open WhatsApp on your phone.') }}</li>
                        <li>{{ __('Go to Linked devices and tap Link a device.') }}</li>
                        <li>{{ __('Point the camera at this code.') }}</li>
                    </ol>
                @endif
                <a class="btn btn-secondary mt-6" href="{{ route('instances.qr', $instanceKey) }}"><x-icon name="refresh-cw" /> {{ __('Refresh code') }}</a>
            </div>
        @else
            <div class="md:col-span-2">
                <x-empty-state icon="qr-code" :title="__('No QR code available')">
                    <p>{{ __('The instance may already be connected, or the code is still being generated.') }}</p>
                    <a class="btn btn-secondary mt-4" href="{{ route('instances.qr', $instanceKey) }}">{{ __('Try again') }}</a>
                </x-empty-state>
            </div>
        @endif
    </div>
</x-app-layout>
