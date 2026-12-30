<x-app-layout :title="__('Send message')">
    <form class="panel max-w-2xl space-y-5 p-4 sm:p-6" method="POST" action="{{ route('messages.store') }}" enctype="multipart/form-data"
        x-data="{ type: @js(old('type', 'text')), get media() { return ['image', 'video', 'audio', 'doc'].includes(this.type) } }">
        @csrf
        <div>
            <label class="label" for="instance">{{ __('Instance') }}</label>
            <select class="input" id="instance" name="instance" required @error('instance') aria-invalid="true" aria-describedby="instance-error" @enderror>
                <option value="">{{ __('Select an instance') }}</option>
                @foreach ($instances as $instance)
                    <option value="{{ $instance->key }}" @selected(old('instance', request('instance')) === $instance->key) @disabled(! $instance->connected)>
                        {{ $instance->key }}{{ $instance->connected ? '' : ' ('.__('Disconnected').')' }}
                    </option>
                @endforeach
            </select>
            <x-field-error id="instance" :message="$errors->first('instance')" />
        </div>

        <x-field name="number" :label="__('Recipient')" :value="is_string(request('number')) ? request('number') : null" :hint="__('Country code, area code and number, or a group ID.')" placeholder="5541999990000" required autocomplete="off" />

        <div>
            <label class="label" for="type">{{ __('Type') }}</label>
            <select class="input" id="type" name="type" x-model="type" required @error('type') aria-invalid="true" aria-describedby="type-error" @enderror>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                @endforeach
            </select>
            <x-field-error id="type" :message="$errors->first('type')" />
        </div>

        <fieldset x-show="type === 'text'" :disabled="type !== 'text'">
            <label class="label" for="message">{{ __('Message') }}</label>
            <textarea class="input" id="message" name="message" rows="5" maxlength="4096" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
            <x-field-error id="message" :message="$errors->first('message')" />
        </fieldset>

        <fieldset class="space-y-5" x-show="media" x-cloak :disabled="!media">
            <x-field name="file" type="file" :label="__('File')" :hint="__('Up to :size MB.', ['size' => intdiv(config('whatsapp.max_upload_kb'), 1024)])" required />
            <x-field name="caption" :label="__('Caption (optional)')" maxlength="1024" />
            <label class="flex min-h-11 items-center gap-2 text-sm">
                <input class="checkbox" type="checkbox" name="view_once" value="1" @checked(old('view_once'))> {{ __('View once') }}
            </label>
        </fieldset>

        <fieldset class="space-y-5" x-show="type === 'presence'" x-cloak :disabled="type !== 'presence'">
            <div>
                <label class="label" for="status">{{ __('Presence') }}</label>
                <select class="input" id="status" name="status">
                    @foreach (['available' => __('Online'), 'composing' => __('Typing'), 'recording' => __('Recording'), 'unavailable' => __('Offline')] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-field-error id="status" :message="$errors->first('status')" />
            </div>
            <x-field name="delay" type="number" :label="__('Delay (ms)')" value="0" min="0" max="60000" />
        </fieldset>

        <button class="btn btn-primary w-full sm:w-auto" type="submit" data-loading="{{ __('Sending…') }}"><x-icon name="send" /> {{ __('Send') }}</button>
    </form>
</x-app-layout>
