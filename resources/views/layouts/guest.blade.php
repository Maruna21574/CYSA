<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-brand-50">
<head>
    <meta charset="utf-8">
    <x-favicons />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' · '.config('app.name') : config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/hero.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="app-shell h-full bg-brand-50 font-sans text-slate-900 antialiased">
    <x-toasts />

    <div class="grid min-h-full grid-cols-1 lg:grid-cols-2">
        <main class="flex min-w-0 flex-col bg-linear-to-b from-white to-brand-50 px-5 py-6 sm:px-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 self-start rounded-full py-2 pr-3 text-sm font-semibold text-slate-600 hover:text-brand-900">
                <x-icon name="chevron-right" class="size-4 rotate-180" />{{ __('Späť na úvod') }}
            </a>

            <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-8">
                <a href="{{ route('home') }}" class="rise mb-8 self-center text-brand-600">
                    <x-logo class="h-11" />
                </a>

                <div class="rise w-full rounded-3xl border border-brand-100 bg-white p-6 shadow-2xl shadow-brand-900/10 [--delay:.1s] sm:p-9">
                    {{ $slot }}
                </div>
            </div>

            <p class="text-center text-xs text-slate-500">{{ __('Vzdelávacia aplikácia kybernetickej bezpečnosti') }}</p>
        </main>

        {{-- Same moving grid and inspected e-mail as on the landing page; only where there is room for it. --}}
        <aside class="relative isolate hidden overflow-hidden bg-linear-to-br from-brand-100 via-brand-100 to-brand-200 lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:items-center lg:justify-center lg:gap-10 lg:p-12">
            <canvas data-hero-canvas class="absolute inset-0 -z-10 size-full" aria-hidden="true"></canvas>

            <p class="rise font-display max-w-md text-center text-3xl leading-tight font-bold tracking-tight text-balance text-brand-900 xl:text-4xl">
                {{ __('Spoznáte podvod skôr, než kliknete?') }}
            </p>

            <x-phishing-demo class="rise w-full max-w-md [--delay:.3s]" />
        </aside>
    </div>

    @livewireScripts
</body>
</html>
