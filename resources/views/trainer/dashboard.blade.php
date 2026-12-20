@php use App\Support\Format; @endphp
<x-layouts::app :title="__('Prehľad školiteľa')">
    <x-page-header :title="__('Vitajte, :name', ['name' => auth()->user()->first_name])" :description="__('Prehľad vašich kurzov, oddelení a výsledkov.')" />

    <nav aria-label="{{ __('Rýchle akcie') }}" class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            [route('trainer.courses.create'), 'book', __('Nový kurz')],
            [route('trainer.quizzes.create'), 'shield', __('Nový test')],
            [route('trainer.questions.create'), 'question', __('Nová otázka')],
            [route('trainer.courses.index'), 'upload', __('Nahrať materiál')],
        ] as [$url, $icon, $label])
            <a href="{{ $url }}" class="group flex items-center gap-3 rounded-2xl border border-brand-100 bg-white p-3 text-sm font-bold text-brand-900 shadow-md shadow-brand-900/5 transition hover:border-brand-600 hover:bg-brand-600 hover:text-white focus-visible:outline-2 focus-visible:outline-brand-600">
                <span class="flex size-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-rose-600 group-hover:text-white"><x-icon :name="$icon" class="size-5" /></span>
                {{ $label }}
            </a>
        @endforeach
    </nav>

    <div class="stat-grid mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat :label="__('Kurzy')" :value="$coursesCount" :hint="__(':n publikovaných', ['n' => $publishedCourses])" icon="book" />
        <x-stat :label="$oversees ? __('Zamestnanci vo firme') : __('Zamestnanci v mojich oddeleniach')" :value="$employeesCount" :hint="trans_choice('{0} žiadne oddelenie|{1} :count oddelenie|[2,4] :count oddelenia|[5,*] :count oddelení', $departments->count(), ['count' => $departments->count()])" icon="users" />
        <x-stat :label="__('Priemerná úspešnosť')" :value="Format::percent($summary['average'])" :hint="__(':n odovzdaných testov', ['n' => $summary['attempts']])" icon="chart" />
        <x-stat :label="__('Úspešné pokusy')" :value="Format::percent($summary['pass_rate'])" icon="check-circle" />
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-3">
        <x-card :title="__('Posledné odovzdané testy')" class="lg:col-span-2">
            @forelse ($recentAttempts as $attempt)
                <a href="{{ route('attempts.show', $attempt) }}" class="flex items-center gap-3 border-b border-slate-100 py-2.5 text-sm last:border-0 hover:text-brand-700">
                    <span class="flex-1"><span class="font-medium">{{ $attempt->user?->name }}</span> <span class="text-slate-500">· {{ $attempt->quiz?->title }}</span></span>
                    <span class="text-xs text-slate-500">{{ $attempt->finished_at?->diffForHumans() }}</span>
                    <x-score :attempt="$attempt" />
                </a>
            @empty
                <p class="text-sm text-slate-500">{{ __('Zatiaľ žiadne výsledky.') }}</p>
            @endforelse
        </x-card>

        <div class="flex flex-col gap-6">
            <x-card :title="__('Zamestnanci, ktorí potrebujú pomoc')">
                @forelse ($struggling as $employee)
                    <div class="border-b border-slate-100 py-2 last:border-0">
                        <p class="text-sm font-medium text-slate-900">{{ $employee->name }}</p>
                        <x-meter :value="$employee->average" />
                    </div>
                @empty
                    <p class="text-sm text-slate-500">{{ __('Nikto nemá priemer pod 50 %.') }}</p>
                @endforelse
                <a href="{{ route('trainer.analytics.index') }}" class="mt-3 inline-block text-sm font-medium text-brand-700 hover:underline">{{ __('Celá analytika') }}</a>
            </x-card>

            <x-card :title="__('Blížiace sa termíny')">
                @forelse ($deadlines as $quiz)
                    <a href="{{ route('trainer.quizzes.results', $quiz) }}" class="flex items-start gap-2 border-b border-slate-100 py-2 text-sm last:border-0 hover:text-brand-700">
                        <x-icon name="calendar" class="mt-0.5 size-4 text-slate-400" />
                        <span class="flex-1"><span class="block font-medium">{{ $quiz->title }}</span><span class="text-xs text-slate-500">{{ $quiz->course?->title }}</span></span>
                        <span class="text-xs whitespace-nowrap text-slate-600">{{ $quiz->due_at->translatedFormat('j. n. H:i') }}</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">{{ __('Žiadne termíny v najbližších 3 týždňoch.') }}</p>
                @endforelse
            </x-card>

            <x-card :title="$oversees ? __('Oddelenia firmy') : __('Moje oddelenia')">
                @forelse ($departments as $department)
                    <div class="flex justify-between border-b border-slate-100 py-2 text-sm last:border-0">
                        <span class="font-medium">{{ $department->name }}</span>
                        <span class="text-slate-500">{{ trans_choice('{1} :count zamestnanec|[2,4] :count zamestnanci|[0,*] :count zamestnancov', $department->employees_count, ['count' => $department->employees_count]) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">{{ $oversees ? __('Zatiaľ nie je vytvorené žiadne oddelenie.') : __('Zatiaľ vás administrátor firmy nepriradil do žiadneho oddelenia.') }}</p>
                @endforelse
            </x-card>
        </div>
    </div>
</x-layouts::app>
