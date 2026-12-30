@props(['action', 'instances', 'selected' => null])
<form method="GET" action="{{ $action }}" class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end">
    <div class="sm:w-80">
        <label class="label" for="instance">{{ __('Instance') }}</label>
        <select class="input" id="instance" name="instance" required>
            <option value="">{{ __('Select an instance') }}</option>
            @foreach ($instances as $instance)
                <option value="{{ $instance->key }}" @selected($selected?->key === $instance->key)>
                    {{ $instance->key }}{{ $instance->connected ? '' : ' ('.__('Disconnected').')' }}
                </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-secondary" type="submit" data-loading="{{ __('Loading…') }}">{{ __('Show') }}</button>
</form>
