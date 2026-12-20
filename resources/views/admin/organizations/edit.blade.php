<x-layouts::app :title="$organization->name">
    <x-page-header :title="$organization->name" :breadcrumbs="[
        ['label' => __('Organizácie'), 'url' => route('admin.organizations.index')],
        ['label' => $organization->name],
    ]" />

    <form method="POST" action="{{ route('admin.organizations.update', $organization) }}" class="mx-auto w-full max-w-3xl">
        @method('PUT')
        @include('admin.organizations._form')

        <div class="mt-4 flex gap-2">
            <x-button>{{ __('Uložiť') }}</x-button>
            <x-link-button variant="secondary" :href="route('admin.organizations.index')">{{ __('Zrušiť') }}</x-link-button>
        </div>
    </form>

    <x-card :title="__('Odstránenie organizácie')" class="mt-8 mx-auto w-full max-w-3xl border-red-200">
        <p class="text-sm text-slate-600">{{ __('Odstrániť možno iba organizáciu bez zamestnancov a oddelení. Inak ju deaktivujte.') }}</p>
        <form method="POST" action="{{ route('admin.organizations.destroy', $organization) }}" class="mt-3"
              x-data @submit="if (! confirm(@js(__('Naozaj odstrániť túto organizáciu?')))) $event.preventDefault()">
            @csrf
            @method('DELETE')
            <x-button variant="danger">{{ __('Odstrániť organizáciu') }}</x-button>
        </form>
    </x-card>
</x-layouts::app>
