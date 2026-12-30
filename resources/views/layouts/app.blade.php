<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-900 antialiased" x-data="{ menu: false }" @keydown.escape.window="if (menu) { menu = false; $refs.open.focus() }">
    <a class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-3" href="#content">{{ __('Skip to content') }}</a>

    <header class="sticky top-0 z-20 flex items-center gap-2 bg-ink px-2 py-1 text-white lg:hidden">
        <button class="flex h-11 w-11 items-center justify-center rounded-lg" type="button" aria-controls="sidebar"
            :aria-expanded="menu" @click="menu = true; $nextTick(() => $refs.close.focus())" x-ref="open">
            <x-icon name="menu" />
            <span class="sr-only">{{ __('Open menu') }}</span>
        </button>
        <span class="font-semibold">{{ config('app.name') }}</span>
    </header>

    <div class="fixed inset-0 z-30 bg-black/50 lg:hidden" x-show="menu" x-cloak @click="menu = false"></div>

    <aside id="sidebar" class="invisible fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto bg-ink text-white transition-transform lg:visible lg:translate-x-0"
        :class="menu && '!visible !translate-x-0'">
        <div class="flex items-center justify-between px-5 py-5">
            <a class="text-lg font-bold" href="{{ route('dashboard') }}">{{ config('app.name') }}</a>
            <button class="flex h-11 w-11 items-center justify-center rounded-lg lg:hidden" type="button" x-ref="close" @click="menu = false; $refs.open.focus()">
                <x-icon name="x" />
                <span class="sr-only">{{ __('Close menu') }}</span>
            </button>
        </div>

        <nav class="flex-1 space-y-1 px-3" aria-label="{{ __('Main menu') }}">
            @php
                $links = [
                    ['dashboard', 'dashboard', 'layout-dashboard', __('Overview')],
                    ['instances.index', 'instances.*', 'server', __('Instances')],
                    ['messages.create', 'messages.*', 'send', __('Send message')],
                    ['contacts.index', 'contacts.*', 'users', __('Contacts')],
                    ['groups.index', 'groups.*', 'message-circle', __('Groups')],
                    ['labels.index', 'labels.*', 'tag', __('Labels')],
                    ['whatsapp-profile.show', 'whatsapp-profile.*', 'smartphone', __('WhatsApp profile')],
                ];

                if (auth()->user()->can('manage-users')) {
                    $links[] = ['users.index', 'users.*', 'users-round', __('Users')];
                }
            @endphp
            @foreach ($links as [$route, $pattern, $icon, $label])
                <a class="nav-link" href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                    <x-icon :name="$icon" /> {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="space-y-1 border-t border-white/15 p-3">
            <a class="nav-link" href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif>
                <x-icon name="circle-user" /> <span class="truncate">{{ auth()->user()->name }}</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="nav-link w-full" type="submit"><x-icon name="log-out" /> {{ __('Log out') }}</button>
            </form>
            <x-locale-switcher class="px-1 [&_button[aria-pressed=true]]:bg-white/20" />
        </div>
    </aside>

    <div class="lg:pl-64">
        @if (config('whatsapp.driver') === 'demo')
            <p class="border-b border-amber-300 bg-amber-100 px-4 py-2 text-center text-sm text-amber-950">
                {{ __('Demo mode: all data is fictional and no message is sent.') }}
            </p>
        @endif

        <main class="mx-auto max-w-6xl px-4 py-6 sm:px-8 sm:py-10" id="content">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <h1 class="break-words text-2xl font-bold tracking-tight">{{ $title }}</h1>
                {{ $actions ?? '' }}
            </div>

            @if (session('success'))
                <x-alert>{{ session('success') }}</x-alert>
            @endif
            @if (session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
