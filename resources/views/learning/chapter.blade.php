@php
    $sections = $chapter->content ? app(\App\Support\LessonContent::class)->sections($chapter->content) : [];
    $headings = collect($sections)->whereNotNull('anchor')->reject(fn ($section) => $section['type'] === 'dont');
@endphp

<x-layouts::app :title="$chapter->title">
    {{-- How far down the lesson the reader is. --}}
    <div x-data="{ read: 0, measure() { const room = document.documentElement.scrollHeight - innerHeight; this.read = room > 0 ? Math.min(100, scrollY / room * 100) : 100 } }"
         x-init="measure()" @scroll.window.passive="measure()" @resize.window="measure()"
         class="fixed inset-x-0 top-0 z-50 h-1" aria-hidden="true">
        <div class="h-full bg-linear-to-r from-rose-600 to-accent" :style="`width: ${read}%`" style="width: 0"></div>
    </div>

    @if ($isPreview)
        <div class="mb-4 rounded-lg border border-brand-200 bg-brand-50 p-3 text-sm text-brand-800" role="status">
            {{ __('Náhľad kapitoly.') }}
            <a href="{{ route('trainer.courses.chapters.edit', [$course, $chapter]) }}" class="font-semibold underline">{{ __('Upraviť kapitolu') }}</a>
        </div>
    @endif

    <header class="relative mb-6 overflow-hidden rounded-3xl bg-brand-900 shadow-xl shadow-brand-900/20">
        @if ($course->cover_path)
            <x-course-cover :course="$course" class="absolute inset-0 h-full w-full" />
        @endif
        <div class="relative flex min-h-64 flex-col justify-end gap-3 bg-linear-to-t from-brand-950 via-brand-950/75 to-brand-950/10 p-6 pt-24 text-white sm:min-h-80 sm:p-9">
            <nav aria-label="{{ __('Navigačná cesta') }}" class="text-sm text-brand-100">
                <a href="{{ route('courses.show', $course) }}" class="font-medium hover:underline">{{ $course->title }}</a>
            </nav>
            <h1 class="max-w-3xl text-3xl font-bold sm:text-4xl">{{ $chapter->title }}</h1>
            <div class="flex flex-wrap gap-2 text-sm font-semibold">
                <span class="rounded-full bg-white px-4 py-1.5 text-brand-900">{{ __('Kapitola :current z :total', ['current' => $position, 'total' => $total]) }}</span>
                @if ($chapter->estimated_minutes)
                    <span class="flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 backdrop-blur"><x-icon name="clock" class="size-4" />{{ __('Čítanie: :minutes min', ['minutes' => $chapter->estimated_minutes]) }}</span>
                @endif
                @if ($isCompleted)
                    <span class="flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-1.5"><x-icon name="check" class="size-4" />{{ __('Dokončené') }}</span>
                @endif
            </div>
        </div>
    </header>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="flex min-w-0 flex-col gap-6">
            @if ($sections !== [])
                @include('learning._lesson', ['sections' => $sections])
            @endif

            @if ($chapter->materials->isNotEmpty())
                <section aria-labelledby="materials-heading" class="flex flex-col gap-4">
                    <h2 id="materials-heading" class="text-lg font-semibold text-slate-900">{{ __('Študijné materiály') }}</h2>
                    @foreach ($chapter->materials as $material)
                        @include('learning._material', [
                            'material' => $material,
                            'materialProgress' => $materialProgresses->get($material->id),
                            'isPreview' => $isPreview,
                        ])
                    @endforeach
                </section>
            @endif

            @if (! $chapter->content && $chapter->materials->isEmpty())
                <x-empty-state icon="document" :title="__('Kapitola zatiaľ nemá obsah')" />
            @endif

            @if ($quizzes->isNotEmpty())
                <x-card :title="__('Overte si, čo viete')">
                    @include('learning._quiz-list', ['quizzes' => $quizzes])
                </x-card>
            @endif

            @unless ($isPreview)
                @if ($isCompleted)
                    <p class="flex items-center justify-center gap-2 rounded-2xl bg-emerald-50 p-4 font-medium text-emerald-800" role="status">
                        <x-icon name="check-circle" class="size-5" />{{ __('Túto kapitolu máte dokončenú.') }}
                    </p>
                @elseif (! $allRequiredMaterialsRead)
                    <p class="flex items-center justify-center gap-2 rounded-2xl bg-amber-50 p-4 font-medium text-amber-800" role="status">
                        <x-icon name="eye" class="size-5" />{{ __('Najprv otvorte a prejdite všetky PDF materiály v kapitole.') }}
                    </p>
                @else
                    <form method="POST" action="{{ route('employee.chapters.complete', [$course, $chapter]) }}" class="flex flex-col items-center gap-3 rounded-3xl bg-linear-to-br from-brand-50 to-white p-7 text-center ring-1 ring-brand-100">
                        @csrf
                        <p class="text-lg font-bold text-brand-900">{{ __('Prečítali ste celú lekciu?') }}</p>
                        <x-button class="px-8 py-3 text-base"><x-icon name="check" class="size-5" />{{ __('Označiť kapitolu ako dokončenú') }}</x-button>
                    </form>
                @endif
            @endunless

            <nav class="flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between sm:gap-4" aria-label="{{ __('Navigácia medzi kapitolami') }}">
                @if ($previous)
                    <x-link-button variant="secondary" :href="route('chapters.show', [$course, $previous])">
                        <x-icon name="chevron-left" class="size-4" /><span class="min-w-0 text-center sm:max-w-xs sm:truncate">{{ $previous->title }}</span>
                    </x-link-button>
                @else
                    <span></span>
                @endif

                @if ($next)
                    <x-link-button :href="route('chapters.show', [$course, $next])">
                        <span class="min-w-0 text-center sm:max-w-xs sm:truncate">{{ $next->title }}</span><x-icon name="chevron-right" class="size-4" />
                    </x-link-button>
                @else
                    <x-link-button :variant="$isCompleted ? 'primary' : 'secondary'" :href="route('courses.show', $course)">{{ $isCompleted ? __('Pokračovať na test') : __('Späť na prehľad kurzu') }}<x-icon name="chevron-right" class="size-4" /></x-link-button>
                @endif
            </nav>
        </div>

        <aside class="flex flex-col gap-4 lg:sticky lg:top-24 lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto">
            @if ($headings->isNotEmpty())
                <nav class="hidden rounded-3xl border border-brand-100 bg-white p-5 shadow-xs lg:block" aria-label="{{ __('V tejto lekcii') }}">
                    <p class="mb-2 text-xs font-bold tracking-widest text-slate-500 uppercase">{{ __('V tejto lekcii') }}</p>
                    <ul class="flex flex-col border-l-2 border-brand-100 text-sm">
                        @foreach ($headings as $section)
                            <li><a href="#{{ $section['anchor'] }}" class="-ml-0.5 block border-l-2 border-transparent py-1.5 pl-3 text-slate-600 hover:border-rose-600 hover:text-brand-900">{{ $section['type'] === 'do' ? __('Urobte a neurobte') : $section['title'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <nav class="rounded-3xl border border-brand-100 bg-white p-5 shadow-xs" aria-label="{{ __('Kapitoly kurzu') }}">
                <p class="mb-3 text-xs font-bold tracking-widest text-slate-500 uppercase">{{ __('Kapitoly kurzu') }}</p>
                <ol class="flex flex-col gap-1 text-sm">
                    @foreach ($chapters as $item)
                        @php $done = $completedIds->contains($item->id); $current = $item->is($chapter); @endphp
                        <li>
                            <a href="{{ route('chapters.show', [$course, $item]) }}" @if ($current) aria-current="page" @endif
                               @class(['flex items-center gap-3 rounded-2xl px-3 py-2', 'bg-brand-600 font-semibold text-white' => $current, 'text-slate-700 hover:bg-brand-50' => ! $current])>
                                <span @class(['flex size-7 shrink-0 items-center justify-center rounded-full text-xs font-bold', 'bg-emerald-500 text-white' => $done, 'bg-white text-brand-900' => $current && ! $done, 'bg-brand-50 text-brand-700' => ! $current && ! $done])>
                                    @if ($done) <x-icon name="check" class="size-4" /><span class="sr-only">{{ __('dokončená') }}</span> @else {{ $loop->iteration }} @endif
                                </span>
                                <span>{{ $item->title }}</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </nav>
        </aside>
    </div>
</x-layouts::app>
