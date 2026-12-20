<x-layouts::app :title="$quiz->title">
    <x-page-header :title="$quiz->title" :description="$quiz->purpose->label()" :breadcrumbs="[
        ['label' => $quiz->course->title, 'url' => route('courses.show', $quiz->course)],
        ['label' => $quiz->title],
    ]" />

    <div class="mx-auto flex max-w-3xl flex-col gap-6">
        <section class="relative overflow-hidden rounded-3xl bg-brand-900 text-white shadow-xl shadow-brand-900/20">
            @if ($quiz->course->cover_path)
                <x-course-cover :course="$quiz->course" class="absolute inset-0 h-full w-full" />
            @endif
            <div class="relative flex flex-col gap-6 bg-linear-to-t from-brand-950 via-brand-950/85 to-brand-900/70 p-6 sm:p-9">
                @if ($quiz->description)
                    <p class="max-w-xl text-lg leading-8 whitespace-pre-line text-brand-50">{{ $quiz->description }}</p>
                @endif

                <dl class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ([
                        ['question', __('Otázky'), $quiz->questions_count],
                        ['clock', __('Časový limit'), $quiz->time_limit_minutes ? __(':min min', ['min' => $quiz->time_limit_minutes]) : __('bez limitu')],
                        ['badge', __('Na úspech'), $quiz->pass_percentage.' %'],
                        ['switch', __('Pokusy'), $quiz->max_attempts ? __(':used z :max', ['used' => $availability->attemptsUsed, 'max' => $quiz->max_attempts]) : __('neobmedzene')],
                    ] as [$icon, $label, $value])
                        <div class="rounded-2xl bg-white/12 p-4 backdrop-blur">
                            <x-icon :name="$icon" class="size-5 text-brand-200" />
                            <dd class="mt-2 text-xl font-bold">{{ $value }}</dd>
                            <dt class="text-xs font-semibold tracking-wide text-brand-200 uppercase">{{ $label }}</dt>
                        </div>
                    @endforeach
                </dl>

                @if ($quiz->due_at)
                    <p class="text-sm text-brand-100">{{ __('Termín') }}: <strong>{{ $quiz->due_at->translatedFormat('j. n. Y H:i') }}</strong></p>
                @endif

                @if ($availability->inProgress)
                    <form method="POST" action="{{ route('employee.quizzes.start', $quiz) }}">
                        @csrf
                        <button class="w-full cursor-pointer rounded-2xl bg-white px-8 py-4 text-lg font-bold text-brand-900 shadow-lg transition hover:-translate-y-0.5 sm:w-auto">{{ __('Pokračovať v teste') }} →</button>
                    </form>
                @elseif ($availability->canStart)
                    <form method="POST" action="{{ route('employee.quizzes.start', $quiz) }}"
                          x-data @submit="if (! confirm(@js($quiz->time_limit_minutes ? __('Po spustení beží čas :min minút. Začať?', ['min' => $quiz->time_limit_minutes]) : __('Začať test?')))) $event.preventDefault()">
                        @csrf
                        <button class="w-full cursor-pointer rounded-2xl bg-rose-600 px-8 py-4 text-lg font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-rose-500 sm:w-auto">{{ $availability->attemptsUsed ? __('Začať nový pokus') : __('Začať test') }} →</button>
                    </form>
                @else
                    <p class="rounded-2xl bg-white p-4 font-medium text-brand-900" role="status">{{ $availability->reason }}</p>
                @endif
            </div>
        </section>

        <ul class="grid gap-3 text-sm text-slate-700 sm:grid-cols-3">
            @foreach ([
                ['eye', __('Čítajte pozorne'), __('Pri niektorých otázkach je správnych odpovedí viac.')],
                ['check', __('Nič sa nestratí'), __('Odpovede sa ukladajú hneď po označení.')],
                ['book', __('Učte sa z chýb'), __('Po odovzdaní si prejdite vysvetlenia.')],
            ] as [$icon, $title, $text])
                <li class="rounded-2xl border border-brand-100 bg-white p-4 shadow-xs">
                    <x-icon :name="$icon" class="size-6 text-rose-600" />
                    <p class="mt-2 font-bold text-brand-900">{{ $title }}</p>
                    <p class="mt-1 text-slate-600">{{ $text }}</p>
                </li>
            @endforeach
        </ul>

        <x-card :title="__('Vaše pokusy')">
            @forelse ($history as $attempt)
                <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 py-3 last:border-0">
                    <span class="text-sm font-medium text-slate-900">{{ __('Pokus č. :n', ['n' => $attempt->attempt_number]) }}</span>
                    <span class="text-sm text-slate-500">{{ $attempt->started_at->translatedFormat('j. n. Y H:i') }}</span>
                    <span class="flex-1"></span>
                    @if ($attempt->isInProgress())
                        <x-badge color="amber">{{ __('Prebieha') }}</x-badge>
                    @elseif ($attempt->scoreIsVisible())
                        <x-score :attempt="$attempt" />
                    @else
                        <x-badge>{{ __('Výsledok zatiaľ nie je zverejnený') }}</x-badge>
                    @endif
                    <a href="{{ route('attempts.show', $attempt) }}" class="text-sm font-medium text-brand-700 hover:underline">{{ __('Detail') }}</a>
                </div>
            @empty
                <p class="text-sm text-slate-500">{{ __('Test ste zatiaľ neabsolvovali.') }}</p>
            @endforelse
        </x-card>
    </div>
</x-layouts::app>
