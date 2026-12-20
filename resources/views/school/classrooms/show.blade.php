<x-layouts::app :title="$classroom->name">
    <x-page-header
        :title="$classroom->name"
        :breadcrumbs="[
            ['label' => __('Oddelenia'), 'url' => route('school.classrooms.index')],
            ['label' => $classroom->name],
        ]"
    >
        <x-slot:actions>
            @can('update', $classroom)
                <x-link-button variant="secondary" :href="route('school.classrooms.edit', $classroom)">{{ __('Upraviť oddelenie') }}</x-link-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <livewire:classrooms.classroom-members :classroom="$classroom" />
</x-layouts::app>
