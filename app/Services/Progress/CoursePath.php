<?php

namespace App\Services\Progress;

use App\Enums\QuizPurpose;
use App\Models\Chapter;
use App\Models\ChapterProgress;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\Quiz\AttemptService;
use Illuminate\Support\Collection;

/**
 * A course as a numbered route for one employee: entry test, lessons, final tests - each step
 * with its state and the one thing that can be done with it. Exactly one step is "current".
 */
class CoursePath
{
    public function __construct(private ProgressService $progress, private AttemptService $attempts) {}

    /**
     * @param  Collection<int, Quiz>  $quizzes  quizzes visible to this user, with questions_count
     * @param  Collection<int, QuizAttempt>  $bestResults  keyed by quiz ID
     * @return list<array{kind: string, title: string, meta: string, state: string, action: ?string, url: ?string, note: ?string, result: ?QuizAttempt}>
     */
    public function steps(User $user, Course $course, Collection $quizzes, Collection $bestResults, bool $isPreview): array
    {
        [$entry, $later] = $quizzes->partition(fn (Quiz $quiz): bool => $quiz->purpose === QuizPurpose::PreTest);
        $started = ChapterProgress::where('user_id', $user->id)->where('course_id', $course->id)->pluck('chapter_id');
        $completed = $this->progress->completedIds($user, $course);

        $steps = [
            ...$entry->map(fn (Quiz $quiz): array => $this->quizStep($user, $quiz, $bestResults->get($quiz->id), $isPreview))->values(),
            ...$course->orderedChapters(publishedOnly: ! $isPreview)
                ->map(fn (Chapter $chapter): array => $this->lessonStep($user, $course, $chapter, $completed, $started, $isPreview))->values(),
            ...$later->map(fn (Quiz $quiz): array => $this->quizStep($user, $quiz, $bestResults->get($quiz->id), $isPreview))->values(),
        ];

        foreach ($steps as $index => $step) {
            if (! $isPreview && $step['state'] === 'open') {
                $steps[$index]['state'] = 'current';

                break;
            }
        }

        return $steps;
    }

    /**
     * @param  Collection<int, int>  $completed
     * @param  Collection<int, int>  $started
     * @return array<string, mixed>
     */
    private function lessonStep(User $user, Course $course, Chapter $chapter, Collection $completed, Collection $started, bool $isPreview): array
    {
        $done = $completed->contains($chapter->id);
        $open = $done || $isPreview || $this->progress->isUnlocked($user, $chapter->setRelation('course', $course));

        return [
            'kind' => 'lesson',
            'title' => $chapter->title,
            'meta' => $chapter->estimated_minutes ? __('Lekcia · asi :min min', ['min' => $chapter->estimated_minutes]) : __('Lekcia'),
            'state' => $done ? 'done' : ($open ? 'open' : 'locked'),
            'action' => match (true) {
                ! $open => null,
                $done => __('Prečítať znova'),
                $isPreview => __('Zobraziť lekciu'),
                $started->contains($chapter->id) => __('Pokračovať v lekcii'),
                default => __('Spustiť lekciu'),
            },
            'url' => $open ? route('chapters.show', [$course, $chapter]) : null,
            'note' => $open ? null : __('Odomkne sa po dokončení predchádzajúcej lekcie.'),
            'result' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function quizStep(User $user, Quiz $quiz, ?QuizAttempt $best, bool $isPreview): array
    {
        $step = [
            'kind' => 'quiz',
            'title' => $quiz->title,
            'meta' => $quiz->purpose->label().' · '.trans_choice('{1} :count otázka|[2,4] :count otázky|[0,*] :count otázok', $quiz->questions_count, ['count' => $quiz->questions_count]).' · '.__('na úspech :p %', ['p' => $quiz->pass_percentage]),
            'result' => $best,
            'note' => null,
        ];

        if ($isPreview) {
            return [...$step, 'state' => 'open', 'action' => __('Zobraziť test'), 'url' => route('trainer.quizzes.show', $quiz)];
        }

        $availability = $this->attempts->availability($quiz, $user);
        $url = route('employee.quizzes.show', $quiz);
        // An entry test only measures the starting point, and a hidden score cannot be failed.
        $done = $best !== null && ($quiz->purpose === QuizPurpose::PreTest || $best->passed || ! $best->scoreIsVisible());

        return match (true) {
            $availability->inProgress !== null => [...$step, 'state' => 'open', 'action' => __('Pokračovať v teste'), 'url' => $url],
            $done => [...$step, 'state' => 'done', 'action' => __('Zobraziť výsledok'), 'url' => route('attempts.show', $best)],
            $availability->canStart => [...$step, 'state' => 'open', 'action' => $best ? __('Skúsiť znova') : __('Spustiť test'), 'url' => $url],
            default => [...$step, 'state' => 'locked', 'action' => null, 'url' => null, 'note' => $availability->reason],
        };
    }
}
