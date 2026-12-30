@props(['icon', 'title'])
<div class="flex flex-col items-center px-6 py-14 text-center">
    <x-icon :name="$icon" class="mb-3 h-8 w-8 text-stone-400" />
    <p class="font-semibold text-stone-900">{{ $title }}</p>
    <div class="mt-1 max-w-md text-sm text-stone-600">{{ $slot }}</div>
</div>
