@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'bag' => 'default', 'id' => null])
@php
    $id ??= $name;
    $error = $errors->getBag($bag)->first($name);
    $describedBy = trim(($hint ? "{$id}-hint " : '').($error ? "{$id}-error" : ''));
@endphp
<div>
    <label class="label" for="{{ $id }}">{{ $label }}</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
        @unless (in_array($type, ['password', 'file'])) value="{{ old($name, $value) }}" @endunless
        @if ($error) aria-invalid="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->class(['input', 'border border-stone-300 p-2' => $type === 'file']) }}>
    @if ($hint)
        <p class="hint" id="{{ $id }}-hint">{{ $hint }}</p>
    @endif
    <x-field-error :id="$id" :message="$error" />
</div>
