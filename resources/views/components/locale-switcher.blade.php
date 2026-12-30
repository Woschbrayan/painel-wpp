<form method="POST" action="{{ route('locale.update') }}" {{ $attributes->class(['flex gap-1']) }} aria-label="{{ __('Language') }}">
    @csrf
    @method('PUT')
    @foreach (['pt_BR' => ['PT', 'Português'], 'en' => ['EN', 'English']] as $locale => [$short, $name])
        <button type="submit" name="locale" value="{{ $locale }}" lang="{{ str_replace('_', '-', $locale) }}" aria-label="{{ $name }}"
            @if (app()->isLocale($locale)) aria-pressed="true" @else aria-pressed="false" @endif
            @class(['min-h-11 min-w-11 rounded-lg px-2 text-sm font-semibold', 'bg-black/10' => app()->isLocale($locale), 'opacity-80 hover:opacity-100' => ! app()->isLocale($locale)])>{{ $short }}</button>
    @endforeach
</form>
