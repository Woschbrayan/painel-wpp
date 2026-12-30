<x-app-layout :title="__('Labels')">
    <x-instance-filter :action="route('labels.index')" :instances="$instances" :selected="$selected" />

    <div class="panel">
        @if ($labels->isNotEmpty())
            <table class="data-table">
                <thead><tr><th scope="col">{{ __('Name') }}</th><th scope="col">ID</th></tr></thead>
                <tbody>
                    @foreach ($labels as $label)
                        <tr><td class="font-semibold">{{ $label->name ?: __('Unnamed') }}</td><td class="break-all">{{ $label->id }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <x-empty-state icon="tag" :title="$selected ? __('No labels found') : __('Select an instance')">
                {{ $selected ? __('Labels are only available on WhatsApp Business accounts.') : __('Choose an instance above to see its labels.') }}
            </x-empty-state>
        @endif
        <x-pagination :items="$labels" />
    </div>
</x-app-layout>
