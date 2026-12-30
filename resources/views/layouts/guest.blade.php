<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-ink px-4 py-10 text-stone-900 antialiased">
    <p class="mb-6 text-xl font-bold text-white">{{ config('app.name') }}</p>
    <main class="w-full max-w-md rounded-xl bg-white p-6 sm:p-8">
        <h1 class="mb-6 text-2xl font-bold tracking-tight">{{ $title }}</h1>
        @if (session('status'))
            <x-alert>{{ session('status') === 'verification-link-sent' ? __('A new verification link has been sent.') : session('status') }}</x-alert>
        @endif
        {{ $slot }}
    </main>
    <x-locale-switcher class="mt-4 text-white [&_button[aria-pressed=true]]:bg-white/20" />
</body>
</html>
