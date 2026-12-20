<x-layouts::app :title="__('Nové oddelenie')">
    <x-page-header :title="__('Nové oddelenie')" :breadcrumbs="[
        ['label' => __('Oddelenia'), 'url' => route('organization.departments.index')],
        ['label' => __('Nové oddelenie')],
    ]" />

    <form method="POST" action="{{ route('organization.departments.store') }}" class="mx-auto w-full max-w-3xl">
        @include('organization.departments._form')

        <div class="mt-4 flex gap-2">
            <x-button>{{ __('Vytvoriť oddelenie') }}</x-button>
            <x-link-button variant="secondary" :href="route('organization.departments.index')">{{ __('Zrušiť') }}</x-link-button>
        </div>
    </form>
</x-layouts::app>
