@props(['type' => 'success'])
<div role="{{ $type === 'error' ? 'alert' : 'status' }}"
    {{ $attributes->class([
        'mb-6 flex items-start gap-3 rounded-lg border px-4 py-3 text-sm',
        'border-brand-300 bg-brand-50 text-brand-900' => $type === 'success',
        'border-red-300 bg-red-50 text-red-900' => $type === 'error',
    ]) }}>
    <x-icon :name="$type === 'error' ? 'circle-alert' : 'circle-check'" />
    <p>{{ $slot }}</p>
</div>
