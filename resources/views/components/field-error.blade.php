@props(['id', 'message' => null])
@if ($message)
    <p class="mt-1 text-sm font-medium text-red-700" id="{{ $id }}-error">{{ $message }}</p>
@endif
