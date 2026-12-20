@php
    $user = auth()->user();
    $navigation = \App\Support\Navigation::for($user);
    $impersonation = app(\App\Services\Users\Impersonation::class);
    $realUser = $impersonation->isActive() ? $impersonation->realUser() : $user;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-brand-50">
<head>
    <meta charset="utf-8">
    <x-favicons />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' · '.config('app.name') : config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="app-shell h-full font-sans text-slate-900 antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <a href="#main" class="sr-only z-50 rounded bg-white px-4 py-2 focus:not-sr-only focus:fixed focus:top-2 focus:left-2">{{ __('Preskočiť na obsah') }}</a>

    <x-toasts />

    {{-- Mobile backdrop --}}
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-brand-950/60 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false" x-cloak></div>

    {{-- Sidebar --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-linear-to-b from-brand-900 to-brand-600 text-white shadow-2xl shadow-brand-900/20 transition-transform lg:translate-x-0"
        :class="{ 'translate-x-0': sidebarOpen }"
        aria-label="{{ __('Hlavné menu') }}"
    >
        <div class="flex h-20 items-center justify-between border-b border-white/10 px-6">
            <a href="{{ route('dashboard') }}" class="text-white">
                <x-logo class="h-7" />
            </a>
            <button type="button" class="rounded-lg p-1 text-brand-200 hover:text-white lg:hidden" @click="sidebarOpen = false">
                <span class="sr-only">{{ __('Zavrieť menu') }}</span>
                <x-icon name="x" />
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-5">
            <ul class="flex flex-col gap-1.5">
                @foreach ($navigation as $item)
                    @php $active = request()->routeIs($item['active']); @endphp
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($active) aria-current="page" @endif
                            @class([
                                'group relative flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition',
                                'bg-white text-brand-900 shadow-lg shadow-brand-950/30' => $active,
                                'text-brand-100 hover:bg-white/10 hover:text-white' => ! $active,
                            ])
                        >
                            <x-icon :name="$item['icon']" @class(['size-5', 'text-rose-600' => $active, 'text-brand-300 group-hover:text-white' => ! $active]) />
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        @if ($user->organization)
            <div class="m-3 rounded-2xl bg-white/10 px-4 py-3 text-xs text-brand-200">
                <span class="block text-sm font-bold text-white">{{ $user->organization->name }}</span>
                {{ $user->role->label() }}
            </div>
        @endif
    </aside>

    <div class="flex min-h-full flex-col lg:pl-64">
        {{-- Top navigation --}}
        <header class="sticky top-0 z-20 flex h-20 items-center gap-4 bg-white/90 px-4 shadow-md shadow-brand-900/5 backdrop-blur sm:px-6 lg:px-8">
            <button type="button" class="rounded p-1 text-slate-600 hover:text-slate-900 lg:hidden" @click="sidebarOpen = true" :aria-expanded="sidebarOpen">
                <span class="sr-only">{{ __('Otvoriť menu') }}</span>
                <x-icon name="menu" class="size-6" />
            </button>

            <form method="GET" action="{{ route('search') }}" class="flex-1" role="search">
                <label for="global-search" class="sr-only">{{ __('Hľadať v aplikácii') }}</label>
                <input id="global-search" name="q" type="search" maxlength="100" placeholder="{{ __('Hľadať…') }}" value="{{ request()->routeIs('search') ? request('q') : '' }}"
                       class="block w-full max-w-md rounded-full border border-brand-100 bg-brand-50 px-4 py-2.5 text-sm text-ellipsis placeholder:text-slate-400 sm:px-5 focus:border-brand-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-600/30">
            </form>

            <livewire:notification-bell />

            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button
                    type="button"
                    class="flex items-center gap-2 rounded-lg p-1 text-left hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-brand-600"
                    @click="open = ! open"
                    :aria-expanded="open"
                    aria-haspopup="true"
                >
                    <span class="flex size-10 items-center justify-center rounded-full bg-rose-600 text-sm font-bold text-white" aria-hidden="true">{{ $user->initials() }}</span>
                    <span class="hidden text-sm sm:block">
                        <span class="block font-medium text-slate-900">{{ $user->name }}</span>
                        <span class="block text-xs text-slate-500">{{ $user->role->label() }}</span>
                    </span>
                    <x-icon name="chevron-down" class="size-4 text-slate-500" />
                </button>

                <div
                    x-show="open"
                    x-transition.origin.top.right
                    x-cloak
                    class="absolute right-0 mt-2 w-60 overflow-hidden rounded-2xl border border-brand-100 bg-white py-1 shadow-2xl shadow-brand-900/15"
                >
                    <div class="border-b border-slate-100 px-4 py-2 text-sm">
                        <span class="block font-medium text-slate-900">{{ $user->name }}</span>
                        <span class="block truncate text-slate-500">{{ $user->email }}</span>
                    </div>
                    @if ($realUser && ! $user->isDemo() && $impersonation->canSwitch($realUser))
                        <a href="{{ route('impersonation.index') }}" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <x-icon name="switch" class="size-4" />
                            {{ __('Prepnúť účet') }}
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <x-icon name="adjustments" class="size-4" />
                        {{ __('Môj profil') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-slate-700 hover:bg-slate-50 focus-visible:bg-slate-50 focus-visible:outline-none">
                            <x-icon name="logout" class="size-4" />
                            {{ __('Odhlásiť sa') }}
                        </button>
                    </form>
                </div>
            </div>
        </header>

        @if ($user->isDemo())
            <x-demo-bar :user="$user" />
        @endif

        @if ($impersonation->isActive())
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 bg-amber-100 px-4 py-2 text-sm text-amber-950 sm:px-6 lg:px-8" role="status">
                <span class="flex items-start gap-2">
                    <x-icon name="switch" class="mt-0.5 size-4 shrink-0" />
                    <span>{!! __('Prezeráte aplikáciu ako <strong>:name</strong> (:role).', ['name' => e($user->name), 'role' => e($user->role->label($user->organization))]) !!}</span>
                </span>
                <form method="POST" action="{{ route('impersonation.stop') }}" class="ml-auto">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs font-semibold text-slate-900 shadow-xs hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                        {{ __('Vrátiť sa na môj účet') }}@if ($realUser) ({{ $realUser->name }})@endif
                    </button>
                </form>
            </div>
        @endif

        <x-system-banner />

        <main id="main" class="flex-1 px-4 py-7 sm:px-6 lg:px-8 lg:py-9">
            <div class="mx-auto max-w-7xl">
                {{ $slot }}
            </div>
        </main>
    </div>

    @livewireScripts
</body>
</html>
