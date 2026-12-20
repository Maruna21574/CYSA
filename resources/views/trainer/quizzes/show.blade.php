<x-layouts::app :title="$quiz->title">
    @include('trainer.quizzes._header', ['active' => 'questions'])

    <livewire:trainer.quiz-builder :quiz="$quiz" />
</x-layouts::app>
