@php use App\Support\Format; @endphp
<x-layouts::app :title="__('Prehľad firmy')">
    <x-page-header :title="$organization->name" :description="__('Prehľad firmy za posledných 30 dní.')">
        <x-slot:actions>
            <x-link-button variant="secondary" :href="route('organization.employees.import')">{{ __('Import zamestnancov') }}</x-link-button>
            <x-link-button :href="route('organization.departments.create')">{{ __('Nové oddelenie') }}</x-link-button>
        </x-slot:actions>
    </x-page-header>

    @php $share = $employees > 0 ? (int) round($completed / $employees * 100) : 0; @endphp
    <section class="mb-6 overflow-hidden rounded-3xl bg-linear-to-br from-brand-900 to-brand-600 p-6 text-white shadow-xl shadow-brand-900/20 sm:p-8" aria-labelledby="completion-heading">
        <h2 id="completion-heading" class="text-sm font-bold tracking-widest text-rose-300 uppercase">{{ __('Splnenie školenia') }}</h2>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
            <p><span class="font-display text-5xl font-bold tabular-nums sm:text-6xl">{{ $completed }}</span><span class="text-2xl text-brand-200 tabular-nums"> / {{ $employees }}</span>
                <span class="mt-1 block text-brand-100">{{ __('zamestnancov dokončilo aspoň jeden kurz') }}</span></p>
            <p class="font-display text-4xl font-bold tabular-nums">{{ $share }} %</p>
        </div>
        <div class="mt-5 h-3 overflow-hidden rounded-full bg-white/15" role="progressbar" aria-valuenow="{{ $share }}" aria-valuemin="0" aria-valuemax="100" aria-labelledby="completion-heading">
            <div class="h-full rounded-full bg-rose-500" style="width: {{ $share }}%"></div>
        </div>
    </section>

    <div class="stat-grid mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat :label="__('Školitelia')" :value="$trainers"
            :hint="$admins > 0 ? trans_choice('{1} + :count administrátor firmy|[2,*] + :count administrátori firmy', $admins, ['count' => $admins]) : null"
            icon="users" :href="route('users.index', ['role' => 'trainer'])" />
        <x-stat :label="__('Zamestnanci')" :value="$employees" :hint="__(':n aktívnych za 30 dní', ['n' => $activeEmployees])" icon="users" :href="route('users.index', ['role' => 'employee'])" />
        <x-stat :label="__('Kurzy')" :value="$courses" :hint="__(':n publikovaných', ['n' => $publishedCourses])" icon="book" :href="route('trainer.courses.index')" />
        <x-stat :label="__('Priemerná úspešnosť')" :value="Format::percent($summary['average'])" :hint="__(':n testov za 30 dní', ['n' => $summary['attempts']])" icon="chart" />
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card :title="__('Oddelenia')">
            @forelse ($departments as ['department' => $department, 'employees' => $count, 'completed' => $done, 'average' => $average])
                <a href="{{ route('organization.departments.show', $department) }}" class="group mb-3 block rounded-2xl border border-brand-100 p-4 transition last:mb-0 hover:border-brand-600 hover:shadow-lg hover:shadow-brand-900/10">
                    <span class="flex items-center justify-between gap-3">
                        <span class="font-bold text-brand-900">{{ $department->name }}</span>
                        <x-icon name="chevron-right" class="size-5 text-brand-300 transition group-hover:translate-x-1 group-hover:text-rose-600" />
                    </span>
                    <span class="mt-3 grid grid-cols-3 gap-2 text-center max-[379px]:grid-cols-1">
                        @foreach ([[$count, __('zamestnancov')], [$done, __('s dokončeným kurzom')], [Format::percent($average), __('úspešnosť')]] as [$value, $label])
                            <span class="min-w-0 rounded-xl bg-brand-50 px-1 py-2 sm:px-2">
                                <span class="font-display block text-xl font-bold tabular-nums text-brand-900">{{ $value }}</span>
                                <span class="block text-[10px] break-words text-slate-500 sm:text-xs">{{ $label }}</span>
                            </span>
                        @endforeach
                    </span>
                </a>
            @empty
                <p class="text-sm text-slate-500">{{ __('Zatiaľ žiadne oddelenia.') }}</p>
            @endforelse
        </x-card>

        <x-card :title="__('Úspešnosť firmy podľa tém')">
            @forelse ($topics as $topic)
                <div class="mb-2">
                    <p class="text-sm text-slate-800">{{ $topic->topic }}</p>
                    <x-meter :value="$topic->success" />
                </div>
            @empty
                <p class="text-sm text-slate-500">{{ __('Zatiaľ bez výsledkov.') }}</p>
            @endforelse
        </x-card>
    </div>
</x-layouts::app>
