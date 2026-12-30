@props(['connected'])
<span @class([
    'inline-flex items-center gap-2 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold',
    'bg-brand-100 text-brand-900' => $connected,
    'bg-stone-200 text-stone-700' => ! $connected,
])>
    <span @class(['h-2 w-2 rounded-full', 'bg-brand-600' => $connected, 'bg-stone-500' => ! $connected]) aria-hidden="true"></span>
    {{ $connected ? __('Connected') : __('Disconnected') }}
</span>
