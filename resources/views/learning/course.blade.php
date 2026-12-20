@php
    $path = collect($steps);
    $current = $path->firstWhere('state', 'current');
    $lessons = $path->where('kind', 'lesson');
    $tests = $path->where('kind', 'quiz');
    $done = $path->where('state', 'done')->count();
    $allDone = $path->isNotEmpty() && $done === $path->count();
    $percent = $path->isEmpty() ? 0 : (int) round($done / $path->count() * 100);
    $minutes = (int) $course->modules->flatMap->chapters->sum('estimated_minutes');
    $heroLabel = match (true) {
        $current === null => null,
        $done === 0 && $current['kind'] === 'lesson' => __('Spustiť kurz'),
        default => $current['action'],
    };
@endphp

<x-layouts::app :title="$course->title">
    @if ($isPreview)
        <div class="mb-4 rounded-lg border border-brand-200 bg-brand-50 p-3 text-sm text-brand-800" role="status">
            {{ __('Náhľad kurzu tak, ako ho vidia zamestnanci. Skryté kapitoly a nepublikované testy sú zobrazené iba vám.') }}
            <a href="{{ route('trainer.courses.show', $course) }}" class="font-semibold underline">{{ __('Späť na úpravu') }}</a>
        </div>
    @endif

    {{-- What the course is and the one button to go on. --}}
    <header class="relative mb-6 overflow-hidden rounded-3xl bg-brand-900 text-white shadow-xl shadow-brand-900/20">
        @if ($course->cover_path)
            <x-course-cover :course="$course" class="absolute inset-y-0 right-0 h-full w-full lg:w-3/5" />
        @endif
        <div class="relative flex flex-col gap-4 bg-linear-to-t from-brand-950 via-brand-950/90 to-brand-950/60 p-6 sm:p-9 lg:bg-linear-to-r lg:from-brand-900 lg:from-40% lg:via-brand-900/85 lg:to-transparent">
            @if (! $isPreview && Route::has('employee.courses.index'))
                <a href="{{ route('employee.courses.index') }}" class="flex w-fit items-center gap-1 text-sm font-medium text-brand-200 hover:text-white"><x-icon name="chevron-left" class="size-4" />{{ __('Moje kurzy') }}</a>
            @endif
            <h1 class="max-w-xl text-3xl font-bold sm:text-4xl">{{ $course->title }}</h1>
            @if ($course->description)
                <p class="max-w-lg text-lg leading-8 text-brand-100">{{ $course->description }}</p>
            @endif
            <ul class="flex flex-wrap gap-2 text-sm font-semibold">
                <li class="flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5"><x-icon name="book" class="size-4" />{{ trans_choice('{1} :count lekcia|[2,4] :count lekcie|[0,*] :count lekcií', $lessons->count(), ['count' => $lessons->count()]) }}</li>
                @if ($minutes)
                    <li class="flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5"><x-icon name="clock" class="size-4" />{{ __('asi :min min', ['min' => $minutes]) }}</li>
                @endif
                @if ($tests->isNotEmpty())
                    <li class="flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5"><x-icon name="question" class="size-4" />{{ trans_choice('{1} :count test|[2,4] :count testy|[0,*] :count testov', $tests->count(), ['count' => $tests->count()]) }}</li>
                @endif
                @if ($course->certificate_enabled)
                    <li class="flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5"><x-icon name="badge" class="size-4" />{{ __('s certifikátom') }}</li>
                @endif
            </ul>

            @unless ($isPreview)
                <div class="mt-2 flex max-w-lg flex-col gap-4">
                    <div>
                        <div class="mb-1.5 flex justify-between text-sm font-semibold">
                            <span>{{ __('Hotové :done z :total krokov', ['done' => $done, 'total' => $path->count()]) }}</span>
                            <span class="tabular-nums">{{ $percent }} %</span>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-white/20" role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ __('Progres kurzu') }}">
                            <div class="h-full rounded-full bg-linear-to-r from-accent to-emerald-400" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>

                    @if ($current)
                        <div>
                            <a href="{{ $current['url'] }}" class="inline-flex w-full items-center justify-center gap-3 rounded-2xl bg-rose-600 px-8 py-4 text-lg font-bold shadow-lg transition hover:-translate-y-0.5 hover:bg-rose-500 sm:w-auto">
                                <x-icon name="play" class="size-6" />{{ $heroLabel }}
                            </a>
                            <p class="mt-2 text-sm text-brand-200">{{ __('Teraz nasleduje: :title', ['title' => $current['title']]) }}</p>
                        </div>
                    @elseif ($allDone)
                        <p class="flex items-center gap-3 rounded-2xl bg-emerald-500 px-5 py-4 text-lg font-bold"><x-icon name="trophy" class="size-6" />{{ __('Kurz máte dokončený. Výborne!') }}</p>
                    @endif
                </div>
            @endunless
        </div>
    </header>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <section aria-labelledby="path-heading">
            <h2 id="path-heading" class="text-2xl font-bold text-brand-900">{{ __('Postup kurzom') }}</h2>
            <p class="mb-4 text-slate-600">{{ __('Prejdite kroky v poradí zhora nadol.') }}</p>

            <ol class="flex flex-col gap-3">
                @forelse ($steps as $step)
                    <li @class([
                        'flex flex-col gap-4 rounded-3xl border-2 p-5 sm:flex-row sm:items-center',
                        'border-rose-600 bg-white shadow-xl shadow-rose-900/10' => $step['state'] === 'current',
                        'border-emerald-200 bg-white' => $step['state'] === 'done',
                        'border-brand-100 bg-white' => $step['state'] === 'open',
                        'border-dashed border-slate-300 bg-slate-50' => $step['state'] === 'locked',
                    ])>
                        <span @class([
                            'flex size-12 shrink-0 items-center justify-center rounded-2xl text-lg font-bold',
                            'bg-rose-600 text-white' => $step['state'] === 'current',
                            'bg-emerald-500 text-white' => $step['state'] === 'done',
                            'bg-brand-50 text-brand-700' => $step['state'] === 'open',
                            'bg-slate-200 text-slate-500' => $step['state'] === 'locked',
                        ]) aria-hidden="true">
                            @if ($step['state'] === 'done') <x-icon name="check" class="size-6" />
                            @elseif ($step['state'] === 'locked') <x-icon name="lock" class="size-6" />
                            @elseif ($step['kind'] === 'quiz') <x-icon name="question" class="size-6" />
                            @else {{ $loop->iteration }}
                            @endif
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold tracking-wide text-slate-500 uppercase">
                                {{ __('Krok :n', ['n' => $loop->iteration]) }} · {{ $step['meta'] }}
                                @if ($step['state'] === 'done') <span class="text-emerald-700">· {{ __('hotové') }}</span> @endif
                            </p>
                            <h3 @class(['text-lg font-bold', 'text-slate-500' => $step['state'] === 'locked', 'text-brand-900' => $step['state'] !== 'locked'])>{{ $step['title'] }}</h3>
                            @if ($step['note'])
                                <p class="mt-1 text-sm font-medium text-amber-800">{{ $step['note'] }}</p>
                            @endif
                        </div>

                        <div class="flex shrink-0 items-center gap-3">
                            @if ($step['result'] && $step['result']->scoreIsVisible())
                                <x-score :attempt="$step['result']" />
                            @endif
                            @if ($step['url'])
                                <x-link-button :href="$step['url']" :variant="$step['state'] === 'current' ? 'primary' : 'secondary'" class="w-full justify-center sm:w-48">{{ $step['action'] }}</x-link-button>
                            @else
                                <span class="w-full rounded-full bg-slate-200 px-4 py-2 text-center text-sm font-semibold text-slate-500 sm:w-48">{{ __('Zamknuté') }}</span>
                            @endif
                        </div>
                    </li>
                @empty
                    <li><x-empty-state icon="book" :title="__('Kurz zatiaľ nemá obsah')" /></li>
                @endforelse
            </ol>
        </section>

        <aside class="flex flex-col gap-4">
            <div class="rounded-3xl border border-brand-100 bg-white p-6 shadow-xs">
                <h2 class="text-lg font-bold text-brand-900">{{ __('Ako to funguje') }}</h2>
                <ol class="mt-4 flex flex-col gap-4 text-sm text-slate-700">
                    @foreach (array_filter([
                        ['book', __('Prečítajte lekcie'), __('Na konci každej ju označte ako dokončenú. Tým sa odomkne ďalšia.')],
                        $tests->isNotEmpty() ? ['question', __('Spravte test'), __('Po lekciách sa odomkne záverečný test. Po odovzdaní uvidíte vysvetlenia.')] : null,
                        $course->certificate_enabled ? ['badge', __('Získajte certifikát'), __('Vystaví sa sám, keď splníte všetky podmienky.')] : null,
                    ]) as [$icon, $title, $text])
                        <li class="flex gap-3">
                            <span class="h-fit rounded-xl bg-brand-50 p-2 text-brand-700"><x-icon :name="$icon" class="size-5" /></span>
                            <span><strong class="block text-brand-900">{{ $title }}</strong>{{ $text }}</span>
                        </li>
                    @endforeach
                </ol>
                @if ($certificate)
                    <x-link-button :href="route('certificates.download', $certificate)" class="mt-5 w-full justify-center">{{ __('Stiahnuť certifikát') }}</x-link-button>
                @endif
            </div>

            @if ($announcements->isNotEmpty())
                <x-card :title="__('Oznámenia školiteľa')">
                    @foreach ($announcements as $announcement)
                        <article class="border-b border-slate-100 py-3 first:pt-0 last:border-0">
                            <h3 class="text-sm font-semibold text-slate-900">{{ $announcement->title }}</h3>
                            <p class="text-xs text-slate-500">{{ $announcement->created_at->translatedFormat('j. n. Y') }}</p>
                            <p class="mt-1 text-sm whitespace-pre-line text-slate-700">{{ $announcement->body }}</p>
                        </article>
                    @endforeach
                </x-card>
            @endif

            <p class="px-2 text-xs text-slate-500">{{ __('Autor: :name', ['name' => $course->author?->name]) }} · {{ $course->difficulty->label() }}@if ($course->category) · {{ $course->category->name }}@endif</p>
        </aside>
    </div>
</x-layouts::app>
