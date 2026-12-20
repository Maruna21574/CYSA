<x-layouts::app :title="__('Nový kurz')">
    <x-page-header :title="__('Nový kurz')" :breadcrumbs="[
        ['label' => __('Kurzy'), 'url' => route('trainer.courses.index')],
        ['label' => __('Nový kurz')],
    ]" />

    <form method="POST" action="{{ route('trainer.courses.store') }}" enctype="multipart/form-data" class="mx-auto w-full max-w-3xl">
        @include('trainer.courses._form')

        <div class="mt-4 flex gap-2">
            <x-button>{{ __('Vytvoriť kurz') }}</x-button>
            <x-link-button variant="secondary" :href="route('trainer.courses.index')">{{ __('Zrušiť') }}</x-link-button>
        </div>
    </form>
</x-layouts::app>
