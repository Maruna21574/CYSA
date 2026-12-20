@php
    $isOrganization = (bool) $organization;
    $title = $isOrganization ? __('Zamestnanci') : __('Používatelia');
@endphp

<x-layouts::app :title="$title">
    <x-page-header
        :title="$title"
        :description="$isOrganization ? __('Zamestnanci organizácie :organization.', ['organization' => $organization->name]) : (auth()->user()->isSuperAdmin() ? __('Všetky účty v systéme.') : __('Školitelia a zamestnanci firmy :organization.', ['organization' => auth()->user()->organization?->name]))"
    >
        <x-slot:actions>
            @if (Route::has('organization.employees.import') && auth()->user()->can('create', \App\Models\User::class) && ! auth()->user()->isSuperAdmin())
                <x-link-button variant="secondary" :href="route('organization.employees.import')">{{ __('Import zamestnancov (CSV)') }}</x-link-button>
            @endif
            <x-link-button :href="$isOrganization ? route('users.create', ['organization' => $organization->id]) : route('users.create')">
                {{ $isOrganization ? __('Nový zamestnanec') : __('Nový používateľ') }}
            </x-link-button>
        </x-slot:actions>
    </x-page-header>

    <livewire:users.user-table />
</x-layouts::app>
