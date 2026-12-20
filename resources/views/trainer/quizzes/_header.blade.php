@php
    $tabs = [
        'questions' => [__('Otázky'), route('trainer.quizzes.show', $quiz), 'question'],
        'edit' => [__('Nastavenia'), route('trainer.quizzes.edit', $quiz), 'adjustments'],
    ];

    if (Route::has('trainer.quizzes.results')) {
        $tabs['results'] = [__('Výsledky'), route('trainer.quizzes.results', $quiz), 'chart'];
    }
@endphp

<x-page-header :title="$quiz->title" :description="$quiz->purpose->label().' · '.$quiz->course->title" :breadcrumbs="[
    ['label' => __('Testy'), 'url' => route('trainer.quizzes.index')],
    ['label' => $quiz->title],
]">
    <x-slot:actions>
        <x-badge :color="$quiz->status->color()" class="self-center">{{ $quiz->status->label() }}</x-badge>

        @foreach (\App\Enums\QuizStatus::cases() as $target)
            @continue($target === $quiz->status)
            <form method="POST" action="{{ route('trainer.quizzes.status', $quiz) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $target->value }}">
                <x-button :variant="$target === \App\Enums\QuizStatus::Published ? 'primary' : 'secondary'">
                    {{ match ($target) {
                        \App\Enums\QuizStatus::Published => __('Publikovať'),
                        \App\Enums\QuizStatus::Draft => __('Vrátiť do konceptu'),
                        \App\Enums\QuizStatus::Archived => __('Archivovať'),
                    } }}
                </x-button>
            </form>
        @endforeach
    </x-slot:actions>
</x-page-header>

<x-tabs :tabs="$tabs" :active="$active" :label="__('Sekcie testu')" />
