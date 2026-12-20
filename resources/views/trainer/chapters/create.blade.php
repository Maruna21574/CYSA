<x-layouts::app :title="__('Nová kapitola')">
    <x-page-header :title="__('Nová kapitola')" :breadcrumbs="[
        ['label' => __('Kurzy'), 'url' => route('trainer.courses.index')],
        ['label' => $course->title, 'url' => route('trainer.courses.show', $course)],
        ['label' => __('Nová kapitola')],
    ]" />

    <form method="POST" action="{{ route('trainer.courses.chapters.store', $course) }}" class="mx-auto w-full max-w-3xl">
        @include('trainer.chapters._form')

        <div class="mt-4 flex gap-2">
            <x-button>{{ __('Vytvoriť kapitolu') }}</x-button>
            <x-link-button variant="secondary" :href="route('trainer.courses.show', $course)">{{ __('Zrušiť') }}</x-link-button>
        </div>
    </form>
</x-layouts::app>
