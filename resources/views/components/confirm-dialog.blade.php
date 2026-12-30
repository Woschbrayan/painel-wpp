@props(['id', 'action', 'method' => 'POST', 'trigger', 'title', 'confirm'])
<div x-data>
    <button class="btn btn-danger" type="button" @click="$refs.dialog.showModal()">{{ $trigger }}</button>
    <dialog class="dialog whitespace-normal text-left" x-ref="dialog" aria-labelledby="{{ $id }}-title">
        <h2 class="text-lg font-semibold" id="{{ $id }}-title">{{ $title }}</h2>
        <p class="mt-2 text-sm text-stone-600">{{ $slot }}</p>
        <form class="mt-6 flex flex-wrap justify-end gap-3" method="POST" action="{{ $action }}">
            @csrf
            @method($method)
            <button class="btn btn-secondary" type="button" @click="$refs.dialog.close()">{{ __('Cancel') }}</button>
            <button class="btn btn-danger-solid" type="submit" data-loading="{{ __('Please wait…') }}">{{ $confirm }}</button>
        </form>
    </dialog>
</div>
