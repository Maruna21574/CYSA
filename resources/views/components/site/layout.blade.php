@props(['title', 'description'])

@php
    $nav = [
        'site.services' => 'Služby', 'site.about' => 'O nás', 'site.courses' => 'Kurzy',
        'site.how' => 'Ako to funguje', 'site.contact' => 'Kontakt', 'certificates.verify' => 'Overiť certifikát',
    ];
    $topics = \App\Support\SiteContent::topics();
    $isCurrent = fn (string $route): bool => request()->routeIs($route)
        || ($route === 'site.courses' && request()->routeIs('site.topic'))
        || ($route === 'site.services' && request()->routeIs('site.service'));

    // Pages listed under a menu item: [address, name, note].
    $children = [
        'site.services' => array_map(fn (array $service): array => [route('site.service', \App\Support\SiteContent::slug($service[1])), $service[1], $service[2]], \App\Support\SiteContent::services()),
        'site.courses' => array_map(fn (array $topic): array => [route('site.topic', \App\Support\SiteContent::slug($topic[1])), $topic[1], null], $topics),
    ];
@endphp
<!DOCTYPE html>
<html lang="sk" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <x-favicons />
    @stack('head')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:locale" content="sk_SK">
    <meta property="og:image" content="{{ asset('og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#dce4f0">
    <title>{{ $title }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/hero.js'])
    @livewireStyles
</head>
<body class="bg-white font-sans text-slate-900 antialiased">
    <a href="#obsah" class="sr-only z-50 bg-white px-4 py-2 focus:not-sr-only focus:fixed focus:top-2 focus:left-2">{{ __('Preskočiť na obsah') }}</a>

<header class="fixed inset-x-0 top-3 z-40 px-4" x-data="{ open: false }" @keydown.escape.window="open = false">
    <nav class="mx-auto flex max-w-6xl items-center justify-between gap-2 rounded-2xl border border-brand-100 bg-white px-3 py-3 sm:gap-4 shadow-[0_14px_40px_-8px_rgb(13_27_50/0.28)] sm:px-6" aria-label="{{ __('Hlavná navigácia') }}">
        <a href="{{ route('home') }}" class="text-brand-600"><x-logo class="h-6" /></a>

        <ul class="-my-3 hidden self-stretch text-sm font-semibold text-slate-700 lg:flex lg:gap-4 xl:gap-6">
            @foreach ($nav as $route => $label)
                @if (isset($children[$route]))
                    {{-- Opens on hover with a mouse, on the arrow button by keyboard or touch. --}}
                    <li class="relative flex items-center gap-0.5" x-data="{ menu: false }"
                        @pointerenter="if ($event.pointerType === 'mouse') menu = true" @pointerleave="if ($event.pointerType === 'mouse') menu = false"
                        @focusout="if (! $el.contains($event.relatedTarget)) menu = false" @keydown.escape="menu = false" @click.outside="menu = false">
                        <a href="{{ route($route) }}" @if ($isCurrent($route)) aria-current="page" @endif class="transition hover:text-rose-600 hover:underline hover:decoration-rose-500 hover:decoration-2 hover:underline-offset-8 aria-[current=page]:text-rose-600 aria-[current=page]:underline aria-[current=page]:decoration-rose-500 aria-[current=page]:decoration-2 aria-[current=page]:underline-offset-8">{{ __($label) }}</a>
                        <button type="button" class="rounded p-1 text-slate-500 hover:text-rose-600" @click="menu = ! menu" :aria-expanded="menu">
                            <span class="sr-only">{{ __('Zobraziť podstránky') }}: {{ __($label) }}</span>
                            <x-icon name="chevron-right" class="size-3.5 rotate-90 transition" ::class="menu && '-rotate-90'" />
                        </button>

                        <div x-show="menu" x-cloak x-transition.opacity class="absolute top-full -left-6">
                            <ul @class(['grid gap-x-8 rounded-b-2xl border border-t-2 border-brand-100 border-t-rose-600 bg-white px-6 py-3 shadow-[0_24px_40px_-16px_rgb(13_27_50/0.3)]', 'w-[34rem] grid-cols-2' => $route === 'site.courses', 'w-72' => $route !== 'site.courses'])>
                                @foreach ($children[$route] as [$url, $name, $note])
                                    <li @class(['border-b border-brand-100', 'last:border-b-0' => $route !== 'site.courses', 'nth-last-[-n+2]:border-b-0' => $route === 'site.courses'])>
                                        <a href="{{ $url }}" @if (url()->current() === $url) aria-current="page" @endif class="block py-3 leading-5 text-brand-900 transition hover:translate-x-1 hover:text-rose-600 aria-[current=page]:text-rose-600">
                                            {{ __($name) }}
                                            @if ($note)
                                                <span class="block text-xs font-normal text-slate-500">{{ __($note) }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @else
                    <li class="flex items-center"><a href="{{ route($route) }}" @if ($isCurrent($route)) aria-current="page" @endif class="transition hover:text-rose-600 hover:underline hover:decoration-rose-500 hover:decoration-2 hover:underline-offset-8 aria-[current=page]:text-rose-600 aria-[current=page]:underline aria-[current=page]:decoration-rose-500 aria-[current=page]:decoration-2 aria-[current=page]:underline-offset-8">{{ __($label) }}</a></li>
                @endif
            @endforeach
        </ul>

        <div class="flex items-center gap-2">
            <a href="{{ route('site.demo') }}" class="hidden items-center rounded-lg border-2 border-rose-600 px-3.5 py-2 text-sm font-bold text-rose-600 transition hover:bg-rose-600 hover:text-white sm:inline-flex">{{ __('Vyskúšať') }}</a>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
                <x-icon :name="auth()->check() ? 'home' : 'lock'" class="size-4" />{{ auth()->check() ? __('Do aplikácie') : __('Prihlásenie') }}
            </a>
            <button type="button" class="rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:hidden" @click="open = ! open" :aria-expanded="open" aria-controls="mobile-menu">
                <span class="sr-only">{{ __('Menu') }}</span>
                <x-icon name="menu" class="size-6" />
            </button>
        </div>
    </nav>

    <div id="mobile-menu" x-show="open" x-cloak x-transition class="mx-auto mt-2 max-h-[calc(100svh-7rem)] max-w-6xl overflow-y-auto rounded-2xl border border-slate-200 bg-white p-4 shadow-lg lg:hidden">
        <ul class="flex flex-col gap-1 font-semibold text-slate-700">
            <li><a href="{{ route('site.demo') }}" class="mb-1 flex min-h-11 items-center justify-center rounded-lg bg-rose-600 px-3 font-bold text-white">{{ __('Vyskúšať ukážku') }}</a></li>
            @foreach ($nav as $route => $label)
                <li x-data="{ sub: false }">
                    <div class="flex items-center gap-1">
                        <a href="{{ route($route) }}" @if ($isCurrent($route)) aria-current="page" @endif class="block grow rounded-lg px-3 py-2.5 hover:bg-slate-50 aria-[current=page]:bg-brand-50 aria-[current=page]:text-rose-600">{{ __($label) }}</a>
                        @isset($children[$route])
                            <button type="button" class="flex size-11 shrink-0 items-center justify-center rounded-lg text-brand-900 hover:bg-slate-50" @click="sub = ! sub" :aria-expanded="sub">
                                <span class="sr-only">{{ __('Zobraziť podstránky') }}: {{ __($label) }}</span>
                                <x-icon name="chevron-right" class="size-5 rotate-90 transition" ::class="sub && '-rotate-90'" />
                            </button>
                        @endisset
                    </div>
                    @isset($children[$route])
                        <ul x-show="sub" x-cloak class="mt-1 mb-2 ml-3 flex flex-col border-l-2 border-brand-100 pl-2 text-sm">
                            @foreach ($children[$route] as [$url, $name])
                                <li><a href="{{ $url }}" class="flex min-h-11 items-center rounded-lg px-3 hover:bg-slate-50">{{ __($name) }}</a></li>
                            @endforeach
                        </ul>
                    @endisset
                </li>
            @endforeach
        </ul>
    </div>
</header>

    <main id="obsah" {{ $attributes }}>
        {{ $slot }}
    </main>

<footer class="bg-white pt-16 pb-8 text-sm text-slate-600">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-block text-brand-600"><x-logo class="h-8" /></a>
                <p class="mt-5 max-w-xs leading-6">{{ __('Online vzdelávacia platforma kybernetickej bezpečnosti pre firmy a organizácie. Kurzy, testy a certifikáty pre zamestnancov na jednom mieste.') }}</p>
            </div>

            <nav class="lg:col-span-2" aria-labelledby="footer-platforma">
                <h2 id="footer-platforma" class="text-xs font-bold tracking-widest text-rose-600 uppercase">{{ __('Platforma') }}</h2>
                <ul class="mt-4 flex flex-col gap-3">
                    @foreach (['site.about' => 'O nás', 'site.services' => 'Služby', 'site.how' => 'Ako to funguje', 'site.contact' => 'Kontakt'] as $route => $label)
                        <li><a href="{{ route($route) }}" class="hover:text-brand-600 hover:underline">{{ __($label) }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav class="lg:col-span-3" aria-labelledby="footer-kurzy">
                <h2 id="footer-kurzy" class="text-xs font-bold tracking-widest text-rose-600 uppercase">{{ __('Témy kurzov') }}</h2>
                <ul class="mt-4 flex flex-col gap-3">
                    @foreach ($topics as [$icon, $title])
                        <li><a href="{{ route('site.topic', \App\Support\SiteContent::slug($title)) }}" class="hover:text-brand-600 hover:underline">{{ __($title) }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="lg:col-span-2">
                <h2 class="text-xs font-bold tracking-widest text-rose-600 uppercase">{{ __('Kontakt a prístup') }}</h2>
                <ul class="mt-4 flex flex-col gap-3">
                    @if (config('cysa.contact_email'))
                        <li><a href="mailto:{{ config('cysa.contact_email') }}" class="break-all hover:text-brand-600 hover:underline">{{ config('cysa.contact_email') }}</a></li>
                    @endif
                    <li><a href="{{ route('certificates.verify') }}" class="hover:text-brand-600 hover:underline">{{ __('Overiť certifikát') }}</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-brand-600 hover:underline">{{ __('Prihlásenie') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-brand-100 pt-6 sm:flex-row">
            <p>© {{ now()->year }} {{ config('app.name') }} · {{ __('Kybernetická bezpečnosť pre firmy a organizácie') }}</p>
            <a href="#obsah" class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-4 py-2 font-semibold text-brand-600 hover:bg-brand-100">
                <x-icon name="arrow-up" class="size-4" />{{ __('Späť hore') }}
            </a>
        </div>
    </div>
</footer>

    @livewireScripts
</body>
</html>
