<x-layouts::app :title="$department->name">
    <x-page-header
        :title="$department->name"
        :breadcrumbs="[
            ['label' => __('Oddelenia'), 'url' => route('organization.departments.index')],
            ['label' => $department->name],
        ]"
    >
        <x-slot:actions>
            @can('update', $department)
                <x-link-button variant="secondary" :href="route('organization.departments.edit', $department)">{{ __('Upraviť oddelenie') }}</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <livewire:departments.department-members :department="$department" />
</x-layouts::app>
