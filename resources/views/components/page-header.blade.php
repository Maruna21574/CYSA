@props(['title', 'description' => null, 'breadcrumbs' => []])

{{-- Navy banner at the top of a page. $breadcrumbs: list of ['label' => ..., 'url' => ...]; the last item is the current page. --}}
<header class="page-hero">
    <div class="min-w-0">
        @if ($breadcrumbs)
            <nav aria-label="{{ __('Navigačná cesta') }}" class="mb-2">
                <ol class="flex flex-wrap items-center gap-1.5 text-sm text-brand-200">
                    @foreach ($breadcrumbs as $crumb)
                        <li class="flex items-center gap-1.5">
                            @if (! $loop->first)
                                <span aria-hidden="true" class="text-brand-400">/</span>
                            @endif
                            @if ($loop->last || empty($crumb['url']))
                                <span @if ($loop->last) aria-current="page" @endif class="text-white">{{ $crumb['label'] }}</span>
                            @else
                                <a href="{{ $crumb['url'] }}" class="hover:text-white hover:underline">{{ $crumb['label'] }}</a>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        <h1 class="text-2xl font-bold tracking-tight text-balance text-white sm:text-3xl">{{ $title }}</h1>

        @if ($description)
            <p class="mt-2 text-base text-brand-100">{{ $description }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="page-hero-actions">{{ $actions }}</div>
    @endisset
</header>
