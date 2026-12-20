@php use App\Support\Format; @endphp
<x-layouts::app :title="__('Prehľad firmy')">
    <x-page-header :title="$organization->name" :description="__('Prehľad firmy za posledných 30 dní.')">
        <x-slot:actions>
            <x-link-button variant="secondary" :href="route('organization.employees.import')">{{ __('Import zamestnancov') }}</x-link-button>
            <x-link-button :href="route('organization.departments.create')">{{ __('Nové oddelenie') }}</x-link-button>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat :label="__('Školitelia')" :value="$trainers"
            :hint="$admins > 0 ? trans_choice('{1} + :count administrátor firmy|[2,*] + :count administrátori firmy', $admins, ['count' => $admins]) : null"
            icon="users" :href="route('users.index', ['role' => 'trainer'])" />
        <x-stat :label="__('Zamestnanci')" :value="$employees" :hint="__(':n aktívnych za 30 dní', ['n' => $activeEmployees])" icon="users" :href="route('users.index', ['role' => 'employee'])" />
        <x-stat :label="__('Kurzy')" :value="$courses" :hint="__(':n publikovaných', ['n' => $publishedCourses])" icon="book" :href="route('trainer.courses.index')" />
        <x-stat :label="__('Priemerná úspešnosť')" :value="Format::percent($summary['average'])" :hint="__(':n testov za 30 dní', ['n' => $summary['attempts']])" icon="chart" />
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card :title="__('Oddelenia')">
            @forelse ($departments as $department)
                <a href="{{ route('organization.departments.show', $department) }}" class="flex justify-between border-b border-slate-100 py-2 text-sm last:border-0 hover:text-brand-700">
                    <span class="font-medium">{{ $department->name }}</span>
                    <span class="text-slate-500">{{ trans_choice('{1} :count zamestnanec|[2,4] :count zamestnanci|[0,*] :count zamestnancov', $department->employees_count, ['count' => $department->employees_count]) }}</span>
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
