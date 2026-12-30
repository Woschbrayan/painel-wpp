<x-app-layout :title="__('WhatsApp API unavailable')">
    <div class="panel">
        <x-empty-state icon="circle-alert" :title="__('We could not load this page')">
            <p>{{ $message }}</p>
            <a class="btn btn-secondary mt-4" href="{{ url()->full() }}"><x-icon name="refresh-cw" /> {{ __('Try again') }}</a>
        </x-empty-state>
    </div>
</x-app-layout>
