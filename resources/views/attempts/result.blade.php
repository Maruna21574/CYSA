@php
    $trim = fn ($number, $decimals = 2) => rtrim(rtrim(number_format((float) $number, $decimals, ',', ''), '0'), ',');
    $correct = $answers->where('is_correct', true)->count();
    $partial = $answers->filter(fn ($answer) => ! $answer->is_correct && (float) $answer->points_awarded > 0)->count();
    $wrong = $answers->count() - $correct - $partial;
    $time = gmdate($attempt->time_spent_seconds >= 3600 ? 'H:i:s' : 'i:s', (int) $attempt->time_spent_seconds);
@endphp

<x-layouts::app :title="__('Výsledok testu')">
    <x-page-header :title="$attempt->quiz->title" :description="$isOwner ? __('Pokus č. :n', ['n' => $attempt->attempt_number]) : __(':name · pokus č. :n', ['name' => $attempt->user->name, 'n' => $attempt->attempt_number])" :breadcrumbs="$isOwner
        ? [['label' => $attempt->quiz->course->title, 'url' => route('courses.show', $attempt->quiz->course)], ['label' => $attempt->quiz->title, 'url' => route('employee.quizzes.show', $attempt->quiz)], ['label' => __('Výsledok')]]
        : [['label' => __('Testy'), 'url' => route('trainer.quizzes.index')], ['label' => $attempt->quiz->title, 'url' => route('trainer.quizzes.show', $attempt->quiz)], ['label' => __('Výsledok')]]" />

    <div class="mx-auto flex max-w-3xl flex-col gap-6">
        @if ($showScore)
            <section @class([
                'relative overflow-hidden rounded-3xl p-7 text-center text-white shadow-xl sm:p-10',
                'bg-linear-to-br from-emerald-800 via-emerald-700 to-teal-600 shadow-emerald-900/20' => $attempt->passed,
                'bg-linear-to-br from-brand-900 via-brand-700 to-brand-500 shadow-brand-900/20' => ! $attempt->passed,
            ])>
                @if ($attempt->passed && $isOwner)
                    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                        @for ($i = 0; $i < 36; $i++)
                            <span class="confetti absolute top-0 h-3 w-2 rounded-xs" style="left: {{ ($i * 37) % 100 }}%; animation-delay: {{ ($i % 9) * 0.12 }}s; background: {{ ['#fbbf24', '#ffffff', '#fb7185', '#60a5fa'][$i % 4] }}"></span>
                        @endfor
                    </div>
                @endif

                <div class="relative mx-auto size-44">
                    <svg viewBox="0 0 36 36" class="size-full -rotate-90" aria-hidden="true">
                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="rgb(255 255 255 / 0.18)" stroke-width="2.6" />
                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" class="score-ring" stroke-dasharray="100" stroke-dashoffset="{{ 100 - (float) $attempt->percentage }}" />
                    </svg>
                    <p class="absolute inset-0 flex items-center justify-center text-4xl font-bold tabular-nums">{{ $trim($attempt->percentage, 1) }} %</p>
                </div>

                <h2 class="mt-5 text-2xl font-bold">{{ $attempt->passed ? __('Úspešne absolvovaný') : __('Tentoraz to nevyšlo') }}</h2>
                <p class="mt-1 text-white/85">
                    {{ __(':score z :max bodov', ['score' => $trim($attempt->score), 'max' => $trim($attempt->max_score)]) }}
                    · {{ __('na úspech treba :p %', ['p' => $attempt->quiz->pass_percentage]) }}
                </p>
                @if ($attempt->timed_out)
                    <p class="mt-1 text-sm text-white/75">{{ __('Odovzdané automaticky po uplynutí času.') }}</p>
                @endif

                <dl class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach (array_filter([
                        $showCorrect ? [__('Správne'), $correct] : null,
                        $showCorrect ? [__('Čiastočne'), $partial] : null,
                        $showCorrect ? [__('Nesprávne'), $wrong] : null,
                        [__('Čas'), $time],
                    ]) as [$label, $value])
                        <div @class(['rounded-2xl bg-white/12 p-4', 'col-span-2 sm:col-span-4' => ! $showCorrect])>
                            <dd class="text-2xl font-bold tabular-nums">{{ $value }}</dd>
                            <dt class="text-xs font-semibold tracking-wide text-white/75 uppercase">{{ $label }}</dt>
                        </div>
                    @endforeach
                </dl>
            </section>
        @else
            <x-card class="py-8 text-center">
                <p class="font-medium text-slate-900">{{ __('Test bol odovzdaný.') }}</p>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $attempt->quiz->show_result === \App\Enums\ResultVisibility::AfterDue && $attempt->quiz->due_at
                        ? __('Výsledok uvidíte po termíne :date.', ['date' => $attempt->quiz->due_at->translatedFormat('j. n. Y H:i')])
                        : __('Výsledok vám oznámi školiteľ.') }}
                </p>
            </x-card>
        @endif

        @if ($isOwner)
            <div class="flex flex-wrap justify-center gap-3">
                <x-link-button variant="secondary" :href="route('courses.show', $attempt->quiz->course)">{{ __('Späť na kurz') }}</x-link-button>
                @if ($showScore && ! $attempt->passed)
                    <x-link-button :href="route('employee.quizzes.show', $attempt->quiz)">{{ __('Skúsiť znova') }}</x-link-button>
                @endif
            </div>
        @endif

        @if ($showCorrect)
            <section x-data="{ onlyMistakes: false }" class="flex flex-col gap-4" aria-labelledby="review-heading">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 id="review-heading" class="text-2xl font-bold text-brand-900">{{ __('Prehľad odpovedí') }}</h2>
                    @if ($correct > 0 && $correct < $answers->count())
                        <div class="flex rounded-full bg-white p-1 text-sm font-semibold ring-1 ring-brand-100">
                            <button type="button" @click="onlyMistakes = false" :aria-pressed="! onlyMistakes" :class="onlyMistakes ? 'text-slate-600' : 'bg-brand-600 text-white'" class="cursor-pointer rounded-full px-4 py-1.5">{{ __('Všetky') }}</button>
                            <button type="button" @click="onlyMistakes = true" :aria-pressed="onlyMistakes" :class="onlyMistakes ? 'bg-brand-600 text-white' : 'text-slate-600'" class="cursor-pointer rounded-full px-4 py-1.5">{{ __('Len chyby') }}</button>
                        </div>
                    @endif
                </div>

                @foreach ($answers as $answer)
                    <div @if ($answer->is_correct) x-show="! onlyMistakes" @endif>
                        @include('attempts._answer', ['answer' => $answer, 'number' => $loop->iteration])
                    </div>
                @endforeach
            </section>
        @elseif ($showScore)
            <p class="text-center text-sm text-slate-500">{{ __('Správne odpovede sa pri tomto teste nezobrazujú.') }}</p>
        @endif
    </div>
</x-layouts::app>
