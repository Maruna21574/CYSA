<x-layouts::app :title="__('Môj prehľad')">
    <x-page-header :title="__('Vitajte, :name', ['name' => auth()->user()->first_name])" :description="__('Tu nájdete svoje kurzy, testy a výsledky.')" />

    @if ($gamification)
        <x-gamification-card :stats="$gamification['stats']" :badges="$gamification['badges']" class="mb-6" />
    @endif

    @if ($courses->isEmpty())
        <x-empty-state icon="book" :title="__('Zatiaľ nemáš priradené žiadne kurzy')" :description="__('Keď vám školiteľ priradí kurz, nájdete ho tu.')" />
    @else
        @php $nextChapters = $continue->keyBy(fn (array $item): int => $item['course']->id); @endphp

        <div class="grid items-start gap-6 lg:grid-cols-3">
            <section aria-labelledby="courses-heading" class="lg:col-span-2">
                <h2 id="courses-heading" class="mb-4 text-xl font-bold text-brand-900">{{ __('Moje kurzy') }}</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach ($courses as $course)
                        @php
                            $progress = $courseProgress[$course->id] ?? null;
                            $percentage = (float) ($progress?->percentage ?? 0);
                            $next = $nextChapters[$course->id] ?? null;
                        @endphp
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-brand-100 bg-white shadow-lg shadow-brand-900/5">
                            <x-course-cover :course="$course" class="aspect-2/1 w-full" />
                            <div class="flex flex-1 flex-col gap-3 p-5">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-bold text-brand-900">{{ $course->title }}</h3>
                                    @if ($progress?->completed_at)
                                        <x-badge color="green">{{ __('Dokončený') }}</x-badge>
                                    @endif
                                </div>
                                @if ($next)
                                    <p class="text-sm text-slate-500">{{ __('Ďalšia kapitola: :title', ['title' => $next['chapter']->title]) }}</p>
                                @endif
                                <div class="mt-auto">
                                    <x-meter tone="progress" :value="$percentage" :label="__('Progres kurzu :title', ['title' => $course->title])" />
                                </div>
                                <x-link-button :variant="$progress?->completed_at ? 'secondary' : 'primary'" :href="$next ? route('chapters.show', [$course, $next['chapter']]) : route('courses.show', $course)">
                                    @if ($progress?->completed_at)
                                        {{ __('Zopakovať kurz') }}
                                    @else
                                        <x-icon name="play" class="size-4" />{{ $percentage > 0 ? __('Pokračovať') : __('Začať kurz') }}
                                    @endif
                                </x-link-button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <div class="flex flex-col gap-6">
                <x-card :title="__('Nadchádzajúce testy')">
                    @forelse ($upcoming as $quiz)
                        <a href="{{ route('employee.quizzes.show', $quiz) }}" class="flex items-start gap-2 border-b border-slate-100 py-2 text-sm last:border-0 hover:text-brand-700">
                            <x-icon name="shield" class="mt-0.5 size-4 text-brand-600" />
                            <span class="flex-1"><span class="block font-medium">{{ $quiz->title }}</span><span class="text-xs text-slate-500">{{ $quiz->course?->title }}</span></span>
                            @if ($quiz->due_at)
                                <span @class(['text-xs whitespace-nowrap', 'font-semibold text-red-700' => $quiz->due_at->lt(now()->addDays(2)), 'text-slate-600' => ! $quiz->due_at->lt(now()->addDays(2))])>{{ __('do :date', ['date' => $quiz->due_at->translatedFormat('j. n.')]) }}</span>
                            @endif
                        </a>
                    @empty
                        <p class="text-sm text-slate-500">{{ __('Všetky testy máš hotové.') }}</p>
                    @endforelse
                </x-card>

                <x-card :title="__('Posledné výsledky')">
                    @forelse ($recent as $attempt)
                        <a href="{{ route('attempts.show', $attempt) }}" class="flex items-center justify-between gap-2 border-b border-slate-100 py-2 text-sm last:border-0 hover:text-brand-700">
                            <span class="min-w-0 break-words">{{ $attempt->quiz->title }}</span>
                            @if ($attempt->scoreIsVisible())
                                <x-score :attempt="$attempt" />
                            @else
                                <x-badge>{{ __('čaká') }}</x-badge>
                            @endif
                        </a>
                    @empty
                        <p class="text-sm text-slate-500">{{ __('Zatiaľ žiadne výsledky.') }}</p>
                    @endforelse
                    <a href="{{ route('employee.results.index') }}" class="mt-3 inline-block text-sm font-medium text-brand-700 hover:underline">{{ __('Všetky výsledky') }}</a>
                </x-card>
            </div>
        </div>
    @endif
</x-layouts::app>
