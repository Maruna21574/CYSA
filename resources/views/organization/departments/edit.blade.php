<x-layouts::app :title="$department->name">
    <x-page-header :title="__('Upraviť oddelenie :name', ['name' => $department->name])" :breadcrumbs="[
        ['label' => __('Oddelenia'), 'url' => route('organization.departments.index')],
        ['label' => $department->name, 'url' => route('organization.departments.show', $department)],
        ['label' => __('Upraviť')],
    ]" />

    <form method="POST" action="{{ route('organization.departments.update', $department) }}" class="mx-auto w-full max-w-3xl">
        @method('PUT')
        @include('organization.departments._form')

        <div class="mt-4 flex gap-2">
            <x-button>{{ __('Uložiť') }}</x-button>
            <x-link-button variant="secondary" :href="route('organization.departments.show', $department)">{{ __('Zrušiť') }}</x-link-button>
        </div>
    </form>

    <x-card :title="__('Odstránenie oddelenia')" class="mt-8 mx-auto w-full max-w-3xl border-red-200">
        <p class="text-sm text-slate-600">{{ __('Účty zamestnancov a školiteľov zostanú zachované, zruší sa iba oddelenie.') }}</p>
        <form method="POST" action="{{ route('organization.departments.destroy', $department) }}" class="mt-3"
              x-data @submit="if (! confirm(@js(__('Naozaj odstrániť toto oddelenie?')))) $event.preventDefault()">
            @csrf
            @method('DELETE')
            <x-button variant="danger">{{ __('Odstrániť oddelenie') }}</x-button>
        </form>
    </x-card>
</x-layouts::app>
