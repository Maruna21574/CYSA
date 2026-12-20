<x-layouts::app :title="$course->title">
    @include('trainer.courses._header', ['active' => 'structure'])

    <livewire:trainer.course-builder :course="$course" />
</x-layouts::app>
