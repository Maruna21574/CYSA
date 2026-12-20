{{-- Shared header of the course management pages: title, status actions and tabs. --}}
@php
    $tabs = [
        'structure' => [__('Obsah kurzu'), route('trainer.courses.show', $course), 'book'],
        'assignments' => [__('Priradenie'), route('trainer.courses.assignments', $course), 'users'],
        'announcements' => [__('Oznámenia'), route('trainer.courses.announcements.index', $course), 'bell'],
        'certificate' => [__('Certifikát'), route('trainer.courses.certificate.edit', $course), 'trophy'],
        'edit' => [__('Nastavenia'), route('trainer.courses.edit', $course), 'adjustments'],
    ];
@endphp

<x-page-header :title="$course->title" :breadcrumbs="[
    ['label' => __('Kurzy'), 'url' => route('trainer.courses.index')],
    ['label' => $course->title],
]">
    <x-slot:actions>
        <x-badge :color="$course->status->color()" class="self-center">{{ $course->status->label() }}</x-badge>

        <x-link-button variant="secondary" :href="route('courses.show', $course)">
            <x-icon name="eye" class="size-4" />{{ __('Náhľad') }}
        </x-link-button>

        @foreach (\App\Enums\CourseStatus::cases() as $target)
            @continue($target === $course->status)
            <form method="POST" action="{{ route('trainer.courses.status', $course) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $target->value }}">
                <x-button :variant="$target === \App\Enums\CourseStatus::Published ? 'primary' : 'secondary'">
                    {{ match ($target) {
                        \App\Enums\CourseStatus::Published => __('Publikovať'),
                        \App\Enums\CourseStatus::Draft => __('Vrátiť do konceptu'),
                        \App\Enums\CourseStatus::Archived => __('Archivovať'),
                    } }}
                </x-button>
            </form>
        @endforeach
    </x-slot:actions>
</x-page-header>

<x-tabs :tabs="$tabs" :active="$active" :label="__('Sekcie kurzu')" />
