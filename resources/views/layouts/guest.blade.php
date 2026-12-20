<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-brand-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' · '.config('app.name') : config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="app-shell h-full bg-linear-to-b from-brand-100 via-brand-50 to-white font-sans text-slate-900 antialiased">
    <x-toasts />

    <main class="flex min-h-full flex-col items-center justify-center px-4 py-12">
        <a href="{{ route('home') }}" class="mb-8 text-brand-600">
            <x-logo class="h-10" />
        </a>

        <div class="w-full max-w-md overflow-hidden rounded-3xl border-t-4 border-rose-600 bg-white p-6 shadow-2xl shadow-brand-900/15 sm:p-9">
            {{ $slot }}
        </div>

        <p class="mt-8 text-center text-xs text-slate-500">{{ __('Vzdelávacia aplikácia kybernetickej bezpečnosti') }}</p>
    </main>

    @livewireScripts
</body>
</html>
