<x-layouts::app :title="__('Nové oddelenie')">
    <x-page-header :title="__('Nové oddelenie')" :breadcrumbs="[
        ['label' => __('Oddelenia'), 'url' => route('school.classrooms.index')],
        ['label' => __('Nové oddelenie')],
    ]" />

    <form method="POST" action="{{ route('school.classrooms.store') }}" class="max-w-2xl">
        @include('school.classrooms._form')

        <div class="mt-4 flex gap-2">
            <x-button>{{ __('Vytvoriť oddelenie') }}</x-button>
            <x-link-button variant="secondary" :href="route('school.classrooms.index')">{{ __('Zrušiť') }}</x-link-button>
        </div>
    </form>
</x-layouts::app>
