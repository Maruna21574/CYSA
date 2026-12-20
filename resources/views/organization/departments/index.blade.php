<x-layouts::app :title="__('Oddelenia')">
    <x-page-header :title="__('Oddelenia')" :description="__('Oddelenia firmy a ich školitelia a zamestnanci.')">
        <x-slot:actions>
            <x-link-button :href="route('organization.departments.create')">{{ __('Nové oddelenie') }}</x-link-button>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" action="{{ route('organization.departments.index') }}" class="mb-4 flex gap-2" role="search">
        <x-search-input name="q" :value="$search" :label="__('Hľadať oddelenie')" />
        <x-button variant="secondary">{{ __('Hľadať') }}</x-button>
    </form>

    @if ($departments->isEmpty())
        <x-empty-state icon="squares" :title="__('Žiadne oddelenia')" :description="$search ? __('Skúste upraviť hľadaný výraz.') : __('Vytvorte prvé oddelenie, napríklad IT.')" />
    @else
        <x-table.wrapper>
            <thead class="bg-slate-50">
                <tr>
                    <x-table.th>{{ __('Oddelenie') }}</x-table.th>
                    <x-table.th class="text-right">{{ __('Školitelia') }}</x-table.th>
                    <x-table.th class="text-right">{{ __('Zamestnanci') }}</x-table.th>
                    <x-table.th><span class="sr-only">{{ __('Akcie') }}</span></x-table.th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($departments as $department)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('organization.departments.show', $department) }}" class="flex items-center gap-3 font-semibold text-slate-900 hover:text-brand-700 hover:underline"><x-avatar :name="$department->name" />{{ $department->name }}</a>
                        </td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $department->trainers_count }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $department->employees_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('organization.departments.show', $department) }}" class="font-medium text-brand-700 hover:underline">
                                {{ __('Otvoriť') }}<span class="sr-only"> {{ $department->name }}</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-table.wrapper>

        <div class="mt-4">{{ $departments->links() }}</div>
    @endif
</x-layouts::app>
